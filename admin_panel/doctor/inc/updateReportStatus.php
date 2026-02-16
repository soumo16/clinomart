<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

include_once("../../config/config.php");


$response = [
    'success' => false,
    'message' => 'Invalid request'
];

// Allow only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode($response);
    exit;
}

// Get inputs
$report_id = isset($_POST['report_id']) ? (int)$_POST['report_id'] : 0;
$status    = $_POST['status'] ?? '';

// Allowed statuses
$allowedStatus = ['reviewed', 'resolved'];

if ($report_id <= 0) {
    $response['message'] = 'Invalid report ID';
    echo json_encode($response);
    exit;
}

if (!in_array($status, $allowedStatus, true)) {
    $response['message'] = 'Invalid status';
    echo json_encode($response);
    exit;
}

// Update report status
$sql = "
    UPDATE clinic_reports
    SET status = '$status'
    WHERE id = '$report_id'
";

if ($conn->query($sql)) {
    $response['success'] = true;
    $response['message'] = 'Report status updated successfully';
} else {
    $response['message'] = 'Failed to update report status';
}

$conn->close();
echo json_encode($response);
