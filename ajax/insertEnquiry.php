<?php
include '../config/config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../admin_panel/PHPMailer/src/PHPMailer.php';
require '../admin_panel/PHPMailer/src/SMTP.php';
require '../admin_panel/PHPMailer/src/Exception.php';

header('Content-Type: application/json');

// Validate request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}



// Collect post data
$name  = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$date  = date('Y-m-d');
$message = $_POST['message'] ?? '';

// Format
$createdAt = date('Y-m-d H:i:s');
$status = "pending";

// SQL Insert
$sql = "INSERT INTO enquiries 
        (date, name, email, message, status, createdAt)
        VALUES (
            '$date',
            '$name',
            '$email',
            '$message',
            '$status',
            '$createdAt'
        )";

if (!mysqli_query($conn, $sql)) {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
    exit;
}

// ✉️ Send Email to Admin
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'cisdev192@gmail.com';
    $mail->Password   = 'qebwlvxwcgmkfshu';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // From app
    $mail->setFrom('no-reply@clinomart.com', 'Clinomart');

    // Send to admin
    $mail->addAddress('contact.clinomart@gmail.com', 'Clinomart Admin');

    $mail->isHTML(true);
    $mail->Subject = "New Enquiry from $name";

    $mail->Body = "
        <div style='padding:18px;font-family:Segoe UI; background:#ffffff;border:1px solid #ddd;'>
            <h2 style='color:#15558D;'>New Enquiry</h2>
            <p><b>Name:</b> {$name}</p>
            <p><b>Email:</b> {$email}</p>
            <p><b>Date:</b> {$date}</p>
            <p><b>Message:</b></p>
            <p style='padding:10px;background:#f7f7f7;border-radius:5px;'>{$message}</p>
            <hr/>
            <p style='font-size:14px;color:#777;'>Submitted at {$createdAt}</p>
        </div>";

    $mail->send();
} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Mailer Error: {$mail->ErrorInfo}"
    ]);
    exit;
}

mysqli_close($conn);

// Response
echo json_encode(["status" => "success"]);
