<?php
include_once("../../config/config.php");
header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

$allowedStatuses = ['active', 'pending', 'inactive'];

if (!$id || !in_array($status, $allowedStatuses)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request'
    ]);
    exit;
}

// escape status for safety
$status = mysqli_real_escape_string($conn, $status);

$sql = "UPDATE clinic_mapping 
        SET status = '$status' 
        WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Doctor approved successfully'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to update status'
    ]);
}
