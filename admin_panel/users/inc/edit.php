<?php
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $userId = $_POST["userId"];
    $name = $conn->real_escape_string($_POST["name"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $mobile = $conn->real_escape_string($_POST["mobile"]);
    $address = $conn->real_escape_string($_POST["address"]);
    
    $useraccess = $conn->real_escape_string($_POST["useraccess"]);
    

    $sql = "UPDATE users SET 
            name=?, email=?, mobile=?, address=?, 
            useraccess=? WHERE sl_no=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssss",
        $name,
        $email,
        $mobile,
        $address,
        $useraccess,
        $userId
    );

    if ($stmt->execute()) {
        echo json_encode(array("userId" => $userId, "status" => "success", "message" => "Record updated successfully"));
    } else {
        echo json_encode(array("status" => "error", "message" => "Error: " . $stmt->error));
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(array("status" => "error", "message" => "Invalid request method"));
}
?>
