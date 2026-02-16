<?php
require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';
include_once("../../config/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name       = $conn->real_escape_string($_POST["name"]);
    $email      = $conn->real_escape_string($_POST["email"]);
    $address    = $conn->real_escape_string($_POST["address"]);
    $aadhar     = $conn->real_escape_string($_POST["aadhar"]);
    $mobile     = $conn->real_escape_string($_POST["mobile"]);
    $username   = $conn->real_escape_string($_POST["username"]);
    $password   = $conn->real_escape_string($_POST["password"]); // direct insert
    $executiveId = generateId($name);

    $sql = "INSERT INTO executive_table 
    (name, executiveId, address, address_line1, city, state, pincode, mobile, email, aadhar, status, joiningDate, creationDate, username, password) 
    VALUES 
    ('$name', '$executiveId', '$address', '{$conn->real_escape_string($_POST["address_line1"])}', '{$conn->real_escape_string($_POST["city"])}', '{$conn->real_escape_string($_POST["state"])}', '{$conn->real_escape_string($_POST["pincode"])}', '$mobile', '$email', '$aadhar', 'Active', CURDATE(), CURDATE(), '$username', '$password')";

    if ($conn->query($sql) === TRUE) {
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
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = "Welcome to Clinomart - Profile Confirmation";

            $mail->Body = "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Welcome to Clinomart</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f7f7f7; }
                    .email-container { max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 10px; overflow: hidden; border:1px solid #ddd; }
                    .email-header { text-align: center; padding: 20px; background: #ffffff; }
                    .email-header img { max-width: 150px; }
                    .email-body { padding: 25px; text-align: center; color: #333; }
                    .email-body h1 { color: #01579E; margin-bottom: 10px; }
                    .email-body p { font-size: 16px; line-height: 1.5; margin: 15px 0; }
                    .btn { display: inline-block; padding: 12px 20px; margin: 10px; text-decoration: none; color: #fff; font-weight: bold; border-radius: 5px; }
                    .btn-primary { background-color: #01579E; }
                    .btn-secondary { background-color: #28a745; }
                    .btn:hover { opacity: 0.9; }
                    .email-footer { padding: 20px; background-color: #f7f7f7; text-align: center; font-size: 14px; color: #666; }
                    .email-footer a { color: #01579E; text-decoration: none; margin:0 5px; }
                </style>
            </head>
            <body>
                <div class='email-container'>
                    <div class='email-header'>
                        <img src='https://clinomart.sftslnspanel.com/clinic/logo.png' alt='Clinomart Logo'>
                    </div>
                    <div class='email-body'>
                        <h1>Welcome to Clinomart!</h1>
                        <p>Dear <strong>$name</strong>,</p>
                        <p>Thank you for joining <strong>Clinomart</strong> as an executive/doctor. Your profile has been successfully registered.</p>
                        <p>Your login credentials are:</p>
                        <p><strong>Username:</strong> $username<br><strong>Password:</strong> $password</p>
                        <p>We are excited to have you onboard. Please click below to view your profile and complete any additional steps.</p>
                        <a href='$base_url' class='btn btn-primary' style='color:white !important;'>Login Panel</a>
                        <a href='$base_url' class='btn btn-secondary' style='color:white !important;'>Contact Support</a>
                    </div>
                    <div class='email-footer'>
                        &copy; 2025 Clinomart. All rights reserved.<br>
                        <a href='#'>Privacy Policy</a> | <a href='#'>Terms of Service</a>
                    </div>
                </div>
            </body>
            </html>
            ";

            $mail->send();

            $insertedId = $conn->insert_id;
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insert_user_qry = "INSERT INTO users (name, email, mobile, address, username, password, usertype, userid, useraccess, status) 
    VALUES ('$name', '$email', '$mobile', '$address', '$username', '$hashedPassword', 'executive', '$insertedId', 'yes', 'active')";

            if ($conn->query($insert_user_qry) === TRUE) {
                echo json_encode(["status" => "Success", "message" => "Welcome email sent and user added successfully"]);
            } else {
                echo json_encode(["status" => "failure", "message" => "Error inserting into users table: " . $conn->error]);
            }
        } catch (Exception $e) {
            echo json_encode(["status" => "failure", "message" => "Error sending email: " . $mail->ErrorInfo]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Error inserting into executive table: " . $conn->error]);
    }

    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}

function generateId($name)
{
    $names = explode(" ", $name);
    $firstName = $names[0];
    $lastName = end($names);
    $firstLetterFirstName = substr($firstName, 0, 1);
    $firstLetterLastName = substr($lastName, 0, 1);
    $randomNumbers = mt_rand(100, 999);
    return strtoupper($firstLetterFirstName . $firstLetterLastName . $randomNumbers);
}