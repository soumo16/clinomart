<?php
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = $_POST['doctor_id'] ?? null;
    $clinic_id = $_POST['clinic_id'] ?? null;

    if (!$doctor_id || !$clinic_id) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        exit;
    }

    // Unset previous booking session data
    unset($_SESSION['booking_doctor']);
    unset($_SESSION['booking_clinic']);

    // Set new session values
    $_SESSION['booking_doctor'] = $doctor_id;
    $_SESSION['booking_clinic'] = $clinic_id;

    echo json_encode(['success' => true]);
    exit;
}
