<?php
include_once("../../config/config.php");
// Check if ID and status are provided in the POST request
if (isset($_POST['id']) && isset($_POST['status'])) {
    $id = $_POST['id'];
    $status = strtolower($_POST['status']); // Convert status to lowercase

    // Validate status value (it should only be "active" or "inactive")
    if ($status !== 'active' && $status !== 'inactive') {
        echo json_encode(['success' => false, 'message' => 'Invalid status value']);
        exit();
    }

    // Update query to set the doctor's status
    $query = "UPDATE clinics SET clinic_status = '$status' WHERE id = '$id'";

    // Execute the query
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true]); // Return success if the query was executed
    } else {
        // If query fails, return error message
        echo json_encode(['success' => false, 'message' => 'Failed to update doctor status']);
    }
} else {
    // If ID or status is not provided, return an error
    echo json_encode(['success' => false, 'message' => 'ID or status not provided']);
}

?>
