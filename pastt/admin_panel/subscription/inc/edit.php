<?php
include_once("../../config/config.php");
if($_SERVER['REQUEST_METHOD']=='POST')
{
$id=$_POST["id"];
$name = $conn->real_escape_string($_POST["name"]);
$time = $conn->real_escape_string($_POST["time"]);
$amount = $conn->real_escape_string($_POST["amount"]);
$trialPeriod = $conn->real_escape_string($_POST["trialPeriod"]);
$status = $conn->real_escape_string($_POST["status"]);
$custom = ($_POST['custom'] === 'true') ? 1 : 0;
$clinic = isset($_POST['clinic']) ? implode(',', $_POST['clinic']) : '';

$sql = "UPDATE subscription SET name = '".$name."', time = '".$time."', amount = '".$amount."', custom = '".$custom."', clinicId = '".$clinic."', trialPeriod = '".$trialPeriod."', status = '".$status."'WHERE id = '".$id."'";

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
