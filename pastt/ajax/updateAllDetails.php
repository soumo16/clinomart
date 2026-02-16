<?php
session_start();
include '../config/config.php';
$user_id = $_SESSION['user_id'];


// Get raw POST data
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
    echo json_encode(['success' => false, 'message' => 'No data received']);
    exit;
}

// Access form data from $_POST
$data = $_POST;


// Validate fields
$requiredFields = ['first_name', 'last_name', 'dob', 'address', 'city', 'state', 'pincode', 'email'];
foreach ($requiredFields as $field) {
    if (empty($data[$field])) {
        echo json_encode(['success' => false, 'message' => ucfirst(str_replace('_', ' ', $field)) . ' is required']);
        exit;
    }
}

// Escape data for SQL
$firstName = $conn->real_escape_string($data['first_name']);
$lastName = $conn->real_escape_string($data['last_name']);
$dateOfBirth = $conn->real_escape_string($data['dob']);
$dob = empty($dateOfBirth) ? 'NULL' : "'" . date('Y-m-d', strtotime(str_replace('/', '-', $dateOfBirth))) . "'";
$bloodGroup = $conn->real_escape_string($data['blood_group'] ?? '');
$address = $conn->real_escape_string($data['address']);
$city = $conn->real_escape_string($data['city']);
$state = $conn->real_escape_string($data['state']);
$pinCode = $conn->real_escape_string($data['pincode']);
$emailId = $conn->real_escape_string($data['email']);

// Update query (not using prepared statements as per user preference)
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
        email = '$emailId' 
    WHERE patient_id = '$user_id'"; // Change to dynamic user_id as needed
// echo $updateQuery;

if ($conn->query($updateQuery)) {
    echo json_encode(['success' => true, 'message' => 'Details updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update details']);
}

$conn->close();
