<?php
include '../config/config.php';
include_once '../templates/search-helpers.php';
session_start();
// Get AJAX parameters
$categories = isset($_POST['categories']) ? $_POST['categories'] : [];
$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';
$state = trim((string)($_POST['state'] ?? ''));
$city = trim((string)($_POST['city'] ?? ($_POST['area'] ?? '')));
$randomize = (($_POST['randomize'] ?? '0') === '1');

$locationData = build_serviceable_locations($conn);
$cityToState = $locationData['city_to_state'];
$statesMap = $locationData['states'];

if ($city !== '' && isset($cityToState[$city])) {
    $state = $cityToState[$city];
}

$safeState = mysqli_real_escape_string($conn, $state);
$safeCity = mysqli_real_escape_string($conn, $city);
$patientId = (int)($_SESSION['patient_id'] ?? $_SESSION['user_id'] ?? 1);
$referencePostal = 0;

$refQuery = "
    SELECT CAST(postalCode AS UNSIGNED) AS ref_pin
    FROM clinics
    WHERE city = '$safeCity'
      AND state = '$safeState'
      AND status = 'approved'
      AND postalCode REGEXP '^[0-9]+$'
    ORDER BY CAST(clinic_order AS UNSIGNED) ASC, id ASC
    LIMIT 1
";
$refRes = mysqli_query($conn, $refQuery);
if ($refRes && mysqli_num_rows($refRes) > 0) {
    $referencePostal = (int)mysqli_fetch_assoc($refRes)['ref_pin'];
}
if ($referencePostal <= 0) {
    $referencePostal = 700001;
}

// Prepare the categories filter
$categoriesFilter = '';
if (!empty($categories)) {
    $categoriesFilter = " AND (";
    foreach ($categories as $key => $category) {
        $safeCategory = strtolower(mysqli_real_escape_string($conn, $category));
        if ($safeCategory === 'ayurvedic' || $safeCategory === 'ayurveda') {
            $categoriesFilter .= "(LOWER(category) LIKE '%ayurvedic%' OR LOWER(category) LIKE '%ayurveda%') OR ";
        } else {
            $categoriesFilter .= "LOWER(category) LIKE '%$safeCategory%' OR ";
        }
    }
    $categoriesFilter = rtrim($categoriesFilter, ' OR ') . ")";
}

// Search term filter
$searchFilter = '';
if (!empty($searchTerm)) {
    $searchTerm = mysqli_real_escape_string($conn, strtolower($searchTerm));
    $searchFilter = " AND (
        LOWER(clinic_name) LIKE '%$searchTerm%' OR
        LOWER(services) LIKE '%$searchTerm%' OR
        LOWER(specialist) LIKE '%$searchTerm%' OR
        LOWER(category) LIKE '%$searchTerm%'
    )";
}
$locationFilter = '';
if ($safeState !== '') {
    $locationFilter .= " AND state = '$safeState'";
}
if ($safeCity !== '') {
    $locationFilter .= " AND city = '$safeCity'";
}

$countQuery = "
    SELECT COUNT(*) AS totalDoctors 
    FROM clinics
    WHERE status = 'approved'
    $categoriesFilter
    $searchFilter
";
$countResult = mysqli_query($conn, $countQuery);
$totalDoctors = ($countResult && mysqli_num_rows($countResult) > 0) ? mysqli_fetch_assoc($countResult)['totalDoctors'] : 0;

// Query to fetch doctors based on area, search, and categories
$query = "
    SELECT *,
           CASE
               WHEN city = '$safeCity' AND state = '$safeState' THEN 0
               WHEN state = '$safeState' AND ABS((CASE WHEN postalCode REGEXP '^[0-9]+$' THEN CAST(postalCode AS SIGNED) ELSE $referencePostal END) - $referencePostal) <= 20 THEN 1
               WHEN state = '$safeState' THEN 2
               ELSE 3
           END AS location_tier,
           ABS((CASE WHEN postalCode REGEXP '^[0-9]+$' THEN CAST(postalCode AS SIGNED) ELSE (
                SELECT zipcode FROM patients WHERE patient_id = '$patientId'
           ) END) - (
                SELECT zipcode FROM patients WHERE patient_id = '$patientId'
           )) AS pincode_distance 
    FROM clinics
    WHERE status = 'approved'
    $categoriesFilter
    $searchFilter
";

if ($randomize) {
    $query .= " ORDER BY RAND() ";
} else {
    $query .= "
      ORDER BY
        location_tier ASC,
        CASE
          WHEN clinic_order REGEXP '^[0-9]+$' AND CAST(clinic_order AS UNSIGNED) > 0 AND CAST(clinic_order AS UNSIGNED) <= 20 THEN 0
          ELSE 1
        END ASC,
        CASE
          WHEN clinic_order REGEXP '^[0-9]+$' AND CAST(clinic_order AS UNSIGNED) > 0 AND CAST(clinic_order AS UNSIGNED) <= 20 THEN CAST(clinic_order AS UNSIGNED)
          ELSE 999999
        END ASC,
        pincode_distance ASC,
        clinic_name ASC
    ";
}

// Execute the query
$user_search_results = mysqli_query($conn, $query);

// Initialize a variable to store the resulting HTML
$html = '';
$found = false;  // To track whether we found any results

if ($user_search_results && mysqli_num_rows($user_search_results) > 0) {

    while ($row = mysqli_fetch_assoc($user_search_results)) {

        $match_percentage = 0;

        if (!empty($searchTerm)) {
            $fields_to_check = ['clinic_name', 'bio', 'services', 'specialist', 'category'];
            $total_match_score = 0;

            foreach ($fields_to_check as $field) {
                $field_value = strtolower($row[$field]);
                similar_text($field_value, $searchTerm, $match);
                $total_match_score += $match;
            }

            $match_percentage = $total_match_score / count($fields_to_check);
        }

        $found = true;

        $clinicLink   = "clinic-profile.php?dl=" . base64_encode($row['clinicCode']);
        $bio          = strip_tags($row['bio'], '<p><a><b><i><strong><em><u><br><ul><ol><li><h1><h2><h3><h4><h5><h6><span>');
        $services     = array_filter(array_map('trim', explode(',', $row['services'] ?? '')));
        $specialists  = array_filter(array_map('trim', explode(',', $row['specialist'] ?? '')));
        $extraImages  = !empty($row['additional_images']) ? array_filter(array_map('trim', explode(",", $row['additional_images']))) : [];
        $galleryId    = "clinicGallery_" . $row['clinicCode']; // Unique gallery per clinic

        // -------------------------
        // IMAGE GALLERY (FIXED)
        // -------------------------
        $extraImages = [];

        if (!empty($row['additional_images'])) {
            $decoded = json_decode($row['additional_images'], true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $extraImages = $decoded;
            }
        }

        $galleryId = 'gallery_' . $row['id'];

        $gallery = '<div class="row clinic-gallery mt-2">';

        /* Main image */
        $gallery .= '
    <div class="col-6">
        <a href="./admin_panel/onboardings/inc/' . $row['clinicImg'] . '" data-fancybox="' . $galleryId . '">
            <img src="./admin_panel/onboardings/inc/' . $row['clinicImg'] . '" class="gallery-thumb" alt="Clinic Image">
        </a>
    </div>';

        /* Additional images */
        foreach ($extraImages as $img) {

            // extra safety
            if (empty($img)) continue;

            $gallery .= '
        <div class="col-6 mt-2">
            <a href="./admin_panel/onboardings/inc/' . $img . '" data-fancybox="' . $galleryId . '">
                <img src="./admin_panel/onboardings/inc/' . $img . '" class="gallery-thumb" alt="Additional Image">
            </a>
        </div>';
        }

        $gallery .= '</div>';


        // -------------------------
        // MAIN HTML CARD
        // -------------------------
        $html .= '
        <div class="col-12 col-md-6 col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="doctor-widget">
                        <div class="doc-info-left">

                            <div class="doctor-img">
                                <a href="' . $clinicLink . '">
                                    <img src="./admin_panel/onboardings/inc/' . $row['clinicImg'] . '" 
                                         class="img-fluid main-clinic-img" 
                                         alt="User Image">
                                </a>
                                ' . $gallery . '
                            </div>

                            <div class="doc-info-cont">

                                <h4 class="doc-name">
                                    <a href="' . $clinicLink . '">' . htmlspecialchars($row['clinic_name']) . '</a>';

        if ($row['verified'] !== null && strtolower($row['verified']) === 'yes') {
            $html .= '<img src="https://cdn-icons-png.flaticon.com/128/6784/6784655.png" 
                           style="height:25px;" title="Top Doctor" class="img-fluid" alt="Verified">';
        }

        $html .= '        </h4>

                                <p><strong>Clinic Code:</strong> ' . htmlspecialchars($row['clinicCode']) . '</p>

                                <div class="doc-bio">
                                    <div class="bio-preview">' . $bio . '</div>';

        if (str_word_count(strip_tags($bio)) > 30) {
            $html .= '<a href="' . $clinicLink . '" class="view-more-link mt-2 d-inline-block">View More</a>';
        }

        $html .= '
                                </div>

                                <div class="clinic-details">
                                    <p class="doc-location">
                                        <i class="fas fa-map-marker-alt"></i>
                                        ' . htmlspecialchars($row['addressLine1']) . ' ' .
            htmlspecialchars($row['city']) . ' ' .
            htmlspecialchars($row['state']) . ' ' .
            htmlspecialchars($row['postalCode']) . '
                                    </p>
                                </div>';

        // SERVICES
        if (!empty($services)) {
            $html .= '
                                <div class="clinic-section mb-3">
                                    <div class="section-header"><span class="section-title">Services</span></div>
                                    <div class="section-content">';
            foreach ($services as $service) {
                $html .= '<span class="tag-badge">' . htmlspecialchars($service) . '</span>';
            }
            $html .= '</div></div>';
        }

        // SPECIALISTS
        if (!empty($specialists)) {
            $html .= '
                                <div class="clinic-section">
                                    <div class="section-header"><span class="section-title">Specialists</span></div>
                                    <div class="section-content">';
            foreach ($specialists as $specialist) {
                $html .= '<span class="tag-badge">' . htmlspecialchars($specialist) . '</span>';
            }
            $html .= '</div></div>';
        }

        $html .= '
                            </div>
                        </div>

                        <div class="doc-info-right">
                            <div class="clini-infos">
                                <ul>
                                    <li>
                                        <img style="height:20px;" 
                                             src="https://cdn-icons-png.flaticon.com/128/1328/1328653.png"
                                             class="img-fluid"
                                             alt="Speciality">
                                        &nbsp;' . htmlspecialchars($row['category']) . '
                                    </li>

                                    <li>
                                        ' . htmlspecialchars($row['addressLine1']) . ' ' .
            htmlspecialchars($row['city']) . ' ' .
            htmlspecialchars($row['state']) . ' ' .
            htmlspecialchars($row['postalCode']) . '
                                    </li>
                                </ul>
                            </div>

                            <div class="clinic-booking">
                                <a class="view-pro-btn" target="_blank" href="' . $clinicLink . '">View Profile</a>';

        if (!empty($row['latitude']) && !empty($row['longitude'])) {
            $html .= '
                                <a class="apt-btn" target="_blank" 
                                   href="https://www.google.com/maps?q=' . $row['latitude'] . ',' . $row['longitude'] . '">
                                   <i class="fa fa-map-marker"></i> Address
                                </a>';
        }

        $html .= '
                                <a class="view-pro-btn view-doctors"
                                   type="button"
                                   data-code="' . base64_encode($row['clinicCode']) . '">
                                   View Doctors
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>';
    }
} else {

    $html = '
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center">
                <img style="height:350px;" src="https://img.freepik.com/premium-vector/result-found-flat-style-design-vector-stock-illustrations_848977-514.jpg" class="img-fluid mb-3">
                <h4>No clinics found</h4>
                <p class="text-muted">Try adjusting your search filters or browse all clinics.</p>
            </div>
        </div>
    </div>';
}


// Return a JSON response with found status and the HTML
$response = [
    'found' => $found,
    'html' => $html,
    'totalDoctors' => $totalDoctors,
    'area' => $city,
    'state' => $state
];

echo json_encode($response);
