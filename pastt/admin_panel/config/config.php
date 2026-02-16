<?php
$localhost = "localhost";
$username = "root";
$password = "";
$dbname = "clinomart_new_live";
$conn = new mysqli($localhost, $username, $password, $dbname);
if($conn->connect_error) {
die("Connection Failed : " . $conn->connect_error);
} 
else
{
}
$base_url = 'http://localhost/clinomart_new_live/admin_panel/';
?>