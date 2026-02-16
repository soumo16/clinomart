<?php
session_start();
include_once("../../config/config.php");
// Collect POST data
$doctorCode = $_POST['doctorCode'];
unset($_POST['doctorCode']); // Remove the key that is not part of the columns

// Build the SET clause dynamically
$setClause = [];
foreach ($_POST as $key => $value) {
    $setClause[] = "$key = '" . $conn->real_escape_string($value) . "'";
}
$setClauseString = implode(', ', $setClause);

// Update query
$sql = "UPDATE doctors SET $setClauseString WHERE doctorCode = '$doctorCode'";

// exit();
if ($conn->query($sql) === TRUE) {
    echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error updating profile: ' . $conn->error]);
}

$conn->close();
?>
