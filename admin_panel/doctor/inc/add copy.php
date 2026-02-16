<?php
session_start();
require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';
include_once("../../config/config.php");
$userId = $_SESSION["inv_executiveId"];

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST["name"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $address = $conn->real_escape_string($_POST["address"]);
    $regId = $conn->real_escape_string($_POST["regId"]);
    $mobile = $conn->real_escape_string($_POST["mobile"]);
    $speciality = $conn->real_escape_string($_POST["speciality"]);
    $username = $conn->real_escape_string($_POST["username"]);
    $password = $conn->real_escape_string($_POST["password"]);
    $qualification = $conn->real_escape_string($_POST["qualification"]);
    $blockTime = $conn->real_escape_string($_POST["blockTime"]);

    $clinic = isset($_POST['clinic']) ? implode(',', $_POST['clinic']) : '';

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $docPath = "";
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        $docFileName = uniqid('', true) . '.' . strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $targetFile = $targetDir . $docFileName;

        if ($_FILES["image"]["size"] > 500000) {
            echo json_encode(["status" => "error", "message" => "File is too large."]);
            exit();
        }

        $allowedFormats = ["jpg", "jpeg", "png", "gif"];
        if (!in_array(strtolower(pathinfo($targetFile, PATHINFO_EXTENSION)), $allowedFormats)) {
            echo json_encode(["status" => "error", "message" => "Only JPG, JPEG, PNG, GIF files are allowed."]);
            exit();
        }

        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            echo json_encode(["status" => "error", "message" => "Error uploading file."]);
            exit();
        }

        // Ensure forward slashes in file path
        $docPath = str_replace('\\', '/', $targetFile);
    }

    $sql = "INSERT INTO doctor (name, address, mobile, email, regId, qualification, speciality, image, creationDate, blockTime, username, password, clinicId, executiveId, status) 
            VALUES ('$name', '$address', '$mobile', '$email', '$regId', '$qualification', '$speciality', '$docPath', CURDATE(), '$blockTime', '$username', '$hashedPassword', '$clinic', '$userId', 'pending')";

    if ($conn->query($sql) === TRUE) {
        $insertedId = $conn->insert_id;
        $subject = "Application Accepted";
        $message = "Dear $name,\n\nYour application with ID: $regId has been accepted. \n Your id is: $username and your password is: $password  You will receive the confirmation via email.\n\nBest regards,\nClinomart";

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'cisdev192@gmail.com';                    
            $mail->Password = 'qebwlvxwcgmkfshu';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
            $mail->setFrom('cisdev192@gmail.com', 'Clinomart');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = nl2br($message);
            $mail->send();
            
            echo json_encode(["status" => "Success", "message" => "OK"]);
        } catch (Exception $e) {
            echo json_encode(["status" => "failure", "message" => "Error sending approval email: " . $mail->ErrorInfo]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
    }
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
