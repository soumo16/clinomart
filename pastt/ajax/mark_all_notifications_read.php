<?php
session_start();
include '../config/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['p_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

$query = "UPDATE notifications SET is_read = 1 
          WHERE patient_id = ? AND is_read = 0";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $_SESSION['p_id']);
$success = $stmt->execute();

echo json_encode(['success' => $success]);
?>