<?php
session_start();
include '../config/config.php';

$fName = $_POST['fName'];
$lName = $_POST['lName'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$city = $_POST['city'];
$state = $_POST['state'];
$zipcode = $_POST['zipcode'];
$paymentMethod = $_POST['paymentMethod'];

$p_id = intval($_SESSION['p_id']);
$doctor_id = intval($_SESSION['booking_doctor']);
$clinic_id = intval($_SESSION['booking_clinic']);
$booking_no = $_SESSION['booking_no'];

$transaction_id = 'CM' . rand(1000000000, 9999999999);

// Get the clinic mapping fees
$query = "SELECT fees FROM clinic_mapping WHERE clinic_id = $clinic_id AND doctor_id = $doctor_id LIMIT 1";
$result = mysqli_query($conn, $query);
$clinicData = mysqli_fetch_assoc($result);

// Set amounts
$amount = 50.00; // Fixed
$total_amount = $clinicData['fees']; // Clinic fee

date_default_timezone_set('Asia/Kolkata');
$date_created = date('Y-m-d');
$time_created = date('H:i:s');

// Start payment handling
if ($paymentMethod == 'wallet') {
    // Check wallet balance
    $walletQuery = "SELECT wallet FROM patients WHERE id = '$p_id'";
    $walletResult = $conn->query($walletQuery);

    if ($walletResult->num_rows > 0) {
        $patient = $walletResult->fetch_assoc();
        $wallet_balance = $patient['wallet'];

        if ($wallet_balance >= $amount) {
            // Enough balance, deduct amount
            $new_balance = $wallet_balance - $amount;
            $updateWallet = "UPDATE patients SET wallet = $new_balance WHERE id = '$p_id'";
            mysqli_query($conn, $updateWallet);

            // Insert payment with success status
            $insertQuery = "INSERT INTO payment_table (booking_no, transaction_id, patient_id, name, phone, amount, total_amount, payment_status, payment_method, response_data, date_created, time_created) 
                            VALUES ('$booking_no', '$transaction_id', $p_id, '$fName $lName', '$phone', $amount, $total_amount, 'success', 'wallet', 'Wallet payment successful', '$date_created', '$time_created')";
            mysqli_query($conn, $insertQuery);

            // Update booking_table status to success
            $updateBooking = "UPDATE booking_table SET status = 'success' WHERE booking_no = '$booking_no'";
            mysqli_query($conn, $updateBooking);
$urlbooking = urlencode($booking_no);
            echo json_encode([
                'status' => 'success',
                'message' => 'Payment successful through wallet.',
                'redirect' => 'booking_confirmation.php?idndwl='.$urlbooking
            ]);
        } else {
            // Insufficient wallet balance
            echo json_encode([
                'status' => 'error',
                'message' => 'Insufficient wallet balance. Please choose another payment method.'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Patient record not found.'
        ]);
    }
} else if ($paymentMethod == 'pg-gateway') {
    // Insert payment with pending status
    $_SESSION['transaction_id'] = $transaction_id;
    $insertQuery = "INSERT INTO payment_table (booking_no, transaction_id, patient_id, name, phone, amount, total_amount, payment_status, payment_method, response_data, date_created, time_created) 
                    VALUES ('$booking_no', '$transaction_id', $p_id, '$fName $lName', '$phone', $amount, $total_amount, 'pending', 'pg-gateway', 'Waiting for gateway response', '$date_created', '$time_created')";

    if (mysqli_query($conn, $insertQuery)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Redirecting you to payment gateway.',
            'redirect' => 'phonepe_gateway.php'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error initiating payment gateway transaction.'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid payment method selected.'
    ]);
}
