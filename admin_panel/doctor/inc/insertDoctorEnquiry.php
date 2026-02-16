<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

header('Content-Type: application/json');

include_once("../../config/config.php");


$response = [
    'success' => false,
    'message' => 'Invalid request'
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode($response);
    exit;
}

// Sanitize & validate inputs
$doctor_id    = isset($_POST['doctor_id']) ? (int) $_POST['doctor_id'] : 0;
$enquiry_date = $_POST['enquiry_date'] ?? '';
$message      = trim($_POST['message'] ?? '');

if ($doctor_id <= 0) {
    $response['message'] = 'Invalid doctor';
    echo json_encode($response);
    exit;
}

if (empty($enquiry_date)) {
    $response['message'] = 'Please select a date';
    echo json_encode($response);
    exit;
}

if (empty($message)) {
    $response['message'] = 'Message cannot be empty';
    echo json_encode($response);
    exit;
}

// Prevent past dates
$today = date('Y-m-d');
if ($enquiry_date < $today) {
    $response['message'] = 'Date cannot be in the past';
    echo json_encode($response);
    exit;
}

// Escape values
$enquiry_date = mysqli_real_escape_string($conn, $enquiry_date);
$message      = mysqli_real_escape_string($conn, $message);

// Direct insert query
$sql = "
    INSERT INTO doctor_enquiry (doctor_id, enquiry_date, message)
    VALUES ('$doctor_id', '$enquiry_date', '$message')
";

if ($conn->query($sql)) {
    $response['success'] = true;
    $response['message'] = 'Your enquiry has been sent successfully';
} else {
    $response['message'] = 'Failed to submit enquiry';
}

$conn->close();
echo json_encode($response);
