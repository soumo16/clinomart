<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

// Get & validate inputs
$enquiry_id = isset($_POST['enquiry_id']) ? (int) $_POST['enquiry_id'] : 0;
$status     = $_POST['status'] ?? '';

$allowedStatus = ['new', 'read', 'closed'];

if ($enquiry_id <= 0) {
    $response['message'] = 'Invalid enquiry ID';
    echo json_encode($response);
    exit;
}

if (!in_array($status, $allowedStatus, true)) {
    $response['message'] = 'Invalid status value';
    echo json_encode($response);
    exit;
}

// Update status
$sql = "
    UPDATE doctor_enquiry
    SET status = '$status'
    WHERE id = '$enquiry_id'
";

if ($conn->query($sql)) {
    $response['success'] = true;
    $response['message'] = 'Enquiry status updated successfully';
} else {
    $response['message'] = 'Failed to update enquiry status';
}

$conn->close();
echo json_encode($response);
