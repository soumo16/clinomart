<?php
session_start();
include_once("../config/config.php");

date_default_timezone_set('Asia/Kolkata');

/* =========================
   GET SESSION DATA
========================= */
$user_id   = $_SESSION['clinic_userid']   ?? null;
$user_type = $_SESSION['clinic_usertype'] ?? null;

/* =========================
   UPDATE LOGOUT
========================= */
if ($user_id && $user_type) {

    $user_id   = (int)$user_id;
    $user_type = mysqli_real_escape_string($conn, $user_type);

    mysqli_query(
        $conn,
        "
        UPDATE loginout 
        SET 
            logouttime = NOW(),
            status = 'loggedOut'
        WHERE sl_no = (
            SELECT sl_no FROM (
                SELECT sl_no FROM loginout
                WHERE userid = $user_id
                  AND userType = '$user_type'
                  AND status = 'loggedIn'
                ORDER BY logintime DESC
                LIMIT 1
            ) AS t
        )
        "
    );
}

/* =========================
   DESTROY SESSION
========================= */
session_unset();
session_destroy();

/* =========================
   REDIRECT
========================= */
header("Location: index.php");
exit;
