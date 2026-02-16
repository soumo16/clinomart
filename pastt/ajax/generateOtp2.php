<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../admin_panel/PHPMailer/src/PHPMailer.php';
require '../admin_panel/PHPMailer/src/SMTP.php';
require '../admin_panel/PHPMailer/src/Exception.php';

include '../config/config.php';

$firstName = $_POST['firstName'] ?? '';
$lastName  = $_POST['lastName'] ?? '';
$email     = $_POST['email'] ?? '';
$response  = ['sent' => false, 'message' => ''];

if (!empty($firstName) && !empty($lastName) && !empty($email)) {

    // Check if email already exists in patients table
    $query = "SELECT id FROM patients WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 0) {
        // Generate OTP
        $otp = rand(100000, 999999);
        $_SESSION['reg_otp'] = $otp;        // Registration OTP session
        $_SESSION['reg_email'] = $email;
        $_SESSION['reg_time'] = time();
        $_SESSION['reg_fname'] = $firstName;
        $_SESSION['reg_lname'] = $lastName;

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'cisdev192@gmail.com';
            $mail->Password   = 'qebwlvxwcgmkfshu';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('no-reply@clinomart.com', 'Clinomart');
            $mail->addAddress($email, $firstName . ' ' . $lastName);

            $mail->isHTML(true);
            $mail->Subject = 'Your Registration OTP for Clinomart';
            $mail->Body = "
            <div style='background:#fff; padding:20px; font-family:Segoe UI; color:#15558D; text-align:center;'>
                <img src='https://clinomart.com/logo.png' style='width:150px; margin-bottom:20px;'/>
                <h2 style='color:#91C558;'>Clinomart Doctor Appointment</h2>
                <p>Hello {$firstName}, use the OTP below to complete your registration:</p>
                <h1 style='color:#15558D; font-size:32px; letter-spacing:5px;'>{$otp}</h1>
                <p style='font-size:14px; color:#555;'>Valid for 5 minutes.</p>
            </div>";

            $mail->send();
            $response['sent'] = true;

        } catch (Exception $e) {
            $response['message'] = "Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        $response['message'] = 'Email already exists. Please login.';
    }
} else {
    $response['message'] = 'Invalid input';
}

echo json_encode($response);
