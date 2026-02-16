<?php
session_start();
include_once("../../config.php");

// Assume failure by default
$response = array('status' => 'error', 'message' => 'Unable to delete the record.');

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Perform the deletion query
    $deleteQuery = "DELETE FROM doctor WHERE id = $id";
    if ($conn->query($deleteQuery)) {
        // Deletion successful
        $response['status'] = 'success';
        $response['message'] = 'Record deleted successfully!';
    } else {
        // Deletion failed
        $response['message'] = 'Error: ' . $conn->error;
    }
} else {
    $response['message'] = 'Invalid request. Missing parameter.';
}

// Send the JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
