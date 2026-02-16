<?php
require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';

include_once("../../config/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

$response = ['success' => false];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode($response);
    exit;
}

$email = $_POST['email'] ?? '';
$name  = $_POST['name'] ?? '';
$id    = (int)($_POST['id'] ?? 0);

if (!$email || !$name || !$id) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

/* ===============================
   BUILD URLS
=============================== */
$encryptedId     = urlencode(base64_encode($id));
$verificationUrl = $base_url . "/doctor_verification.php?doc=" . $encryptedId;
$contactUrl      = $base_url . "/doctor_enquiry.php?doc=" . $encryptedId;

/* ===============================
   FETCH DOCTOR IMAGE PATH
=============================== */
$imgRes = mysqli_query($conn, "SELECT doctorImg FROM doctors WHERE id = $id");
$imgRow = mysqli_fetch_assoc($imgRes);

$doctorImgPath = $imgRow['doctorImg'] ?? '';

if (!$doctorImgPath) {
    echo json_encode(['success' => false, 'message' => 'Doctor image not found']);
    exit;
}

/* ===============================
   PATH SETUP
=============================== */
$doctorImgPath = str_replace('\\', '/', $doctorImgPath);
$relativeDir   = dirname($doctorImgPath) . '/';
$qrFsDir       = '../../doctor/inc/' . $relativeDir;

if (!is_dir($qrFsDir)) {
    mkdir($qrFsDir, 0755, true);
}

/* ===============================
   GENERATE QR (NO LIBRARY)
=============================== */
$qrFileName = 'doctor_qr_' . $id . '.png';
$qrFsPath   = $qrFsDir . $qrFileName;

$qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='
    . urlencode($verificationUrl);

$ch = curl_init($qrApiUrl);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_TIMEOUT => 15,
]);

$qrImage = curl_exec($ch);
curl_close($ch);

if ($qrImage === false) {
    echo json_encode(['success' => false, 'message' => 'QR generation failed']);
    exit;
}

file_put_contents($qrFsPath, $qrImage);

$qrDbPath = $relativeDir . $qrFileName;

mysqli_query(
    $conn,
    "UPDATE doctors SET qr_code = '$qrDbPath' WHERE id = $id"
);

/* ===============================
   SEND EMAIL
=============================== */
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'cisdev192@gmail.com';
    $mail->Password   = 'qebwlvxwcgmkfshu'; // move to env in live
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('cisdev192@gmail.com', 'Clinomart');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Clinomart Doctor Verification Email';

    $mail->Body = "
<!DOCTYPE html>
<html>
<head>
<meta charset='UTF-8'>
<title>Clinomart Verification</title>
</head>
<body style='font-family:Arial;background:#f7f7f7;margin:0;padding:0'>
<div style='max-width:600px;margin:20px auto;background:#ffffff;border-radius:8px;border:1px solid #e0e0e0'>

    <div style='text-align:center;padding:20px'>
        <img src='https://clinomart.sftslnspanel.com/clinic/logo.png' style='max-width:150px'>
    </div>

    <img src='https://clinomart.sftslnspanel.com/clinic/banner.png' style='width:100%'>

    <div style='padding:20px;text-align:center'>
        <h2 style='color:#01579E'>Profile Confirmation Required</h2>

        <p>
            A doctor profile for <strong>{$name}</strong> has been registered on
            <strong>Clinomart</strong>. Please review and confirm your registration.
        </p>

        <a href='{$verificationUrl}'
           style='display:inline-block;padding:12px 22px;margin:10px;background:#01579E;color:#fff;text-decoration:none;border-radius:4px;font-weight:bold'>
            View Profiling
        </a>

        <a href='{$contactUrl}'
           style='display:inline-block;padding:12px 22px;margin:10px;background:#85C13E;color:#fff;text-decoration:none;border-radius:4px;font-weight:bold'>
            Contact Us
        </a>
    </div>

    <div style='background:#f7f7f7;padding:15px;text-align:center;font-size:13px;color:#666'>
        © 2025 Clinomart. All rights reserved.
    </div>

</div>
</body>
</html>";

    if ($mail->send()) {
        mysqli_query(
            $conn,
            "UPDATE doctors SET status = 'forwarded' WHERE id = $id"
        );

        $response['success'] = true;
    }
} catch (Exception $e) {
    error_log('Mailer Error: ' . $mail->ErrorInfo);
}

echo json_encode($response);
