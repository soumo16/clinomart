<?php
include_once("../../config/config.php");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $conn->real_escape_string($_POST["id"]); // Assuming 'id' is passed in the POST request
    $name = $conn->real_escape_string($_POST["name"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $count = $conn->real_escape_string($_POST["count"]);
    $address = $conn->real_escape_string($_POST["address"]);
    $mobile = $conn->real_escape_string($_POST["mobile"]);
    $regId = $conn->real_escape_string($_POST["regId"]);
    
    $sql = "UPDATE onboardings 
            SET name = '$name', registrationId = '$regId', 
                contact = '$mobile', email = '$email', address = '$address', doctorCount = '$count'
            WHERE id = '$id'";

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
