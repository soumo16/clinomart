<?php
include_once("../../config.php");

// Get AJAX parameters
$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';

// Get the logged-in clinic's ID from the session
session_start();
$clinicId = isset($_SESSION["clinic_userid"]) ? $_SESSION["clinic_userid"] : 0;

// Search term filter
$searchFilter = '';
if (!empty($searchTerm)) {
    $searchTerm = mysqli_real_escape_string($conn, strtolower($searchTerm));
    $searchFilter = " AND (
        LOWER(firstName) LIKE '%$searchTerm%' OR
        LOWER(lastName) LIKE '%$searchTerm%' OR
        LOWER(bio) LIKE '%$searchTerm%' OR
        LOWER(services) LIKE '%$searchTerm%' OR
        LOWER(specialist) LIKE '%$searchTerm%'
    )";
}

// Query to fetch doctors based on search term
$query = "
    SELECT *, 
           CONCAT('Dr. ', firstName, ' ', lastName) AS doctorName,
           id AS doctor_id 
    FROM doctors 
    WHERE status = 'approved' 
    $searchFilter 
    ORDER BY id ASC
";

// Execute the query
$user_search_results = mysqli_query($conn, $query);

// Initialize a variable to store the resulting HTML
$html = '';
$found = false; // To track whether we found any results

if ($user_search_results && mysqli_num_rows($user_search_results) > 0) {

    while ($row = mysqli_fetch_assoc($user_search_results)) {

        $found    = true;
        $doctorId = $row['doctor_id'];

        // Check mapping + status
        $mappingStatus = null;
        $checkMappingQuery = "
            SELECT status 
            FROM clinic_mapping 
            WHERE doctor_id = '$doctorId' 
              AND clinic_id = '$clinicId'
            LIMIT 1
        ";
        $mappingResult = mysqli_query($conn, $checkMappingQuery);

        if ($mappingResult && mysqli_num_rows($mappingResult) > 0) {
            $mapRow = mysqli_fetch_assoc($mappingResult);
            $mappingStatus = $mapRow['status']; // pending / active / approved
        }

        // Generate doctor card
        $html .= '
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="doctor-widget">

                        <div class="doc-info-left">
                            <div class="doctor-img">
                                <a target="_blank"
                                   href="doctor-profile.php?dl=' . base64_encode($row['doctorCode']) . '">
                                    <img src="../../doctor/inc/' . htmlspecialchars($row['doctorImg']) . '"
                                         class="img-fluid"
                                         style="height:150px;width:150px;"
                                         alt="Doctor Image">
                                </a>
                            </div>

                            <div class="doc-info-cont mt-3">
                                <h4 class="doc-name">
                                    <a target="_blank"
                                       href="doctor-profile.php?dl=' . base64_encode($row['doctorCode']) . '">
                                        ' . htmlspecialchars($row['doctorName']) . '
                                    </a>
                                </h4>

                                <p><strong>Doctor Code:</strong> ' . htmlspecialchars($row['doctorCode']) . '</p>
                                <p class="doc-speciality">' . strip_tags($row['bio']) . '</p>

                                <div class="clinic-services">';

        // Services
        foreach (array_filter(array_map('trim', explode(',', $row['services']))) as $service) {
            $html .= '<span>' . htmlspecialchars($service) . '</span>';
        }

        // Specialists
        foreach (array_filter(array_map('trim', explode(',', $row['specialist']))) as $specialist) {
            $html .= '<span>' . htmlspecialchars($specialist) . '</span>';
        }

        $html .= '
                                </div>
                            </div>
                        </div>

                        <div class="doc-info-right">
                            <div class="clinic-booking">
                                <a target="_blank"
                                   href="doctor-profile.php?dl=' . base64_encode($row['doctorCode']) . '"
                                   class="btn btn-info btn-sm">
                                    View Profile
                                </a>';

        // 🔹 BUTTON LOGIC (REWRITTEN)
        if ($mappingStatus === 'pending') {

            $html .= '
                <button class="btn btn-warning btn-sm mx-2" disabled>
                    <i class="fas fa-hourglass-half"></i> Awaiting Confirmation
                </button>';
        } elseif ($mappingStatus === 'active' || $mappingStatus === 'approved') {

            $html .= '
                <button class="btn btn-success btn-sm mx-2" disabled>
                    <i class="fas fa-check-circle"></i> Already Associated
                </button>';
        } else {

            $html .= '
                <button type="button" class="btn btn-success btn-sm map-doctor-btn mx-2"
                        data-doctor-id="' . $doctorId . '">
                    Map this Profile
                </button>';
        }

        $html .= '
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>';
    }
} else {

    $html = '
        <div class="text-center">
            <img src="https://img.freepik.com/premium-vector/result-found-flat-style-design-vector-stock-illustrations_848977-514.jpg"
                 style="height:350px;"
                 alt="No Result Found">
        </div>';
}


// Return JSON response
$response = [
    'found' => $found,
    'html' => $html
];

echo json_encode($response);
