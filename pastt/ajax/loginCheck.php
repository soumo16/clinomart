<?php
session_start();
include '../config/config.php';

$response = ['success' => false, 'message' => ''];

// Get the OTP from POST
$otp = $_POST['otp'] ?? '';

// Verify OTP
if (!empty($otp) && isset($_SESSION['otp'])) {
    if ($_SESSION['otp'] == $otp && (time() - $_SESSION['otp_time']) <= 300) {
        $_SESSION['login'] = true;
        $_SESSION['user_email'] = $_SESSION['otp_email'];

        // Fetch user info by email
        $email = $_SESSION['otp_email'];
        $query = "SELECT id, patient_id, fname, lname, phone FROM patients WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            $_SESSION['user_id'] = $row['patient_id'];
            $_SESSION['p_id'] = $row['id'];
            $_SESSION['name'] = $row['fname'] . " " . $row['lname'];
            $_SESSION['phone'] = $row['phone'];

            $redirectUrl = isset($_SESSION['temp_url']) ? $_SESSION['temp_url'] : './dashboard.php';
            unset($_SESSION['temp_url']);

            $response['success'] = true;
            $response['redirect'] = $redirectUrl;
        } else {
            $response['success'] = false;
            $response['message'] = 'User not found';
        }

        // Clear OTP session
        unset($_SESSION['otp'], $_SESSION['otp_email'], $_SESSION['otp_time']);
    } else {
        $response['message'] = 'Incorrect or expired OTP';
    }
} else {
    $response['message'] = 'OTP not found';
}

// Return single JSON response
echo json_encode($response);
mysqli_close($conn);
