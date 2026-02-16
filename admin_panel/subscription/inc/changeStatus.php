<?php
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $conn->real_escape_string($_POST["id"]);
    $status = $conn->real_escape_string($_POST["status"]);
    
    $sql = "UPDATE subscription SET status = '$status' WHERE id = '$id'";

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
