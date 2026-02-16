<?php
include_once("../../config/config.php");
session_start();
header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);
$revertBy = $_SESSION["inv_userid"] ?? 0;

if (!$id || !$revertBy) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request'
    ]);
    exit;
}

$sql = "
    UPDATE clinic_mapping SET
        discontinuestatus = 'N',
        userType = NULL,
        discontinueremarks = NULL,
        discontinuetype = NULL,
        disconby = NULL,
        disconddate = NULL
    WHERE id = $id
";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Doctor reverted successfully'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to revert doctor'
    ]);
}
