<?php
include_once ("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $conn->real_escape_string($_POST["id"]); // Assuming you're sending the id in your POST request
    $name = $conn->real_escape_string($_POST["name"]);
    $quantity = $conn->real_escape_string($_POST["quantity"]);
    $duration = $conn->real_escape_string($_POST["duration"]);
    $price = $conn->real_escape_string($_POST["price"]);

    $sql = "UPDATE slot 
            SET 
                name = '$name', 
                quantity = '$quantity', 
                duration = '$duration', 
                price = '$price'
            WHERE id = '$id'";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Record updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
    }

    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
