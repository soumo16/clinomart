<?php
include_once ("../config/config.php");


if (isset($_POST['id']) && isset($_POST['newPassword'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $newPassword = mysqli_real_escape_string($conn, $_POST['newPassword']);
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    $query = "UPDATE clinics SET password = '$newPassword' WHERE id = $id";

    // Execute the query directly
    $result = $conn->query($query);

    if ($result) {
        echo json_encode(["status" => "success", "message" => "Password changed successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error changing password: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Missing parameters"]);
}

// Close the database connection
$conn->close();
?>
