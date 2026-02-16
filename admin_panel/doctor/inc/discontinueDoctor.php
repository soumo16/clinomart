<?php
include_once("../../config/config.php");
session_start();
header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);
$discontinueremarks = $_POST['discontinueremarks'] ?? '';
$discontinuetype = $_POST['discontinuetype'] ?? '';

$disconBy = $_SESSION["inv_userid"] ?? 0; // admin or clinic user id

if (!$id || !$discontinueremarks || !$discontinuetype || !$disconBy) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request'
    ]);
    exit;
}

$remarks = $conn->real_escape_string($discontinueremarks);
$type = $conn->real_escape_string($discontinuetype);
$date = date('Y-m-d H:i:s');

/**
 * Decide userType dynamically
 * If you already store role in session, adjust this logic
 */
$userType = ($_SESSION['inv_usertype'] ?? '') === 'admin' ? 'admin' : 'clinic';

$sql = "
    UPDATE clinic_mapping SET
        discontinuestatus = 'Y',
        userType = '$userType',
        discontinueremarks = '$remarks',
        discontinuetype = '$type',
        disconby = '$disconBy',
        disconddate = '$date'
    WHERE id = $id
";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Doctor discontinued successfully'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to discontinue doctor'
    ]);
}
