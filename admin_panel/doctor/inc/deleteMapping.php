<?php
include_once("../../config/config.php");
header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);

if (!$id) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request'
    ]);
    exit;
}

$sql = "DELETE FROM clinic_mapping WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Doctor removed from clinic successfully'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to remove doctor'
    ]);
}
