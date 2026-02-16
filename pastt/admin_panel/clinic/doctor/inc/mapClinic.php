<?php
session_start();
include_once("../../config.php");
date_default_timezone_set('Asia/Kolkata');
error_reporting(E_ALL);
ini_set('display_errors', '1');
$response = ['success' => false];

if (isset($_POST['doctor_id'], $_POST['fee_amount'], $_SESSION['clinic_userid'])) {
    $doctorId = intval($_POST['doctor_id']);
    $clinicId = intval($_SESSION['clinic_userid']); // Get clinic ID from session
    $feeAmount = floatval($_POST['fee_amount']); // Ensure fee is a valid number
    $dateCreated = date('Y-m-d'); // Current Indian time format

    $sql = "INSERT INTO clinic_mapping (clinic_id, doctor_id, fees, status, date_created) 
            VALUES ('$clinicId', '$doctorId', '$feeAmount', 'active', '$dateCreated')";

    if (mysqli_query($conn, $sql)) {
        $response['success'] = true;
    }
}

echo json_encode($response);
?>