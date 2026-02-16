<?php
require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';
include_once("../../config/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $conn->real_escape_string($_POST["cancelId"]);
    $reason = $conn->real_escape_string($_POST["reason"]);

    // Step 1: Get all booking_no values and patient_id for the given schedule_id
    $bookingNos = [];
    $patientIds = [];
    $result = $conn->query("SELECT booking_no, patient_id FROM booking_table WHERE schedule_id = '$id'");

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $bookingNos[] = $row['booking_no'];
            $patientIds[] = $row['patient_id'];
        }
        $result->free();
    }

    // Step 2: Update booking_table
    $sql = "UPDATE booking_table 
            SET cancel_reason = '$reason', status = 'cancelled' 
            WHERE schedule_id = '$id'";

    if ($conn->query($sql)) {
        if (!empty($bookingNos)) {
            $quotedList = "'" . implode("','", $bookingNos) . "'";
            $updatePayment = "UPDATE payment_table SET payment_status = 'refunded' WHERE booking_no IN ($quotedList)";
            $conn->query($updatePayment);
            foreach ($patientIds as $patientId) {
                $cancelMessage = "Your appointment has been cancelled. Reason: $reason";
                $conn->query("INSERT INTO notifications (patient_id, message, icon) 
                             VALUES ('$patientId', '$cancelMessage', 'fa-calendar-times')");
                $refundMessage = "Your money has been refunded. Please check your wallet";
                $conn->query("INSERT INTO notifications (patient_id, message, icon, link) 
                             VALUES ('$patientId', '$refundMessage', 'fa-wallet', 'wallet.php')");

                // $conn->query("UPDATE patients SET wallet = wallet + [amount] WHERE id = '$patientId'");
            }
        }

        echo json_encode(["status" => "success", "message" => "Booking(s) cancelled, payment(s) refunded, and notifications sent."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error updating booking: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
