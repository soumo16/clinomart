<?php
include_once("../../config.php");
if($_SERVER['REQUEST_METHOD']=='POST')
{
$id=$_POST["id"];
$name = $conn->real_escape_string($_POST["name"]);
$address = $conn->real_escape_string($_POST["address"]);
$email = $conn->real_escape_string($_POST["email"]);
$mobile = $conn->real_escape_string($_POST["mobile"]);
$regId = $conn->real_escape_string($_POST["regId"]);
$username = $conn->real_escape_string($_POST["username"]);


$sql = "UPDATE doctor SET name = '".$name."', address = '".$address."', mobile = '".$mobile."', email = '".$email."', regId = '".$regId."', username = '".$username."'WHERE id = '".$id."'";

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
