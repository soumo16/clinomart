<?php
require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';
include_once("../../config/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

$response = ['success' => false];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $name = $_POST['name'];
    $id = $_POST['id']; // Get the doctor's ID

    if (!empty($email) && !empty($name)) {
        $mail = new PHPMailer(true);
        $encryptedId = urlencode(base64_encode($id));
        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'cisdev192@gmail.com';
            $mail->Password = 'qebwlvxwcgmkfshu';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            // Sender and recipient
            $mail->setFrom('cisdev192@gmail.com', 'Clinomart');
            $mail->addAddress($email);  // Approval email address

            // Email subject
            $mail->Subject = 'Clinomart Doctor Verification Email';

            // Email body (HTML)
            $mail->isHTML(true);
            $mail->Body = "
                <!DOCTYPE html>
                <html lang='en'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>Clinomart Verification Email</title>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            margin: 0;
                            padding: 0;
                            background-color: #f7f7f7;
                        }
                        .email-container {
                            max-width: 600px;
                            margin: 20px auto;
                            background-color: #ffffff;
                            border: 1px solid #e0e0e0;
                            border-radius: 8px;
                            overflow: hidden;
                        }
                        .email-header {
                            text-align: center;
                            background-color: #ffffff;
                            padding: 20px;
                            border-bottom: 1px solid #e0e0e0;
                        }
                        .email-header img {
                            max-width: 150px;
                            background-color: #ffffff;
                            border: 5px solid #f7f7f7;
                       
                        }
                        .email-banner {
                            width: 100%;
                            height: auto;
                        }
                        .email-body {
                            padding: 20px;
                            text-align: center;
                            color: #333333;
                        }
                        .email-body h1 {
                            color: #01579E;
                            margin-bottom: 10px;
                        }
                        .email-body p {
                            font-size: 16px;
                            line-height: 1.5;
                            margin: 10px 0;
                        }
                        .email-footer {
                            padding: 20px;
                            background-color: #f7f7f7;
                            text-align: center;
                            font-size: 14px;
                            color: #666666;
                        }
                        .btn {
                            display: inline-block;
                            padding: 12px 20px;
                            margin: 10px;
                            text-decoration: none;
                            color: #ffffff;
                            font-size: 16px;
                            font-weight: bold;
                            border-radius: 4px;
                        }
                        .btn-primary {
                            background-color: #01579E;
                        }
                        .btn-secondary {
                            background-color: #85C13E;
                        }
                        .btn:hover {
                            opacity: 0.9;
                        }
                    </style>
                </head>
                <body>
                    <div class='email-container'>
                        <!-- Header -->
                        <div class='email-header'>
                            <img src='https://clinomart.sftslnspanel.com/clinic/logo.png' alt='Clinomart Logo'>
                        </div>

                        <!-- Banner -->
                        <img class='email-banner' src='https://clinomart.sftslnspanel.com/clinic/banner.png' alt='Clinomart Banner'>

                        <!-- Body -->
                        <div class='email-body'>
                            <h1>Profile Confirmation Required</h1>
                            <p>
                                A doctor profile for <strong>$name</strong> has been registered on <strong>Clinomart</strong>.  
                                We need your acceptance to confirm the registration.  
                                Please review the details and let us know your decision.
                            </p>
                            <!-- Buttons -->
                          <a href='$base_url/doctor_verification.php?doc=$encryptedId' class='btn btn-primary' style='color:white !important;'>View Profiling</a>
                            <a href='#' class='btn btn-secondary' style='color:white !important;'>Contact Us</a>
                        </div>

                        <!-- Footer -->
                        <div class='email-footer'>
                            © 2025 Clinomart. All rights reserved.  
                            <br>
                            <a href='#' style='color: #01579E; text-decoration: none;'>Privacy Policy</a> | 
                            <a href='#' style='color: #01579E; text-decoration: none;'>Terms of Service</a>
                        </div>
                    </div>
                </body>
                </html>
            ";

            // Send email
            if ($mail->send()) {
                // Update the doctor's status to 'forwarded' in the database

                $query = "UPDATE doctors SET status = 'forwarded' WHERE id = $id";

                // Execute the query directly
                mysqli_query($conn, $query);

                $response['success'] = true;
            }
        } catch (Exception $e) {
            error_log('Email error: ' . $mail->ErrorInfo);
        }
    }
}

header('Content-Type: application/json');
echo json_encode($response);
