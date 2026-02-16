<?php
include_once("../../config/config.php");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST["id"];
    $name = $conn->real_escape_string($_POST["name"]);
    $status = $conn->real_escape_string($_POST["status"]);

    $sql = "UPDATE speciality SET name = '" . $name . "', status = '" . $status . "'WHERE id = '" . $id . "'";

    if ($conn->query($sql)) {
        echo json_encode(["status" => "success", "message" => "Ok"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
    }
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
