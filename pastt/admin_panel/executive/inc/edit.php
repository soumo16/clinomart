<?php
include_once("../../config/config.php");
if($_SERVER['REQUEST_METHOD']=='POST')
{
$id=$_POST["id"];
$name = $conn->real_escape_string($_POST["name"]);
$address = $conn->real_escape_string($_POST["address"]);
$executiveId = $conn->real_escape_string($_POST["executiveId"]);
$email = $conn->real_escape_string($_POST["email"]);
$mobile = $conn->real_escape_string($_POST["mobile"]);
$aadhar = $conn->real_escape_string($_POST["aadhar"]);
$username = $conn->real_escape_string($_POST["username"]);


$sql = "UPDATE executive_table SET name = '".$name."', executiveId = '".$executiveId."', address = '".$address."', mobile = '".$mobile."', email = '".$email."', aadhar = '".$aadhar."', username = '".$username."'WHERE id = '".$id."'";

if($conn->query($sql))
{
    echo json_encode(["status" => "success", "message" => "Ok"]);
} 
else
{
    echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
}
$conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
