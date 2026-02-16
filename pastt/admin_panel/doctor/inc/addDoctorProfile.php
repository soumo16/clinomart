<?php
session_start();
include_once("../../config/config.php");
// error_reporting(E_ALL);
// ini_set('display_errors', '1');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get data from POST request
    $formData = $_POST;

    // Handle the image upload
    if (isset($_FILES['doctorImg']) && $_FILES['doctorImg']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'images/';
        $doctorId = uniqid(); // Or you can generate the doctor ID after inserting into DB
        $targetDir = $uploadDir . $doctorId . '/';

        // Create the folder if it doesn't exist
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        // Get the uploaded file details
        $fileName = $_FILES['doctorImg']['name'];
        $fileTmpPath = $_FILES['doctorImg']['tmp_name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Check if the file extension is allowed
        if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'])) {
            $newFileName = $targetDir . time() . '.' . $fileExtension;
            if (move_uploaded_file($fileTmpPath, $newFileName)) {
                $formData['doctorImg'] = $newFileName; // Store the image path
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to upload image.']);
                exit;
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid image format.']);
            exit;
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No image uploaded or error during upload.']);
        exit;
    }

    // Handle complex fields (arrays) like education and experience
    if (isset($formData['education']) && is_array($formData['education'])) {
        $formData['education'] = json_encode($formData['education']); // Convert array to JSON string
    }

    if (isset($formData['experience']) && is_array($formData['experience'])) {
        $formData['experience'] = json_encode($formData['experience']); // Convert array to JSON string
    }

    // Add any default values for the fields that should be null or have defaults
    $formData['status'] = 'pending';  // default status
    $formData['date_created'] = date('Y-m-d'); // current timestamp
    $formData['clinicId'] = null; // assuming it's NULL by default
    $formData['executiveId'] = $_SESSION["inv_executiveId"]; // assuming it's NULL by default
    $formData['blockTime'] = null; // assuming it's NULL by default
 

    // Insert data into the doctors table
    $columns = implode(", ", array_keys($formData));
    $values = "'" . implode("', '", array_map(function($value) {
        return is_array($value) ? json_encode($value) : addslashes($value);
    }, array_values($formData))) . "'";

    // Create the SQL query string
    $query = "INSERT INTO doctors ($columns) VALUES ($values)";

    // Execute the query
    if ($conn->query($query) === TRUE) {
        echo json_encode(['status' => 'success', 'message' => 'Doctor profile added successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $conn->error]);
    }

    // Close the connection
    $conn->close();
}

?>