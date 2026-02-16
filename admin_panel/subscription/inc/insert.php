<?php
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST["name"]);
    $time = $conn->real_escape_string($_POST["time"]);
    $amount = $conn->real_escape_string($_POST["amount"]);
    $status = $conn->real_escape_string($_POST["status"]);
    $trialPeriod = $conn->real_escape_string($_POST["trialPeriod"]);

    // Check if custom is true or false
    $custom = ($_POST['custom'] === 'true') ? 1 : 0;

    // Handle multi-select clinics (if needed)
    $clinic = isset($_POST['clinic']) ? implode(',', $_POST['clinic']) : '';

    // Insert into subscription table
    $sql = "INSERT INTO subscription 
            (date, name, time, amount, custom, clinicId, trialPeriod, status) 
            VALUES 
            (CURDATE(), '$name', '$time', '$amount', '$custom', '$clinic', '$trialPeriod', '$status')";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "OK"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
    }

    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
