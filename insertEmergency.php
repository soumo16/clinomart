<?php
include_once("config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Fetch the invoice number from the content table where sl_no = 1
    $query = "SELECT companyInvoiceNo FROM content WHERE sl_no = 1";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $invoiceNo = $row['companyInvoiceNo'];

        // Generate a new invoice number with a 5-digit random number
        $randomNumber = mt_rand(10000, 99999);
        $newInvoiceNo = $invoiceNo . $randomNumber;

        // Escape user inputs to prevent SQL injection
        $doctorId = $conn->real_escape_string($_POST['doctorId']);
        $name = $conn->real_escape_string($_POST['name']);
        $dateInput = $conn->real_escape_string($_POST['date']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $issue = $conn->real_escape_string($_POST['issue']);
        $slot = $conn->real_escape_string($_POST['slot']);

        // Convert the date format from '2024-09-19' to '19th Sep 2024'
        $date = DateTime::createFromFormat('Y-m-d', $dateInput);
        $formattedDate = $date->format('j M Y'); // Example: '19th Sep 2024'

        // Prepare SQL query to insert the booking
        $sql = "INSERT INTO booking 
                (date, firstName, phone, doctorId, bookingId, bookingDate, bookingTime, issue, status) 
                VALUES 
                (CURDATE(), '$name', '$phone', '$doctorId', '$newInvoiceNo', '$formattedDate', '$slot', '$issue', 'emergency')";

        if ($conn->query($sql)) {
            echo json_encode(["status" => "success", "message" => "Booking successful"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No invoice number found']);
    }

    // Close the database connection
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
