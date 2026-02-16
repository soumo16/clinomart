<?php 
include_once ("../../config/config.php");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get POST data
    $id = $_POST['id'];
    $name = $_POST['name'];
    $date = $_POST['date'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $status = $_POST['status'];

    // Input validation and sanitization
    if (empty($id) || empty($name) || empty($date) || empty($address) || empty($email) || empty($mobile) || empty($status)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    // Sanitize inputs
    $id = intval($id); // Ensure ID is an integer
    $name = $conn->real_escape_string($name);
    $date = $conn->real_escape_string($date);
    $address = $conn->real_escape_string($address);
    $email = $conn->real_escape_string($email);
    $mobile = $conn->real_escape_string($mobile);
    $status = $conn->real_escape_string($status);

    // SQL query to update the executive
    $sql = "UPDATE executive_table 
            SET name = '$name', creationDate = '$date', address = '$address', 
                email = '$email', mobile = '$mobile', status = '$status' 
            WHERE id = $id";

    // Execute the query
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['status' => 'success', 'message' => 'Executive updated successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error updating executive: ' . $conn->error]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}

?>