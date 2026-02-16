<?php
session_start();
include_once("../../config/config.php");

header('Content-Type: application/json');

$id     = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if (!$id || !in_array($status, ['approved', 'rejected'], true)) {
    echo json_encode(['status' => false, 'msg' => 'Invalid request']);
    exit;
}

/* ================= FETCH PASSWORD REQUEST ================= */
$q = $conn->query("
    SELECT *
    FROM password_requests
    WHERE id = $id
      AND status = 'pending'
");

if (!$q || $q->num_rows === 0) {
    echo json_encode(['status' => false, 'msg' => 'Request already processed or not found']);
    exit;
}

$request = $q->fetch_assoc();

$userId   = (int)$request['userId'];
$userType = $request['userType'];
$newPass  = $request['newPassword'];

/* ================= APPLY PASSWORD IF APPROVED ================= */
if ($status === 'approved') {

    if ($userType === 'clinic') {
        $updateUserSql = "
            UPDATE clinics
            SET password = '{$conn->real_escape_string($newPass)}'
            WHERE id = $userId
        ";
    } else {
        $updateUserSql = "
            UPDATE doctors
            SET password = '{$conn->real_escape_string($newPass)}'
            WHERE id = $userId
        ";
    }

    if (!$conn->query($updateUserSql)) {
        echo json_encode(['status' => false, 'msg' => 'Failed to update user password']);
        exit;
    }
}

/* ================= UPDATE REQUEST STATUS ================= */
date_default_timezone_set('Asia/Kolkata');
$updatedAt = date('Y-m-d H:i:s');

$updateReqSql = "
    UPDATE password_requests
    SET status = '$status',
        updatedAt = '$updatedAt'
    WHERE id = $id
";

if ($conn->query($updateReqSql)) {
    echo json_encode([
        'status' => true,
        'msg'    => $status === 'approved'
            ? 'Password request approved and applied'
            : 'Password request rejected'
    ]);
} else {
    echo json_encode(['status' => false, 'msg' => 'Failed to update request status']);
}
