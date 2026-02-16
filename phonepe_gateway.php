<?php
session_start();
include './config/config.php';
// If no transaction_id, redirect back
if (!isset($_SESSION['transaction_id'])) {
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

$transactionId = $_SESSION['transaction_id'];

// Fetch payment details
$stmt = $conn->prepare("SELECT booking_no, transaction_id, patient_id, name, phone, amount FROM payment_table WHERE transaction_id = ?");
$stmt->bind_param("s", $transactionId);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die('Invalid Transaction ID');
}
$payment = $result->fetch_assoc();

// PhonePe details
$merchantId = 'PGTESTPAYUAT86';
$saltKey = '96434309-7796-489d-8924-ab56988a6076';
$saltIndex = 1;

// Build PhonePe payment payload
$payload = [
    'merchantId' => $merchantId,
    'merchantTransactionId' => $payment['transaction_id'],
    'merchantUserId' => 'USER' . time(),
    'amount' => $payment['amount'] * 100, // PhonePe needs paise
    'redirectUrl' => 'http://localhost/clinomart_updated/clinic/pg-status.php',
    'redirectMode' => 'POST',
    'callbackUrl' => 'http://localhost/clinomart_updated/clinic/pg-status.php',
    'mobileNumber' => $payment['phone'],
    'paymentInstrument' => [
        'type' => 'PAY_PAGE',
    ],
];

// Encode payload
$encodedPayload = base64_encode(json_encode($payload));

// Generate X-VERIFY Header
$string = $encodedPayload . '/pg/v1/pay' . $saltKey;
$sha256 = hash('sha256', $string);
$xVerify = $sha256 . '###' . $saltIndex;

// Set HTTP headers
$headers = [
    "Content-Type: application/json",
    "X-VERIFY: $xVerify",
];

// PhonePe sandbox API URL
$apiUrl = 'https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/pay';

// Prepare final data
$data = json_encode([
    "request" => $encodedPayload
]);

// Make POST request to PhonePe
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

// Handle response
$responseData = json_decode($response, true);
if (isset($responseData['data']['instrumentResponse']['redirectInfo']['url'])) {
    $redirectUrl = $responseData['data']['instrumentResponse']['redirectInfo']['url'];

    // Before redirect, inject JavaScript for back/reload warning
    echo "<script>
        window.onbeforeunload = function() {
            return 'Payment is in process. If you leave, payment may get canceled.';
        };
        window.location.href = '$redirectUrl';
    </script>";
    exit;
} else {
    echo "Something went wrong. Unable to redirect.";
    echo "<pre>";
    print_r($responseData);
    echo "</pre>";
}
