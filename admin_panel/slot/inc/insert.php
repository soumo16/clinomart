<?php
include_once ("../../config/config.php");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST["name"]);
    $quantity = $conn->real_escape_string($_POST["quantity"]);
    $duration = $conn->real_escape_string($_POST["duration"]);
    $price = $conn->real_escape_string($_POST["price"]);
    $status = $conn->real_escape_string($_POST["status"]);


    $sql = "INSERT INTO slot
    (date, name, quantity, duration, price, status) 
    VALUES 
    (CURDATE(), '$name','$quantity', '$duration', '$price', '$status')";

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