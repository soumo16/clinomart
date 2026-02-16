<?php
session_start();
include './config/config.php';

// PhonePe credentials
$merchantId = 'PGTESTPAYUAT86';
$saltKey = '96434309-7796-489d-8924-ab56988a6076';
$saltIndex = 1;

// Get Transaction ID
$transactionId = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['transactionId'])) {
    $transactionId = $_POST['transactionId'];
} elseif (isset($_SESSION['transaction_id'])) {
    $transactionId = $_SESSION['transaction_id'];
}

if (empty($transactionId)) {
    die('Transaction ID not found.');
}

// Fetch status from PhonePe
$url = "https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/status/$merchantId/$transactionId";
$string = "/pg/v1/status/$merchantId/$transactionId" . $saltKey;
$xVerify = hash('sha256', $string) . '###' . $saltIndex;

$headers = [
    "Content-Type: application/json",
    "X-VERIFY: $xVerify",
    "X-MERCHANT-ID: $merchantId",
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$responseData = json_decode($response, true);
// print_r($responseData);
// Check the data
$status = isset($responseData['data']['state']) ? strtoupper($responseData['data']['state']) : 'UNKNOWN';
$message = isset($responseData['message']) ? $responseData['message'] : 'No message';
$amount = isset($responseData['data']['amount']) ? $responseData['data']['amount'] / 100 : 0;
$merchantTransactionId = isset($responseData['data']['merchantTransactionId']) ? $responseData['data']['merchantTransactionId'] : '';
$responseJson = mysqli_real_escape_string($conn, json_encode($responseData));

// Fetch payment_table data first
$fetchSql = "SELECT patient_id, booking_no, payment_status FROM payment_table WHERE transaction_id = ?";
$fetchStmt = $conn->prepare($fetchSql);
$fetchStmt->bind_param("s", $merchantTransactionId);
$fetchStmt->execute();
$fetchResult = $fetchStmt->get_result();
$row = $fetchResult->fetch_assoc();

if ($row) {
    $user_id = $row['patient_id'];
    $booking_no = $row['booking_no'];
    $paymentStatusDB = $row['payment_status'];

    // Check if already marked success
    $alreadyConfirmed = false;

    if ($paymentStatusDB == 'Success') {
        // Check booking_table too
        $checkBooking = "SELECT status FROM booking_table WHERE booking_no = ?";
        $bookingStmt = $conn->prepare($checkBooking);
        $bookingStmt->bind_param("s", $booking_no);
        $bookingStmt->execute();
        $bookingResult = $bookingStmt->get_result();
        $bookingRow = $bookingResult->fetch_assoc();

        if ($bookingRow && $bookingRow['status'] == 'Success') {
            $alreadyConfirmed = true;
        }
    }

    if ($alreadyConfirmed) {
        // Show already confirmed page
?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <title>Booking Already Confirmed</title>
            <meta http-equiv="refresh" content="3;url=./booking_confirmation.php">
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
            <style>
                body {
                    background: linear-gradient(to right, #6a11cb, #2575fc);
                    font-family: 'Poppins', sans-serif;
                    margin: 0;
                    padding: 0;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    height: 100vh;
                }

                .status-card {
                    background: #fff;
                    padding: 40px 30px;
                    border-radius: 16px;
                    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
                    text-align: center;
                    width: 400px;
                }

                h1 {
                    margin-bottom: 20px;
                    font-size: 26px;
                }

                p {
                    font-size: 18px;
                    color: #555;
                }
            </style>
        </head>

        <body>
            <div class="status-card">
                <h1>Booking Already Confirmed ✅</h1>
                <p>Redirecting to Confirmation Page in 3..2..1...</p>
            </div>
        </body>

        </html>
<?php
        exit();
    }

    // If not already confirmed, update payment_table
    if (!empty($merchantTransactionId)) {
        $sql = "UPDATE payment_table 
                SET payment_status = ?, response_data = ?
                WHERE transaction_id = ?";
        $stmt = $conn->prepare($sql);
        $paymentStatus = ($status == 'COMPLETED') ? 'success' : 'failed';
        $stmt->bind_param("sss", $paymentStatus, $responseJson, $merchantTransactionId);
        $stmt->execute();
    }

    // Fetch Patient Info and Set session
    $patientQuery = "SELECT * FROM patients WHERE id = ?";
    $patientStmt = $conn->prepare($patientQuery);
    $patientStmt->bind_param("i", $user_id);
    $patientStmt->execute();
    $patientResult = $patientStmt->get_result();
    $patient = $patientResult->fetch_assoc();

    if ($patient) {
        $_SESSION['login'] = true;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['p_id'] = $patient['id'];
        $_SESSION['name'] = $patient['fname'] . " " . $patient['lname'];
        $_SESSION['phone'] = $patient['phone'];
    }

    // Update booking_table status
    if ($status == 'COMPLETED') {
        $updateBooking = "UPDATE booking_table SET status = 'success' WHERE booking_no = ?";
        $updateStmt = $conn->prepare($updateBooking);
        $updateStmt->bind_param("s", $booking_no);
        $updateStmt->execute();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Payment Status - Clinomart</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .status-card {
            background: #fff;
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 400px;
        }

        .status-icon {
            font-size: 70px;
            margin-bottom: 20px;
        }

        .status-success {
            color: #28a745;
        }

        .status-failure {
            color: #dc3545;
        }

        .status-pending {
            color: #ffc107;
        }

        h1 {
            margin-bottom: 10px;
            font-size: 26px;
        }

        p {
            font-size: 16px;
            color: #555;
            margin: 6px 0;
        }

        .btn-home {
            margin-top: 25px;
            padding: 12px 24px;
            background: #007bff;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-home:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

    <div class="status-card">
        <?php if ($status === 'COMPLETED'): ?>
            <div class="status-icon status-success">✅</div>
            <h1>Payment Successful!</h1>
        <?php elseif ($status === 'FAILED' || $status === 'FAILURE'): ?>
            <div class="status-icon status-failure">❌</div>
            <h1>Payment Failed!</h1>
        <?php else: ?>
            <div class="status-icon status-pending">⏳</div>
            <h1>Payment Pending</h1>
        <?php endif; ?>

        <p><strong>Transaction ID:</strong><br> <?php echo htmlspecialchars($merchantTransactionId); ?></p>
        <p><strong>Amount Paid:</strong><br> ₹<?php echo number_format($amount, 2); ?></p>
        <p><strong>Status:</strong><br> <?php echo htmlspecialchars($status); ?></p>
        <p><strong>Message:</strong><br> <?php echo htmlspecialchars($message); ?></p>

        <a href="./booking_confirmation.php?idndwl=<?php echo urlencode($booking_no); ?>" class="btn-home">Go the Booking Confirmation page</a>

    </div>

</body>

</html>