<?php
// Include your database configuration here
include_once("../../config/config.php");

// Default response
$response = ['status' => 'error'];

// Check if the invoiceNumber is set in $_POST
if (isset($_POST['aadharNumber'])) {
    // Get and sanitize the invoiceNumber from the POST data
    $aadharNumber = mysqli_real_escape_string($conn, $_POST['aadharNumber']);

    // Query to check if the invoice number already exists
    $query = "SELECT COUNT(*) AS count FROM executive_table WHERE aadhar = '$aadharNumber'";
    $result = $conn->query($query);

    if ($result) {
        // Fetch the result as an associative array
        $row = $result->fetch_assoc();

        // Check if the count is greater than 0 (invoice number exists)
        if ($row['count'] > 0) {
            $response['exists'] = true;
        } else {
            $response['exists'] = false;
        }

        $response['status'] = 'success';
    } else {
        // Log the error instead of exposing it
        error_log("Error in query execution: " . $conn->error);
        $response['message'] = 'Internal server error';
    }
} else {
    $response['message'] = 'No aadhar number received';
}

// Return the JSON response
echo json_encode($response);

// Close the database connection
$conn->close();
?>
