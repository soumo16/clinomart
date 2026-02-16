<?php
require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';
include_once ("../../config/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST["name"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $address = $conn->real_escape_string($_POST["address"]);
    $aadhar = $conn->real_escape_string($_POST["aadhar"]);
    $mobile = $conn->real_escape_string($_POST["mobile"]);
    $username = $conn->real_escape_string($_POST["username"]);
    $password = $conn->real_escape_string($_POST["password"]);
    $executiveId = generateId($name);

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO executive_table (name, executiveId, address, mobile, email, aadhar, creationDate, status, username, password) 
            VALUES ('$name', '$executiveId', '$address', '$mobile', '$email', '$aadhar', CURDATE(), 'Pending', '$username', '$hashedPassword')";

    if ($conn->query($sql) === TRUE) {
        $subject = "Application Accepted";
        $message = "Dear $name,\n\nYour application has been accepted. You will receive the confirmation via email.\n\nBest regards,\nClinomart";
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

            $response = ["status" => "Success", "message" => "OK"];
            echo json_encode($response);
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

function generateId($name)
{
    $names = explode(" ", $name);
    $firstName = $names[0];
    $lastName = end($names);
    $firstLetterFirstName = substr($firstName, 0, 1);
    $firstLetterLastName = substr($lastName, 0, 1);
    $randomNumbers = mt_rand(100, 999);
    return strtoupper($firstLetterFirstName . $firstLetterLastName . $randomNumbers);
}
?>
