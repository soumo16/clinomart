<?php
include_once("../../config/config.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctorCode = $_POST['doctor_code'] ?? null;

    if ($doctorCode) {
        // Perform update logic here, e.g., mark as resubmitted
        $query = "UPDATE doctors SET status = 'resubmitted' WHERE doctorCode = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $doctorCode);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update status.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid doctor code.']);
    }
}
