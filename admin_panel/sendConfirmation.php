<?php
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';
include_once("config/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $conn->real_escape_string($_POST["id"]);
    $sql_qry = "SELECT * FROM doctor WHERE regId = '$id'";
    $res = $conn->query($sql_qry);
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $email = $row['email'];
        $name = $row['name'];
        $address = $row['address'];
        $mobile = $row['mobile'];
        $username = $row['username'];
        $password = $row['password'];
        $subject = "Application Approval Confirmation";
        $message = "Dear $name,\n\n"
            . "Your account has been activated. Below are your login credentials:\n\n"
            . "Username: $username\n"
            . "Password: $password\n\n"
            . "Please change your password as soon as possible for security reasons.\n\n"
            . "Best regards,\n"
            . "Clinomart";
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

            $joiningDate = date('Y-m-d H:i:s');

            // First update query to set doctor status
            $update_qry = "UPDATE doctor SET status = 'active', joiningDate = '$joiningDate' WHERE id = '$id'";
            if ($conn->query($update_qry) === TRUE) {

                // Second update query to update doctor_schedule table
                $update_schedule_qry = "UPDATE doctor_schedule SET status = 'active' WHERE doctor_id = '$id'";
                if ($conn->query($update_schedule_qry) === TRUE) {

                    // Insert query for clinicusers table
                    $insert_user_qry = "INSERT INTO clinicusers (name, email, mobile, address, username, password, usertype, userid, useraccess, status) VALUES ('$name', '$email', '$mobile', '$address', '$username', '$password', 'doctor', '$id', 'yes', 'active')";
                    if ($conn->query($insert_user_qry) === TRUE) {
                        echo json_encode(["status" => "success", "message" => "OK"]);
                    } else {
                        echo json_encode(["status" => "failure", "message" => "Error inserting into users table: " . $conn->error]);
                    }
                } else {
                    echo json_encode(["status" => "failure", "message" => "Error updating doctor schedule table: " . $conn->error]);
                }
            } else {
                echo json_encode(["status" => "failure", "message" => "Error updating doctor table: " . $conn->error]);
            }
        } catch (Exception $e) {
            echo json_encode(["status" => "failure", "message" => "Error sending approval email: " . $e->getMessage()]);
        }
    } else {
        echo json_encode(["status" => "failure", "message" => "Company email not found"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
