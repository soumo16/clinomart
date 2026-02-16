<?php
include_once("../../config/config.php");

// Get doctor ID from request
$doctorId = isset($_GET['doctor_id']) ? $_GET['doctor_id'] : '';

if (!empty($doctorId)) {
    // Escape the input to prevent SQL injection
    $doctorId = mysqli_real_escape_string($conn, $doctorId);

    // Fetch clinic details along with documents
    $sql = "
        SELECT 
            c.*, 
            d.id AS doc_id, d.doc_type, d.doc_no, d.doc_file, d.other_doc 
        FROM clinics c
        LEFT JOIN clinic_documents d ON c.clinicCode = d.clinic_id
        WHERE c.id = '$doctorId'
    ";
// echo $sql;
// exit();
    $result = mysqli_query($conn, $sql);

    $clinicData = [];
    $documents = [];

    while ($row = mysqli_fetch_assoc($result)) {
        if (empty($clinicData)) {
            $clinicData = [
                'id' => $row['id'],
                'clinicCode' => $row['clinicCode'],
                'clinic_name' => $row['clinic_name'],
                'username' => $row['username'],
                'email' => $row['email'],
                'phoneNumber' => $row['phoneNumber'],
                'altphoneNumber' => $row['altphoneNumber'],
                'liveConsult' => $row['liveConsult'],
                'location' => $row['location'],
                'bio' => $row['bio'],
                'addressLine1' => $row['addressLine1'],
                'addressLine2' => $row['addressLine2'],
                'city' => $row['city'],
                'state' => $row['state'],
                'country' => $row['country'],
                'postalCode' => $row['postalCode'],
                'longitude' => $row['longitude'],
                'latitude' => $row['latitude'],
                'services' => $row['services'],
                'specialist' => $row['specialist'],
                'category' => $row['category'],
                'clinicImg' => $row['clinicImg'],
                'status' => $row['status'],
                'created_at' => $row['date_created'],
                'documents' => [] // Initialize documents array
            ];
        }

        // If there are documents, add them to the array
        if (!empty($row['doc_id'])) {
            $documents[] = [
                'doc_id' => $row['doc_id'],
                'doc_type' => $row['doc_type'],
                'doc_no' => $row['doc_no'],
                'doc_file' => $row['doc_file'],
                'other_doc' => $row['other_doc']
            ];
        }
    }

    // Append documents array to clinic data
    $clinicData['documents'] = $documents;

    if (!empty($clinicData)) {
        echo json_encode($clinicData);
    } else {
        echo json_encode(['error' => 'Clinic not found']);
    }

    mysqli_free_result($result);
} else {
    echo json_encode(['error' => 'Invalid doctor ID']);
}

mysqli_close($conn);
?>
