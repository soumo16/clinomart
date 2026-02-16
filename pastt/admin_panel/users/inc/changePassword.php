<?php
include_once("../../config/config.php");

if (isset($_POST['userId']) && isset($_POST['newPassword'])) {
    $userId = mysqli_real_escape_string($conn, $_POST['userId']);
    $newPassword = mysqli_real_escape_string($conn, $_POST['newPassword']);
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    $query = "UPDATE users SET password = '$hashedPassword' WHERE sl_no = $userId";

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
