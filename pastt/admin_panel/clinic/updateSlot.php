<?php
include_once ("../config/config.php");
session_start();
$usertype = $_SESSION["clinic_usertype"];
$userId = null;
if (isset($_SESSION["clinic_usertype"])) {
    switch ($_SESSION["clinic_usertype"]) {
        case 'executive':
            $userId = $_SESSION["clinic_executiveId"] ?? null;
            break;
        case 'clinic':
            $userId = $_SESSION["clinicId"] ?? null;
            break;
    }
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subId = $_POST["id"];

    // Escape the inputs to prevent SQL injection
    $subId = mysqli_real_escape_string($conn, $subId);

    // Fetch the time from the subscription table matching the subId
    $query = "SELECT quantity FROM slot WHERE id = $subId";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $quantity = $row['quantity'];

        // Update the subTime in clinicusers table for the given userId
        $updateQuery = "UPDATE clinicusers SET slot = $quantity WHERE sl_no = $userId";
        if (mysqli_query($conn, $updateQuery)) {
            echo json_encode(["status" => "success", "message" => "Slot updated successfully"]);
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