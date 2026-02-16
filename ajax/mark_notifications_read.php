<?php
session_start();
include '../config/config.php';


header('Content-Type: application/json');

if (!isset($_SESSION['p_id']) || !isset($_POST['notification_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

$notification_id = (int)$_POST['notification_id'];

$query = "UPDATE notifications SET is_read = 1 
          WHERE id = ? AND patient_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('ii', $notification_id, $_SESSION['p_id']);
$success = $stmt->execute();

echo json_encode(['success' => $success]);
?>