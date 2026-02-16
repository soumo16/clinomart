<?php
session_start();
include_once("../config/config.php");
$field = $_POST['field'];
$value = $_POST['value'];
// Escape user input to prevent SQL injection
$field = mysqli_real_escape_string($conn, $field);
$value = mysqli_real_escape_string($conn, $value);
$sql = "SELECT * FROM clinics WHERE `$field` = '$value'";
$result = $conn->query($sql);
echo $result->num_rows;
?>
