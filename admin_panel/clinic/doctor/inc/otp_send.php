<?php
session_start();
require '../../../PHPMailer/src/PHPMailer.php';
require '../../../PHPMailer/src/SMTP.php';
require '../../../PHPMailer/src/Exception.php';
include_once ("../../config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Function to generate OTP
function generateOTP()
{
    return rand(100000, 999999);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST["email"]);
    // Generate OTP
    $otp = generateOTP();

    // Save OTP in the session for verification
    $_SESSION['otp'] = $otp;
    $_SESSION['otp_time'] = time();

    // Email Subject and Body
    $subject = 'Your OTP for Registration';
    $message = 'Your OTP is: ' . $otp;

    // Create a PHPMailer instance
    $mail = new PHPMailer(true); // Passing `true` enables exceptions

    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'cisdev192@gmail.com';
        $mail->Password = 'qebwlvxwcgmkfshu';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->setFrom('cisdev192@gmail.com', 'Clinomart');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = nl2br($message);
        $mail->send();
        echo json_encode(["status" => "success", "otp" => $otp]);
    } catch (Exception $e) {
        echo json_encode(["status" => "failure", "message" => "Error sending OTP email: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}


?>