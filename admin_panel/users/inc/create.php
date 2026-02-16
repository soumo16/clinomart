<?php
include_once("../../config/config.php");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST["name"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $mobile = $conn->real_escape_string($_POST["mobile"]);
    $address = $conn->real_escape_string($_POST["address"]);
    $username = $conn->real_escape_string($_POST["username"]);
    $plainPassword = $conn->real_escape_string($_POST["password"]);
    $usertype = $conn->real_escape_string($_POST["usertype"]);
    $useraccess = $conn->real_escape_string($_POST["useraccess"]);
    if (empty($name) || empty($plainPassword) || empty($username) || empty($email) || empty($mobile) || empty($address)) {
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        exit();
    }
    $checkUsernameSql = "SELECT sl_no FROM users WHERE name = '$username'";
    $resultCheckUsername = $conn->query($checkUsernameSql);
    if ($resultCheckUsername->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Username already exists"]);
        $conn->close();
        exit();
    }
    $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
    $insertUserSql = "INSERT INTO users (name, email, mobile, address, username, password, usertype, useraccess, status) 
                      VALUES ('$name', '$email', '$mobile', '$address', '$username', '$hashedPassword', '$usertype', '$useraccess', 'active')";
    if ($conn->query($insertUserSql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Record added successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error inserting record: " . $conn->error]);
    }
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
