<?php
// Include database connection
include_once ("../../config/config.php");

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the ID of the executive to delete
    $id = $_POST['id'];

    // Validate the ID
    if (empty($id)) {
        echo json_encode(['status' => 'error', 'message' => 'Executive ID is required.']);
        exit;
    }

    // Sanitize the ID
    $id = intval($id); // Ensure ID is an integer

    // SQL query to delete the executive
    $sql = "DELETE FROM executive_table WHERE id = $id";

    // Execute the query
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['status' => 'success', 'message' => 'Executive deleted successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error deleting executive: ' . $conn->error]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}

// Close the database connection
$conn->close();
?>
