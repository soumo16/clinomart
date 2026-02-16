<?php
header('Content-Type: application/json');

require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';
include_once("../../config/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

/* ===============================
   BASIC REQUEST VALIDATION
=============================== */

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    empty($_POST['action']) ||
    $_POST['action'] !== 'approve'
) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

if (
    empty($_POST['id']) ||
    empty($_POST['name']) ||
    empty($_POST['email']) ||
    empty($_POST['username']) ||
    empty($_POST['clinicCode'])
) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

/* ===============================
   SANITIZE INPUTS
=============================== */
$clinicId   = (int) $_POST['id'];
$name       = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
$username   = htmlspecialchars($_POST['username'], ENT_QUOTES, 'UTF-8');
$clinicCode = htmlspecialchars($_POST['clinicCode'], ENT_QUOTES, 'UTF-8');
$email      = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

if (!$email) {
    echo json_encode(['success' => false, 'message' => 'Invalid email']);
    exit;
}

/* ===============================
   DATE & PASSWORD
=============================== */
date_default_timezone_set('Asia/Kolkata');

$joiningDateDisplay = date('d/m/Y');
$joiningDateDb      = date('Y-m-d');
$plainPassword      = bin2hex(random_bytes(8)); // 16-char password

/* ===============================
   FETCH clinicImg FROM DB
=============================== */
$stmt = $conn->prepare("SELECT clinicImg FROM clinics WHERE id = ?");
$stmt->bind_param("i", $clinicId);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();

if (!$row || empty($row['clinicImg'])) {
    echo json_encode(['success' => false, 'message' => 'Clinic image path not found']);
    exit;
}

/* ===============================
   QR PATH SETUP
=============================== */
$clinicImgPath = str_replace('\\', '/', $row['clinicImg']);
$relativeDir   = dirname($clinicImgPath) . '/';
$qrFsDir       = "../../onboardings/inc/" . $relativeDir;

if (!is_dir($qrFsDir)) {
    mkdir($qrFsDir, 0755, true);
}

/* ===============================
   GENERATE QR CODE (NO LIBRARY)
=============================== */
$encodedId = urlencode(base64_encode($clinicId));
$qrUrl     = $base_url . "/clinic_verification.php?clinic=" . $encodedId;

$qrFile   = "clinic_qr_" . $clinicId . ".png";
$qrFsPath = $qrFsDir . $qrFile;
$qrDbPath = $relativeDir . $qrFile;

$qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='
    . urlencode($qrUrl);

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

/* ===============================
   SAVE QR PATH TO DB
=============================== */
$qrStmt = $conn->prepare("UPDATE clinics SET qr_code = ? WHERE id = ?");
$qrStmt->bind_param("si", $qrDbPath, $clinicId);
$qrStmt->execute();

/* ===============================
   SEND APPROVAL EMAIL
=============================== */
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'cisdev192@gmail.com';
    $mail->Password   = 'qebwlvxwcgmkfshu'; // move to env in live
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('cisdev192@gmail.com', 'Clinomart');
    $mail->addAddress($email, $name);
    $mail->addReplyTo('support@clinomart.com', 'Clinomart Support');

    $mail->isHTML(true);
    $mail->Subject = 'Clinomart Clinic Profile Approval';

    $mail->Body = "
    <html>
    <body style='font-family:Arial;background:#f7f7f7;padding:20px'>
        <div style='max-width:600px;margin:auto;background:#ffffff;border-radius:8px;overflow:hidden'>
            <div style='text-align:center;padding:20px'>
                <img src='https://clinomart.sftslnspanel.com/clinic/logo.png' width='150'>
            </div>

            <img src='https://clinomart.sftslnspanel.com/clinic/banner.png' style='width:100%'>

            <div style='padding:20px;text-align:center'>
                <h2 style='color:#4CAF50'>Profile Approval Successful</h2>

                <p>Dear <strong>{$name}</strong>,</p>

                <p>Your clinic profile has been successfully approved.</p>

                <p><strong>Clinic ID:</strong> {$clinicCode}</p>
                <p><strong>Username:</strong> {$username}</p>
                <p><strong>Password:</strong> {$plainPassword}</p>
                <p><strong>Joining Date:</strong> {$joiningDateDisplay}</p>

                <a href='{$base_url}/clinic'
                   style='display:inline-block;margin-top:15px;padding:12px 24px;
                          background:#4CAF50;color:#ffffff;text-decoration:none;
                          border-radius:4px'>
                   Login to Clinomart
                </a>
            </div>

            <div style='background:#f7f7f7;padding:15px;text-align:center;font-size:13px'>
                © 2025 Clinomart. All rights reserved.
            </div>
        </div>
    </body>
    </html>";

    $mail->send();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Mail error: ' . $e->getMessage()]);
    exit;
}

/* ===============================
   ACTIVATE CLINIC
=============================== */
$update = $conn->prepare("
    UPDATE clinics 
    SET 
        status = 'approved',
        clinic_status = 'active',
        password = ?,
        joining_date = ?
    WHERE id = ?
");
$update->bind_param("ssi", $plainPassword, $joiningDateDb, $clinicId);
$update->execute();

/* ===============================
   FINAL RESPONSE
=============================== */
echo json_encode(['success' => true]);
