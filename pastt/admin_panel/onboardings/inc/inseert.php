<?php
session_start();
require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';
include_once("../../config/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

$userId = $_SESSION["inv_executiveId"];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nameC = $conn->real_escape_string($_POST["name"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $boardingType = $conn->real_escape_string($_POST["boardingType"]);
    $address = $conn->real_escape_string($_POST["address"]);
    $mobile = $conn->real_escape_string($_POST["mobile"]);
    $regId = $conn->real_escape_string($_POST["regId"]);
    $username = $conn->real_escape_string($_POST["username"]);
    $liveConsult = $conn->real_escape_string($_POST["liveConsult"]);
    $category = $conn->real_escape_string($_POST["category"]);
    $altNo = $conn->real_escape_string($_POST["alternateNo"]);
    $location = $conn->real_escape_string($_POST["location"]);

    $documents = [];
    $images = [];

    // Process uploaded documents
    if (isset($_FILES["docFiles"])) {
        $docTypes = $_POST["doctype"];
        $docNumbers = $_POST["docNo"];
        $otherDocs = $_POST["other_doc"];
        
        $allowedFormats = ["jpg", "jpeg", "png", "gif", "pdf"];
        $targetDir = "uploads/";

        foreach ($_FILES["docFiles"]["name"] as $key => $name) {
            $fileTmpName = $_FILES["docFiles"]["tmp_name"][$key];
            $fileSize = $_FILES["docFiles"]["size"][$key];
            $fileError = $_FILES["docFiles"]["error"][$key];
            $fileType = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            // Check for upload errors
            if ($fileError !== UPLOAD_ERR_OK) {
                echo json_encode(["status" => "error", "message" => "Error uploading document: $name"]);
                exit();
            }

            // Validate file type
            if (!in_array($fileType, $allowedFormats)) {
                echo json_encode(["status" => "error", "message" => "Invalid document file type: $name"]);
                exit();
            }

            // Validate file size (500KB limit)
            if ($fileSize > 500000) {
                echo json_encode(["status" => "error", "message" => "Document file size exceeds limit: $name"]);
                exit();
            }

            // Generate a unique filename and move the uploaded file
            $newFilename = uniqid('', true) . '.' . $fileType;
            $newFilePath = $targetDir . $newFilename;
            if (!move_uploaded_file($fileTmpName, $newFilePath)) {
                echo json_encode(["status" => "error", "message" => "Error uploading file: $name"]);
                exit();
            }

            // Normalize file path
            $newFilePath = str_replace('\\', '/', $newFilePath);

            // Add document details to the documents array
            $documents[] = [
                "doctype" => $docTypes[$key],
                "docNo" => $docNumbers[$key],
                "path" => $newFilePath,
                "other_doc" => $otherDocs[$key] ?? ''
            ];
        }
    }

    // Process image files (if any)
    if (isset($_FILES["images"])) {
        $imageFiles = $_FILES["images"];
        $imagePaths = [];

        foreach ($imageFiles["name"] as $key => $name) {
            $fileTmpName = $imageFiles["tmp_name"][$key];
            $fileSize = $imageFiles["size"][$key];
            $fileError = $imageFiles["error"][$key];
            $fileType = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            // Check for upload errors
            if ($fileError !== UPLOAD_ERR_OK) {
                echo json_encode(["status" => "error", "message" => "Error uploading image: $name"]);
                exit();
            }

            // Validate file type
            if (!in_array($fileType, $allowedFormats)) {
                echo json_encode(["status" => "error", "message" => "Invalid image file type: $name"]);
                exit();
            }

            // Validate file size (500KB limit)
            if ($fileSize > 500000) {
                echo json_encode(["status" => "error", "message" => "Image file size exceeds limit: $name"]);
                exit();
            }

            // Generate a unique filename and move the uploaded image
            $newFilename = uniqid('img_', true) . '.' . $fileType;
            $newFilePath = $targetDir . $newFilename;
            if (!move_uploaded_file($fileTmpName, $newFilePath)) {
                echo json_encode(["status" => "error", "message" => "Error uploading image: $name"]);
                exit();
            }

            // Normalize file path
            $newFilePath = str_replace('\\', '/', $newFilePath);
            $imagePaths[] = $newFilePath;
        }

        // Add image paths to documents
        $documents[] = [
            "doctype" => "images",
            "images" => $imagePaths
        ];

        // Save image paths to $images array
        $images = $imagePaths;
    }

    // Convert documents array to JSON
    $documentsJson = $conn->real_escape_string(json_encode($documents));

    // SQL query construction
    $sql = "INSERT INTO onboardings 
            (date, boardType, name, registrationId, liveConsult, location, category, contact, altNo, email, address, documents, creationDate, executive, username, status, images) 
            VALUES 
            (CURDATE(), '$boardingType', '$nameC', '$regId', '$liveConsult', '$location', '$category', '$mobile', '$altNo', '$email', '$address', '$documentsJson', CURDATE(), '$userId', '$username', 'Pending', '" . implode(',', $images) . "')";

    if ($conn->query($sql)) {
        $subject = "Onboarding";
        $message = "Dear $nameC,\n\nThank you for choosing Clinomart. Welcome to the Clinomart family.\n\nBest regards,\nClinomart";
        $mail = new PHPMailer(true);
        $insertedId = $conn->insert_id;

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'cisdev192@gmail.com'; // Consider storing in a config file
            $mail->Password = 'qebwlvxwcgmkfshu'; // Consider storing in a config file
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
            $mail->setFrom('cisdev192@gmail.com', 'Clinomart');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = nl2br($message);
            $mail->send();

            echo json_encode(["status" => "success", "message" => "OK", "insertedId" => $insertedId]);
        } catch (Exception $e) {
            echo json_encode(["status" => "failure", "message" => "Error sending email: " . $mail->ErrorInfo]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
    }
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
