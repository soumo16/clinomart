<?php
session_start();
include '../config/config.php';
$user_id = $_SESSION['user_id'];

// Validate Request
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
    echo json_encode(['success' => false, 'message' => 'No data received']);
    exit;
}

$data = $_POST;

// Required fields
$requiredFields = ['first_name', 'last_name', 'dob', 'address', 'city', 'state', 'pincode', 'email'];
foreach ($requiredFields as $field) {
    if (empty($data[$field])) {
        echo json_encode(['success' => false, 'message' => ucfirst(str_replace('_', ' ', $field)) . ' is required']);
        exit;
    }
}

// Escape + format data
$firstName   = $conn->real_escape_string($data['first_name']);
$lastName    = $conn->real_escape_string($data['last_name']);
$bloodGroup  = $conn->real_escape_string($data['blood_group'] ?? '');
$address     = $conn->real_escape_string($data['address']);
$city        = $conn->real_escape_string($data['city']);
$state       = $conn->real_escape_string($data['state']);
$pinCode     = $conn->real_escape_string($data['pincode']);
$emailId     = $conn->real_escape_string($data['email']);

// Convert DOB dd/mm/yyyy → yyyy-mm-dd
$dateOfBirth = $data['dob'];
$dob = empty($dateOfBirth) ? 'NULL' : "'" . date('Y-m-d', strtotime(str_replace('/', '-', $dateOfBirth))) . "'";

// Update + flag profile_updated
$updateQuery = "
    UPDATE patients 
    SET 
        fname = '$firstName',
        lname = '$lastName',
        dob = $dob,
        blood_group = '$bloodGroup',
        address = '$address',
        city = '$city',
        state = '$state',
        zipcode = '$pinCode',
        email = '$emailId',
        profile_updated = 1
    WHERE patient_id = '$user_id'
";

if ($conn->query($updateQuery)) {
    $response = ['success' => true, 'message' => 'Details updated successfully'];

    $tempUrl = $_SESSION['temp_url'] ?? '';
    if (!empty($tempUrl) && stripos($tempUrl, 'login.php') === false && stripos($tempUrl, 'register.php') === false) {
        $response['redirect'] = './' . ltrim($tempUrl, '/');
        unset($_SESSION['temp_url']);
    }

    echo json_encode($response);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update details']);
}

$conn->close();
