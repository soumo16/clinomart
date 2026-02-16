<?php
header("Content-Type: application/json");
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $field = $_POST['field'] ?? '';
    $value = $_POST['value'] ?? '';

    // Allowed fields
    $allowedFields = ['username', 'mobile', 'aadhar', 'email'];
    if (!in_array($field, $allowedFields)) {
        echo json_encode(['exists' => false]);
        exit;
    }

    // Escape inputs
    $field = mysqli_real_escape_string($conn, $field);
    $value = mysqli_real_escape_string($conn, $value);

    // If checking USERNAME -> check in both tables
    if ($field === 'username') {
        $sql = "
            SELECT username FROM executive_table WHERE username = '$value'
            UNION
            SELECT username FROM users WHERE username = '$value'
        ";
    } else {
        // Other fields => only check executive_table
        $sql = "SELECT $field FROM executive_table WHERE $field = '$value'";
    }

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        echo json_encode(['exists' => true]);
    } else {
        echo json_encode(['exists' => false]);
    }

    $conn->close();
} else {
    echo json_encode(['exists' => false]);
}
?>
