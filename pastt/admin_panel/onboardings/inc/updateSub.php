<?php
session_start();
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subId = $_POST["id"];
    $clinicId = $_POST["clinicId"];
    $name = $_POST["name"];
    $amount = $_POST["amount"];

    // Generate receipt number: CM + 5 random digits
    $receiptNumber = 'CM' . mt_rand(10000, 99999);

    // Fetch subscription time
    $query = "SELECT time FROM subscription WHERE id = $subId";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $time = $row['time'];  // Time in days (e.g., 42 or 30)

        // Calculate the start and end dates
        $startDate = date('Y-m-d'); // Today's date
        $endDate = date('Y-m-d', strtotime("+$time days")); // Expiry date based on the time from subscription

        // Insert data into subscription_purchase table with receipt number
        $insertQuery = "INSERT INTO subscription_table (date, subId, clinicId, name, amount, startDate, endDate, receiptNo) 
                        VALUES (CURDATE(), $subId, $clinicId, '$name', $amount, '$startDate', '$endDate', '$receiptNumber')";

        if (mysqli_query($conn, $insertQuery)) {
            // Update onboardings table
            $updateQuery = "UPDATE onboardings 
                            SET subId = $subId, subCount = subCount + 1, subTime = NOW() 
                            WHERE id = $clinicId";

            if (mysqli_query($conn, $updateQuery)) {
                echo json_encode(["status" => "success", "message" => "Subscription time updated successfully", "receiptNumber" => $receiptNumber]);
            } else {
                echo json_encode(["status" => "error", "message" => "Failed to update subscription time"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to insert subscription purchase data"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Subscription not found"]);
    }

    mysqli_close($conn);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
