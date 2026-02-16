<?php
session_start();
include_once("../../config.php");
date_default_timezone_set('Asia/Kolkata');

$response = ['success' => false];

if (isset($_POST['doctor_id'], $_POST['fees']) && isset($_SESSION['clinic_userid'])) {
    $doctorId = intval($_POST['doctor_id']);
    $clinicId = intval($_SESSION['clinic_userid']);
    $fees = floatval($_POST['fees']);

    if ($fees > 0) {
        $updateQuery = "UPDATE clinic_mapping SET fees = '$fees' WHERE doctor_id = '$doctorId' AND clinic_id = '$clinicId'";
        if (mysqli_query($conn, $updateQuery)) {
            $response['success'] = true;
        }
    }
}

echo json_encode($response);
?>
