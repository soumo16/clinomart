<?php
session_start();
include '../config/config.php';

$response = ['success' => false, 'message' => ''];

$otp = $_POST['otp'] ?? '';

if (!empty($otp) && isset($_SESSION['otp'])) {

    // Check OTP match + expiration (5 minutes)
    if ($_SESSION['otp'] == $otp && (time() - $_SESSION['otp_time']) <= 300) {

        $_SESSION['login'] = true;
        $_SESSION['user_email'] = $_SESSION['otp_email'];

        $email = $_SESSION['otp_email'];
        $query = "SELECT id, patient_id, fname, lname, phone, profile_updated 
                  FROM patients 
                  WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            // Session data
            $_SESSION['user_id'] = $row['patient_id'];
            $_SESSION['p_id'] = $row['id'];
            $_SESSION['name'] = $row['fname'] . " " . $row['lname'];
            $_SESSION['phone'] = $row['phone'];

            /* ===============================
               INSERT LOGIN HISTORY
            =============================== */
            date_default_timezone_set('Asia/Kolkata');

            $patientId = $row['id'];
            $loginDate = date('Y-m-d');
            $loginTime = date('H:i:s');
            $status = 'active';

            $loginInsert = "
                INSERT INTO patient_login (patient_id, login_date, login_time, status)
                VALUES ('$patientId', '$loginDate', '$loginTime', '$status')
            ";
            mysqli_query($conn, $loginInsert);
            /* =============================== */

            // Redirect logic
            $tempUrl = $_SESSION['temp_url'] ?? '';
            $hasTempUrl = !empty($tempUrl) && stripos($tempUrl, 'login.php') === false && stripos($tempUrl, 'register.php') === false;

            if ($row['profile_updated'] == 1) {
                if ($hasTempUrl) {
                    $redirectUrl = './' . ltrim($tempUrl, '/');
                    unset($_SESSION['temp_url']);
                } else {
                    $redirectUrl = './index.php';
                }
            } else {
                $redirectUrl = './profile-settings.php';
            }

            $response['success'] = true;
            $response['redirect'] = $redirectUrl;
        } else {
            $response['message'] = 'User not found';
        }

        // Clear OTP
        unset($_SESSION['otp'], $_SESSION['otp_email'], $_SESSION['otp_time']);
    } else {
        $response['message'] = 'Incorrect or expired OTP';
    }
} else {
    $response['message'] = 'OTP not found';
}

echo json_encode($response);
mysqli_close($conn);
