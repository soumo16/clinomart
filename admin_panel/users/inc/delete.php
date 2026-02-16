<?php
session_start();
include_once("../../config/config.php");

// Assume failure by default
$response = array('status' => 'error', 'message' => 'Unable to delete the record.');

if (isset($_POST['userId'])) {
    $userId = $_POST['userId'];

    // Perform the deletion query
    $deleteQuery = "DELETE FROM users WHERE sl_no = $userId";
    if ($conn->query($deleteQuery)) {
        // Deletion successful
        $response['status'] = 'success';
        $response['message'] = 'Record deleted successfully!';
    } else {
        // Deletion failed
        $response['message'] = 'Error: ' . $conn->error;
    }
} else {
    $response['message'] = 'Invalid request. Missing userId parameter.';
}

// Send the JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
