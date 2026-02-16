<?php
session_start();
header('Content-Type: application/json');

include '../../config/config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';

// Validate request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}

$id     = $_POST['id'] ?? 0;
$name   = $_POST['name'] ?? '';
$email  = $_POST['email'] ?? '';
$reply  = $_POST['reply'] ?? '';

if (!$id || !$email || !$reply) {
    echo json_encode(["status" => "error", "message" => "Missing required data"]);
    exit;
}

/** ✏️ Get enquiry details */
$q = mysqli_query($conn, "SELECT * FROM enquiries WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo json_encode(["status" => "error", "message" => "Enquiry not found"]);
    exit;
}

$issue      = $data['message'];
$createdAt  = $data['createdAt'];
$date       = date('d-m-Y', strtotime($createdAt));

/** 🟢 Update status */
mysqli_query($conn, "UPDATE enquiries SET status='checked' WHERE id='$id'");

/** ✉️ Send Reply Email */
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'cisdev192@gmail.com'; // SMTP User
    $mail->Password   = 'qebwlvxwcgmkfshu';    // SMTP App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Sender
    $mail->setFrom('no-reply@clinomart.com', 'Clinomart Support');

    // Send to user email
    $mail->addAddress($email, $name);

    $mail->isHTML(true);
    $mail->Subject = "Response to Your Enquiry – Clinomart";

    $mail->Body = "
        <div style='font-family:Segoe UI; padding:18px;'>
            <h2 style='color:#15558D;'>Clinomart — Your Enquiry Response</h2>

            <p>Hello <b>$name</b>,</p>

            <p>This is regarding your enquiry submitted on <b>$date</b>.</p>

            <br/>

            <p><b>Reply from Clinomart:</b></p>
            <div style='padding:10px;background:#e8f8ff;border:1px solid #b6e0ff;border-radius:5px;'>$reply</div>

            <br/>

            <p>If you need further help, reply to this email.</p>

            <hr/>
            <p style='font-size:13px;color:#777;'>Clinomart Support Team</p>
        </div>
    ";

    $mail->send();

    echo json_encode(["status" => "success"]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Mailer Error: " . $mail->ErrorInfo
    ]);
}
