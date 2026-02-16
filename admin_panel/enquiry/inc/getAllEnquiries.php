<?php
session_start();
include '../../config/config.php';
header('Content-Type: application/json');

$response = [];

// Fetch all requests
$sql = "SELECT id, name, date, email, message, status, createdAt FROM enquiries ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
    exit;
}

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

if (count($data) > 0) {
    echo json_encode([
        "status" => "success",
        "data"   => $data
    ]);
} else {
    echo json_encode([
        "status" => "success",
        "data"   => []
    ]);
}
?>
