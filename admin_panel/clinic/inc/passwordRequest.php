<?php
session_start();
include_once("../../config/config.php");

header('Content-Type: application/json');

$id       = (int)($_POST['id'] ?? 0);
$usertype = $_POST['usertype'] ?? '';
$newPass  = trim($_POST['newPassword'] ?? '');

if (!$id || !$usertype || !$newPass) {
    echo json_encode(['status' => false, 'msg' => 'Invalid request']);
    exit;
}

/* ================= FETCH OLD PASSWORD ================= */
if ($usertype === 'clinic') {
    $sql = "SELECT password FROM clinics WHERE id = $id";
} else {
    $sql = "SELECT password FROM doctors WHERE id = $id";
}

$res = $conn->query($sql);

if (!$res || $res->num_rows === 0) {
    echo json_encode(['status' => false, 'msg' => 'User not found']);
    exit;
}

$row = $res->fetch_assoc();
$oldPassword = $row['password'];

date_default_timezone_set('Asia/Kolkata');
$createdAt = date('Y-m-d H:i:s');

/* ================= PREVENT DUPLICATE REQUEST ================= */
$checkSql = "
    SELECT id 
    FROM password_requests 
    WHERE userId = $id 
      AND userType = '{$conn->real_escape_string($usertype)}'
      AND status = 'pending'
";

$checkRes = $conn->query($checkSql);

if ($checkRes && $checkRes->num_rows > 0) {
    echo json_encode(['status' => false, 'msg' => 'Password change already requested']);
    exit;
}

/* ================= SAVE REQUEST ================= */
$insertSql = "
    INSERT INTO password_requests 
        (userId, userType, oldPassword, newPassword, status, createdAt)
    VALUES (
        $id,
        '{$conn->real_escape_string($usertype)}',
        '{$conn->real_escape_string($oldPassword)}',
        '{$conn->real_escape_string($newPass)}',
        'pending',
        '$createdAt'
    )
";

if ($conn->query($insertSql)) {
    echo json_encode(['status' => true, 'msg' => 'Password change request submitted']);
} else {
    echo json_encode(['status' => false, 'msg' => 'Failed to submit request']);
}
