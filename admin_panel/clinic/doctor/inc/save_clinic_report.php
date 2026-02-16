<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

include_once("../../config.php");


$response = [
    'status' => false,
    'msg' => 'Invalid request'
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode($response);
    exit;
}

// Get inputs
$clinic_id = isset($_POST['clinic_id']) ? (int)$_POST['clinic_id'] : 0;
$doctor_id = isset($_SESSION['clinic_userid']) ? (int)$_SESSION['clinic_userid'] : 0;

$title     = trim($_POST['title'] ?? '');
$message   = trim($_POST['message'] ?? '');

// Basic validation
if ($clinic_id <= 0 || $doctor_id <= 0) {
    $response['msg'] = 'Invalid clinic or doctor';
    echo json_encode($response);
    exit;
}

if ($title === '') {
    $response['msg'] = 'Title is required';
    echo json_encode($response);
    exit;
}

if ($message === '') {
    $response['msg'] = 'Message is required';
    echo json_encode($response);
    exit;
}

// Use today as report date
$report_date = date('Y-m-d');

// Escape values (since you prefer no bind_param)
$title   = mysqli_real_escape_string($conn, $title);
$message = mysqli_real_escape_string($conn, $message);

// Insert
$sql = "
    INSERT INTO clinic_reports
        (clinic_id, doctor_id, title, message, report_date)
    VALUES
        ('$clinic_id', '$doctor_id', '$title', '$message', '$report_date')
";

if ($conn->query($sql)) {
    $response['status'] = true;
    $response['msg'] = 'Clinic report submitted successfully';
} else {
    $response['msg'] = 'Failed to submit report';
}

$conn->close();
echo json_encode($response);
