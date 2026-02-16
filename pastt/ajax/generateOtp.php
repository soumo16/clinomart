<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../admin_panel/PHPMailer/src/PHPMailer.php';
require '../admin_panel/PHPMailer/src/SMTP.php';
require '../admin_panel/PHPMailer/src/Exception.php';

include '../config/config.php';

$email = $_POST['email'] ?? '';
$response = ['sent' => false, 'message' => ''];

if (!empty($email)) {
    $query = "SELECT id, fname, lname FROM patients WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_email'] = $email;
        $_SESSION['otp_time'] = time();

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'cisdev192@gmail.com';
            $mail->Password = 'qebwlvxwcgmkfshu';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;


            $mail->setFrom('no-reply@clinomart.com', 'Clinomart');
            $mail->addAddress($email, $row['fname'] . ' ' . $row['lname']);

            $mail->isHTML(true);
            $mail->Subject = 'Your OTP for Clinomart Login';
            $mail->Body = "
            <div style='background:#fff; padding:20px; font-family:Segoe UI; color:#15558D; text-align:center;'>
                <img src='https://clinomart.com/logo.png' style='width:150px; margin-bottom:20px;'/>
                <h2 style='color:#91C558;'>Clinomart Doctor Appointment</h2>
                <p>Hello {$row['fname']}, use the OTP below to login:</p>
                <h1 style='color:#15558D; font-size:32px; letter-spacing:5px;'>{$otp}</h1>
                <p style='font-size:14px; color:#555;'>Valid for 5 minutes.</p>
            </div>";

            $mail->send();
            $response['sent'] = true;
        } catch (Exception $e) {
            $response['message'] = "Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        $response['message'] = 'Email not found';
    }
} else {
    $response['message'] = 'Invalid email';
}

echo json_encode($response);
