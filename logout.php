<?php
session_start();
include 'config/config.php';


date_default_timezone_set('Asia/Kolkata');

/* ===============================
   UPDATE LOGOUT DETAILS
=============================== */
if (isset($_SESSION['p_id'])) {

    $patientId = $_SESSION['p_id'];
    $logoutDate = date('Y-m-d');
    $logoutTime = date('H:i:s');

    $sql = "
        UPDATE patient_login
        SET 
            logout_date = '$logoutDate',
            logout_time = '$logoutTime',
            status = 'inactive'
        WHERE patient_id = '$patientId'
        AND status = 'active'
        ORDER BY id DESC
        LIMIT 1
    ";

    mysqli_query($conn, $sql);
}

/* ===============================
   DESTROY SESSION
=============================== */
session_unset();
session_destroy();

header('Location: index.php');
exit();
