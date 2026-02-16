<?php
session_start();
include_once ("../config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subId = $_POST["id"];
    $clinicId = $_SESSION["clinic_userid"];

    // Escape the inputs to prevent SQL injection
    $subId = mysqli_real_escape_string($conn, $subId);

    // Fetch the time from the subscription table matching the subId
    $query = "SELECT time FROM subscription WHERE id = $subId";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $time = $row['time'];

        // Update the subTime in clinicusers table for the given userId
        $updateQuery = "UPDATE onboardings SET subId = $subId, subCount = subCount + 1, subTime = NOW() WHERE id = '$clinicId'";
        if (mysqli_query($conn, $updateQuery)) {
            echo json_encode(["status" => "success", "message" => "Subscription time updated successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to update subscription time"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Subscription not found"]);
    }

    mysqli_close($conn);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}







?>