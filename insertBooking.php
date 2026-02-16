<?php
include_once("config/config.php");
$jsonData = file_get_contents('php://input');
$data = json_decode($jsonData, true);
$total = 0;

if (isset($data['booking'])) {
    // Fetch the invoice number from the content table where id = 1
    $query = "SELECT companyInvoiceNo FROM content WHERE sl_no = 1";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $invoiceNo = $row['companyInvoiceNo'];

        foreach ($data['booking'] as $item) {
            $doctorId = $conn->real_escape_string($item['doctorId']);
            $fName = $conn->real_escape_string($item['fName']);
            $lName = $conn->real_escape_string($item['lName']);
            $email = $conn->real_escape_string($item['email']);
            $phone = $conn->real_escape_string($item['phone']);
            $bookingDate = $conn->real_escape_string($item['bookingDate']);
            $bookingTime = $conn->real_escape_string($item['bookingTime']);
            $fees = $conn->real_escape_string($item['fees']);
            $bookingFee = $conn->real_escape_string($item['bookingFee']);
            $paymentMethod = $conn->real_escape_string($item['paymentMethod']);

            $total = $fees + $bookingFee;

            // Generate five random numbers and concatenate with invoice number
            $randomNumber = mt_rand(10000, 99999); // Generates a 5-digit random number
            $newInvoiceNo = $invoiceNo . $randomNumber;

            // Insert the booking details into the booking table
            $insertQuery = "INSERT INTO booking (date, firstName, lastName, email, phone, doctorId, bookingId, bookingDate, bookingTime,  bookingFee, consultFee, total, paymentMethod)
                            VALUES (CURDATE(), '$fName', '$lName', '$email', '$phone', '$doctorId', '$newInvoiceNo', '$bookingDate', '$bookingTime', '$bookingFee', '$fees', '$total', '$paymentMethod')";
        }
        if ($conn->query($insertQuery) === TRUE) {
            $response[] = ['status' => 'OK', 'message' => 'Booking Done!', 'bookingId' => $newInvoiceNo];
        } else {
            $response[] = ['status' => 'error', 'message' => 'Insertion failed: ' . $conn->error];
        }
    } else {
        $response = ['status' => 'error', 'message' => 'No invoice number found'];
    }

    echo json_encode($response);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Insertion failed: No booking data provided']);
}

$conn->close();
