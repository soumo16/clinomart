<?php
include_once("../../config/config.php");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['name']) || empty($_POST['status'])) {
        echo json_encode([
            "status" => "error",
            "message" => "Name and Status are required"
        ]);
        exit;
    }

    $name   = mysqli_real_escape_string($conn, $_POST["name"]);
    $status = mysqli_real_escape_string($conn, $_POST["status"]);

    $sql = "
        INSERT INTO speciality 
        (created_date, name, status) 
        VALUES 
        (CURDATE(), '$name', '$status')
    ";

    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            "status" => "success",
            "message" => "Speciality added successfully"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => mysqli_error($conn)
        ]);
    }

    mysqli_close($conn);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request"
    ]);
}
