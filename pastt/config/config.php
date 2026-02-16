<?php
$localhost = "localhost";
$username = "root";
$password = "";
$dbname = "clinomart_new_live";
$conn = new mysqli($localhost, $username, $password, $dbname);
$rowcontent = $conn->query("select * from content where sl_no='1'")->fetch_assoc();
if ($conn->connect_error) {
    die("Connection Failed : " . $conn->connect_error);
} else {
}