<?php
session_start();
include '../config/config.php';


header('Content-Type: application/json');

if (!isset($_SESSION['p_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$patient_id = $_SESSION['p_id'];

// Fetch notifications
$query = "SELECT * FROM notifications 
          WHERE patient_id = ? 
          ORDER BY created_at DESC 
          LIMIT 10";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $patient_id);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = [
        'id' => $row['id'],
        'message' => $row['message'],
        'link' => $row['link'],
        'icon' => $row['icon'],
        'is_read' => (bool)$row['is_read'],
        'created_at' => date('M d, Y h:i A', strtotime($row['created_at']))
    ];
}

// Count unread notifications
$query = "SELECT COUNT(*) as unread_count FROM notifications 
          WHERE patient_id = ? AND is_read = 0";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $patient_id);
$stmt->execute();
$result = $stmt->get_result();
$unread_count = $result->fetch_assoc()['unread_count'];

echo json_encode([
    'notifications' => $notifications,
    'unread_count' => $unread_count
]);
?>