<?php
session_start();
require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';
include_once("../../config/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Function to generate OTP
function generateOTP()
{
    return rand(100000, 999999);
}

// Fetch company email from the database
$sql_qry = "SELECT companyEmail FROM content WHERE sl_no = '1'"; // Assuming sl_no '1' is the correct record
$res = $conn->query($sql_qry);

if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $companyEmail = $row['companyEmail'];
} else {
    echo json_encode(["status" => "failure", "message" => "Company email not found"]);
    exit;
}

// Extract data from the incoming request
$data = json_decode(file_get_contents("php://input"), true);

// Initialize table HTML

// Generate OTP
$otp = generateOTP();

// Save OTP in the session for verification
$_SESSION['otp'] = $otp;
$_SESSION['otp_time'] = time();

// Email Subject and Body
$subject = 'Your OTP for deleting user';
$message = "Your OTP is: $otp\n\n";

// Create a PHPMailer instance
$mail = new PHPMailer(true); // Passing `true` enables exceptions

try {
    //Server settings
    $mail->isSMTP();                                            // Set mailer to use SMTP
    $mail->Host = 'smtp.gmail.com';                    // Specify main and backup SMTP servers
    $mail->SMTPAuth = true;                                   // Enable SMTP authentication
    $mail->Username = 'cisdev192@gmail.com';           // SMTP username
    $mail->Password = 'qebwlvxwcgmkfshu';                  // SMTP password
    $mail->SMTPSecure = 'tls';                                  // Enable TLS encryption, `ssl` also accepted
    $mail->Port = 587;                                    // TCP port to connect to

    //Recipients
    $mail->setFrom('cisdev192@gmail.com', 'The Official Lassiwala');
    $mail->addAddress($companyEmail);                           // Add a recipient

    // Content
    $mail->isHTML(true);                                        // Set email format to HTML
    $mail->Subject = $subject;
    $mail->Body = $message;

    $mail->send();
    echo json_encode(["status" => "success", "otp" => $otp]);
} catch (Exception $e) {
    echo json_encode(["status" => "failure", "message" => "Error sending OTP email: " . $e->getMessage()]);
}
?>
