<?php
session_start();
include '../config/config.php';
date_default_timezone_set('Asia/Kolkata');

// Get POST data
$firstName    = $_POST['firstName'] ?? 'NA';
$lastName     = $_POST['lastName'] ?? 'NA';
$email        = $_POST['email'] ?? 'NA';
$mobileNumber = $_POST['mobileNumber'] ?? 'NA';
$enteredOtp   = $_POST['otp'] ?? '';

$response = ['success' => false, 'message' => ''];

// Check if OTP matches and is within 5 minutes
if (
    isset($_SESSION['reg_otp'], $_SESSION['reg_time'], $_SESSION['reg_email'])
    && $_SESSION['reg_otp'] == $enteredOtp
    && $_SESSION['reg_email'] == $email
    && (time() - $_SESSION['reg_time']) <= 300
) {

    // Function to generate unique patient ID
    function generatePatientId($conn)
    {
        $unique = false;
        $patientId = '';
        while (!$unique) {
            $patientId = 'CM' . str_pad(rand(0, 9999999), 7, '0', STR_PAD_LEFT);
            $query = "SELECT 1 FROM patients WHERE patient_id = '$patientId'";
            $result = mysqli_query($conn, $query);
            if (mysqli_num_rows($result) == 0) {
                $unique = true;
            }
        }
        return $patientId;
    }

    $patientId = generatePatientId($conn);
    $dateCreated = date('Y-m-d H:i:s');

    // Insert into database
    $query = "INSERT INTO patients (patient_id, fname, lname, email, phone, profile_updated, status, date_created) 
              VALUES ('$patientId', '$firstName', '$lastName', '$email', '$mobileNumber', '0', 'active', '$dateCreated')";

    if (mysqli_query($conn, $query)) {
        $lastInsertId = mysqli_insert_id($conn); // Get the ID of the inserted patient

        $response['success'] = true;
        $response['message'] = 'Account created successfully';
        $response['patientId'] = $patientId;

        // Set login session
        $_SESSION['login']   = true;
        $_SESSION['user_id'] = $patientId;
        $_SESSION['p_id']    = $lastInsertId;  // <-- Correctly store last inserted ID
        $_SESSION['name']    = $firstName . " " . $lastName;
        $_SESSION['phone']   = $mobileNumber;

        // Clear registration OTP session
        unset($_SESSION['reg_otp'], $_SESSION['reg_email'], $_SESSION['reg_time'], $_SESSION['reg_fname'], $_SESSION['reg_lname']);
    } else {
        $response['message'] = 'Database Error: ' . mysqli_error($conn);
    }
} else {
    $response['message'] = 'Invalid or expired OTP';
}

// Return JSON
header('Content-Type: application/json');
echo json_encode($response);

mysqli_close($conn);
