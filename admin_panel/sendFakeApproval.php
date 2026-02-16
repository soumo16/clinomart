<?php
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';
require './PHPMailer/src/Exception.php';
include_once("./config/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Process Approval
if ($_POST['action'] == 'approve') {
    $name = $_POST['name'];
    $decodedId = $_POST['decodedId']; // Get the decoded ID from the AJAX request
    $email = $_POST['email'];
    $doctorCode = $_POST['doctorCode'];
    // Generate random password
    $randomPassword = bin2hex(random_bytes(8)); // Generate a random 16-character password (8 bytes)
    // Set the timezone to Asia/Kolkata (Indian Standard Time)
    date_default_timezone_set('Asia/Kolkata');

    // Get today's date in dd/mm/yyyy format
    $joiningDate = date('d/m/Y');
    $joiningDatee = date('Y-m-d');
    // Hash the password before saving it to the database (you can use PASSWORD_DEFAULT for a strong hashing algorithm)
    $hashedPassword = password_hash($randomPassword, PASSWORD_DEFAULT);

    // Set up PHPMailer
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'cisdev192@gmail.com';
        $mail->Password = 'qebwlvxwcgmkfshu';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Sender and recipient
        $mail->setFrom('cisdev192@gmail.com', 'Clinomart');
        $mail->addAddress($email, $name);  // Rejection email address
        $mail->Subject = 'Clinomart Profile Approval Notification';

        // Email Body (HTML content)
        $mail->Body = "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Clinomart Profile Approval</title>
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
                    color: #4CAF50;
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
                    background-color: #4CAF50;
                }
                .btn:hover {
                    opacity: 0.9;
                }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='email-header'>
                    <img src='https://clinomart.sftslnspanel.com/clinic/logo.png' alt='Clinomart Logo'>
                </div>
                <img class='email-banner' src='https://clinomart.sftslnspanel.com/clinic/banner.png' alt='Clinomart Banner'>
                <div class='email-body'>
                    <h1>Profile Approval Successful</h1>
                    <p>Congratulations! The profile for <strong>$name</strong> has been successfully approved and will be live soon on Clinomart.</p>
                    <p>Here are the details of your profile:</p>
                    <p><strong>Doctor ID:</strong> $doctorCode</p>
                    <p><strong>Username:</strong> {$_POST['username']}</p> <!-- Insert the username dynamically here -->
                    <p><strong>Password:</strong> $randomPassword</p>
                     <p><strong>Joining Date:</strong> $joiningDate</p> 
                    <p>Thank you for your cooperation. You can visit our website to explore more services and features.</p>
                    <a href='$base_url/clinic' class='btn btn-primary' style='color:white !important;'>Login To Clinomart</a>
                </div>
                <div class='email-footer'>
                    © 2025 Clinomart. All rights reserved.  
                    <br>
                    <a href='https://clinomart.sftslnspanel.com/privacy-policy' style='color: #4CAF50; text-decoration: none;'>Privacy Policy</a> | 
                    <a href='https://clinomart.sftslnspanel.com/terms-of-service' style='color: #4CAF50; text-decoration: none;'>Terms of Service</a>
                </div>
            </div>
        </body>
        </html>
        ";

        $mail->isHTML(true);

        if ($mail->send()) {
            // Update the profile status to 'approved' where the ID matches and set the new password
            $updateQuery = "UPDATE doctors SET status = 'approved', doctorStatus = 'active', password = '$randomPassword', joiningDate = '$joiningDatee' WHERE id = $decodedId";
            $result = $conn->query($updateQuery);

            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false]);
            }
        } else {
            echo json_encode(['success' => false]);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
