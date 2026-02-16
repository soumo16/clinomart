<?php
include '../config/config.php';
// Get AJAX parameters
$categories = isset($_POST['categories']) ? $_POST['categories'] : [];
$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';
$area = isset($_POST['area']) ? $_POST['area'] : 'Kolkata'; // Default to Kolkata if not set

// Prepare the categories filter
$categoriesFilter = '';
if (!empty($categories)) {
    $categoriesFilter = " AND (";
    foreach ($categories as $key => $category) {
        $categoriesFilter .= "category LIKE '%" . mysqli_real_escape_string($conn, $category) . "%' OR ";
    }
    $categoriesFilter = rtrim($categoriesFilter, ' OR ') . ")";
}

// Search term filter
$searchFilter = '';
if (!empty($searchTerm)) {
    $searchTerm = mysqli_real_escape_string($conn, strtolower($searchTerm));
    $searchFilter = " AND (
        LOWER(firstName) LIKE '%$searchTerm%' OR
        LOWER(lastName) LIKE '%$searchTerm%' OR
        LOWER(bio) LIKE '%$searchTerm%' OR
        LOWER(services) LIKE '%$searchTerm%' OR
        LOWER(specialist) LIKE '%$searchTerm%' OR
        LOWER(category) LIKE '%$searchTerm%'
    )";
}
$countQuery = "
    SELECT COUNT(*) AS totalDoctors 
    FROM doctors 
    WHERE city = '$area' AND status = 'approved'
    $categoriesFilter
    $searchFilter
";
$countResult = mysqli_query($conn, $countQuery);
$totalDoctors = ($countResult && mysqli_num_rows($countResult) > 0) ? mysqli_fetch_assoc($countResult)['totalDoctors'] : 0;

// Query to fetch doctors based on area, search, and categories
$query = "
    SELECT *,
           CONCAT('Dr. ', firstName, ' ', lastName) AS doctorName,
           ABS(postalCode - (SELECT zipcode FROM patients WHERE patient_id = '1')) AS pincode_distance 
    FROM doctors
    WHERE city = '$area' AND status = 'approved'
    $categoriesFilter
    $searchFilter
    ORDER BY (postalCode = (SELECT zipcode FROM patients WHERE patient_id = '1')) DESC, pincode_distance ASC
";

// Execute the query
$user_search_results = mysqli_query($conn, $query);

// Initialize a variable to store the resulting HTML
$html = '';
$found = false;  // To track whether we found any results

if ($user_search_results && mysqli_num_rows($user_search_results) > 0) {
    // Iterate over the results to calculate match percentages and display doctors
    while ($row = mysqli_fetch_assoc($user_search_results)) {
        $match_percentage = 0;

        if (!empty($searchTerm)) {
            // Calculate the match percentage for each field
            $fields_to_check = ['firstName', 'lastName', 'bio', 'services', 'specialist', 'category'];
            $total_match_score = 0;

            foreach ($fields_to_check as $field) {
                $field_value = strtolower($row[$field]);
                similar_text($field_value, $searchTerm, $match);
                $total_match_score += $match; // Add the match score
            }

            // Average match percentage across all fields
            $match_percentage = $total_match_score / count($fields_to_check);
        }

        // // Only display doctors who have a match percentage of 80% or more
        // if ($match_percentage >= 80) {
            $found = true; // Found at least one match

            $html .= '
                <div class="card">
                    <div class="card-body">
                        <div class="doctor-widget">
                            <div class="doc-info-left">
                                <div class="doctor-img">
                                    <a href="doctor-profile.php?dl=' . base64_encode($row['doctorCode']) . '">
                                        <img src="./admin_panel/doctor/inc/' . htmlspecialchars($row['doctorImg']) . '" class="img-fluid" alt="User Image">
                                    </a>
                                </div>
                                <div class="doc-info-cont">
                                    <h4 class="doc-name">
                                        <a href="doctor-profile.php?dl=' . base64_encode($row['doctorCode']) . '">' . htmlspecialchars($row['doctorName']) . '</a>';
                                        if (strtolower($row['verified']) === 'yes') {
                                            $html .= '<img src="https://cdn-icons-png.flaticon.com/128/6784/6784655.png" style="height:25px;" title="Top Doctor" class="img-fluid" alt="Speciality">';
                                        }
            $html .= '</h4>
                                    <p><strong>Doctor Code:</strong> ' . htmlspecialchars($row['doctorCode']) . '</p>
                                    <p class="doc-speciality">' . strip_tags($row['bio'], '<p><a><b><i><strong><em><u><br><ul><ol><li><h1><h2><h3><h4><h5><h6><span>') . '</p>
                                    <h5 class="doc-department"><img src="https://cdn-icons-png.flaticon.com/128/1328/1328653.png" class="img-fluid" alt="Speciality">' . htmlspecialchars($row['category']) . '</h5>
                                    <div class="rating">
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star"></i>
                                        <span class="d-inline-block average-rating">(17)</span>
                                    </div>
                                    <div class="clinic-details">
                                        <p class="doc-location"><i class="fas fa-map-marker-alt"></i> ' . htmlspecialchars($row['addressLine1']) . ' ' . htmlspecialchars($row['city']) . ' ' . htmlspecialchars($row['state']) . ' ' . htmlspecialchars($row['postalCode']) . '</p>
                                    </div>
                                    <div class="clinic-services">';

            $services = array_filter(array_map('trim', explode(',', $row['services'])));
            $specialists = array_filter(array_map('trim', explode(',', $row['specialist'])));

            foreach ($services as $service) {
                $html .= '<span>' . htmlspecialchars($service) . '</span>';
            }
            foreach ($specialists as $specialist) {
                $html .= '<span>' . htmlspecialchars($specialist) . '</span>';
            }

            $html .= '</div>
            </div>
        </div>
        <div class="doc-info-right">
            <div class="clini-infos">
                <ul>
                    <li><i class="far fa-thumbs-up"></i> 92% <i class="fas fa-info-circle" data-toggle="tooltip" title="Likes Ratio"></i></li>
                    <li><i class="far fa-comment"></i> 3 Comments</li>
                    <li><i class="fas fa-map-marker-alt"></i> ' . htmlspecialchars($row['addressLine1']) . '</li>
                    <li><i class="fas fa-user"></i> Individual Doctor</li>
                </ul>
            </div>
            <div class="clinic-booking">
                <!-- Corrected View Profile link -->
                <a class="view-pro-btn" href="doctor-profile.php?dl=' . base64_encode($row['doctorCode']) . '">View Profile</a>
                <a href="javascript:void(0);" class="apt-btn associated-clinics-btn" data-doctor-id="' . htmlspecialchars($row['id']) . '">Associated Clinics</a>
            </div>
        </div>
    </div>
    </div>
    </div>';
    
        }
    // }
} else {
    $html = '<div class="text-center"><img style="height:350px;" src="https://img.freepik.com/premium-vector/result-found-flat-style-design-vector-stock-illustrations_848977-514.jpg?ga=GA1.1.857499716.1701782999&semt=ais_hybrid" alt=""></div>';
}

// Return a JSON response with found status and the HTML
$response = [
    'found' => $found,
    'html' => $html,
    'totalDoctors' => $totalDoctors, // Send total doctors count
    'area' => $area // Send area name
];

echo json_encode($response);
?>
