<?php
session_start();
include_once("../../config/config.php");

/* =========================
   ERROR REPORTING (Optional)
========================= */
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* =========================
   COLLECT INPUT
========================= */

$doctorCode = isset($_POST['doctorCode'])
    ? mysqli_real_escape_string($conn, $_POST['doctorCode'])
    : '';

if (empty($doctorCode)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid doctor reference'
    ]);
    exit;
}

unset($_POST['doctorCode']);

/* =========================
   BUILD UPDATE QUERY
========================= */

$setClause = array();

foreach ($_POST as $key => $value) {

    if ($key == '') continue;

    $safeKey   = mysqli_real_escape_string($conn, $key);
    $safeValue = mysqli_real_escape_string($conn, $value);

    $setClause[] = "`$safeKey` = '$safeValue'";
}

if (empty($setClause)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'No data to update'
    ]);
    exit;
}

$setClauseString = implode(', ', $setClause);

/* =========================
   UPDATE QUERY
========================= */

$updateSql = "
    UPDATE doctors 
    SET $setClauseString, status = 'approved'
    WHERE doctorCode = '$doctorCode'
";

$result = mysqli_query($conn, $updateSql);

/* =========================
   RESPONSE
========================= */

if ($result) {
    echo json_encode([
        'status'  => 'success',
        'message' => 'Doctor profile updated successfully'
    ]);
} else {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Update failed: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
