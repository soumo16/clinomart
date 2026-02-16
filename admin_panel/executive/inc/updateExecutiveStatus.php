<?php
header("Content-Type: application/json");
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id     = mysqli_real_escape_string($conn, $_POST['id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']); // Active / Inactive

    // 1) update executive_table (status in CAPITAL)
    $exec_sql = "UPDATE executive_table SET status = '$status' WHERE id = '$id'";
    $conn->query($exec_sql);

    // 2) update users table (status to lowercase)  
    // users.userid matches executive_table.id  
    $lower = strtolower($status); // active / inactive
    $user_sql = "UPDATE users SET status = '$lower' WHERE userid = '$id'";
    $conn->query($user_sql);

    echo json_encode(['success'=>true]);
    exit;
}

echo json_encode(['success'=>false]);
?>
