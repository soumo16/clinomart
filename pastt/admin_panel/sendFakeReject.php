<?php
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';
require './PHPMailer/src/Exception.php';
include_once("./config/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Process Rejection
if ($_POST['action'] == 'reject') {
    $reason = $_POST['reason'];
    $name = $_POST['name'];
    $doctorId = $_POST['id']; // Assuming doctor ID is passed in the POST data
    $email = $_POST['email'];
    // Update the doctors table
    $updateQuery = "UPDATE doctors SET status = 'rejected', reason = ? WHERE id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param('si', $reason, $doctorId);

    if ($stmt->execute()) {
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
            $mail->addAddress($email,$name);  // Rejection email address
            $mail->Subject = 'Clinomart Profile Rejection Notification';

            // Email Body (HTML content)
            $mail->Body = "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Clinomart Profile Rejection</title>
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
                        <h1>Profile Rejection Notification</h1>
                        <p>
                            Unfortunately, the profile for <strong>$name</strong> has been rejected due to the following reason: 
                            <strong>$reason</strong>.
                        </p>
                        <p>
                            We appreciate your efforts and encourage you to visit our website for more information.
                        </p>
                        <a href='https://clinomart.sftslnspanel.com/' class='btn btn-primary' style='color:white !important;'>Visit Website</a>
                    </div>

                    <!-- Footer -->
                    <div class='email-footer'>
                        © 2025 Clinomart. All rights reserved.  
                        <br>
                        <a href='https://clinomart.sftslnspanel.com/privacy-policy' style='color: #01579E; text-decoration: none;'>Privacy Policy</a> | 
                        <a href='https://clinomart.sftslnspanel.com/terms-of-service' style='color: #01579E; text-decoration: none;'>Terms of Service</a>
                    </div>
                </div>
            </body>
            </html>
            ";

            $mail->isHTML(true);
            
            if ($mail->send()) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false]);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Database update failed']);
    }

    $stmt->close();
    $conn->close();
}
?>
