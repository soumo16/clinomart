<?php
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';
require './PHPMailer/src/Exception.php';
include_once("./config/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_POST['action'] == 'approve') {

    $name         = trim($_POST['name']);
    $decodedId    = intval($_POST['decodedId']);
    $email        = trim($_POST['email']);
    $doctorCode   = trim($_POST['doctorCode']);
    $username     = trim($_POST['username']);

    // Generate a safe password (8-10 characters)
    $randomPassword = substr(bin2hex(random_bytes(4)), 0, 10);

    date_default_timezone_set('Asia/Kolkata');
    $joiningDate   = date('d/m/Y');
    $joiningDate_DB = date('Y-m-d');

    // Hash password before storing
    $hashedPassword = password_hash($randomPassword, PASSWORD_DEFAULT);

    /** 🟢 SEND EMAIL **/
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'cisdev192@gmail.com';
        $mail->Password   = 'qebwlvxwcgmkfshu';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('cisdev192@gmail.com', 'Clinomart');
        $mail->addAddress($email, $name);
        $mail->isHTML(true);
        $mail->Subject = '🎉 Your Clinomart Profile Has Been Approved';

        $loginURL = "https://clinomart.com/admin_panel/clinic/signin-clinic.php";

        $mail->Body = "
        <html>
        <body style='font-family: Arial, sans-serif; background:#f7f7f7; padding:0; margin:0;'>
            <div style='max-width:600px;margin:20px auto;background:#fff;border-radius:8px;overflow:hidden;border:1px solid #e0e0e0;'>
                
                <div style='text-align:center; padding:20px;'>
                    <img src='https://clinomart.sftslnspanel.com/clinic/logo.png' width='120'>
                </div>

                <img src='https://clinomart.sftslnspanel.com/clinic/banner.png' width='100%'>

                <div style='padding:25px;text-align:center;'>
                    <h2 style='color:#4CAF50;'>Welcome to Clinomart!</h2>
                    <p style='font-size:15px;'>Dear <b>$name</b>,</p>
                    
                    <p style='font-size:15px;line-height:1.6;'>
                        🎉 Your profile has been <strong>approved successfully</strong> and will be live shortly on Clinomart.
                    </p>

                    <p style='background:#f5f5f5;padding:12px;border-radius:5px;margin-top:18px;text-align:left;'>
                        <b>Doctor ID:</b> $doctorCode <br>
                        <b>Username:</b> $username <br>
                        <b>Password:</b> $randomPassword <br>
                        <b>Joining Date:</b> $joiningDate
                    </p>

                    <p style='font-size:15px;margin-top:18px;'>
                        You can now log in to your dashboard using the button below:
                    </p>

                    <a href='$loginURL' 
                       style='background:#4CAF50;color:#fff;padding:12px 22px;
                       font-size:16px;text-decoration:none;border-radius:5px;
                       display:inline-block;margin-top:12px;'>
                       Login to Clinomart
                    </a>

                    <br><br>
                    <p style='font-size:14px;color:#444;'>Thank you for choosing Clinomart. We are happy to have you onboard.</p>
                </div>

                <div style='background:#fafafa;padding:16px;text-align:center;font-size:13px;color:#666;'>
                    © 2025 Clinomart. All Rights Reserved.
                    <br>
                    <a href='https://clinomart.sftslnspanel.com/privacy-policy' style='color:#4CAF50;'>Privacy Policy</a> |
                    <a href='https://clinomart.sftslnspanel.com/terms-of-service' style='color:#4CAF50;'>Terms of Service</a>
                </div>
            </div>
        </body>
        </html>
        ";

        /** Send email **/
        if ($mail->send()) {

            // Save user → approved + hashed password
            $sql = "
                UPDATE doctors 
                SET 
                    status='approved',
                    doctorStatus='active',
                    password='$hashedPassword',
                    joiningDate='$joiningDate_DB'
                WHERE id = $decodedId
            ";

            if ($conn->query($sql)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'DB Update Failed']);
            }

        } else {
            echo json_encode(['success' => false, 'message' => 'Mail Fail']);
        }

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
