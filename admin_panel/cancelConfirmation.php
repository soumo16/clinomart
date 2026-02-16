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
    $update_qry = "UPDATE doctor SET status = 'cancelled' WHERE id = '$id'";
    $res = $conn->query($update_qry);

    if ($res) { // Check if the query was successful
        // Query to fetch the doctor's email
        $email_qry = "SELECT email FROM doctor WHERE id = '$id'";
        $email_res = $conn->query($email_qry);

        if ($email_res->num_rows > 0) {
            $row = $email_res->fetch_assoc();
            $email = $row['email'];
            
            $subject = "Application Cancelled";
            $message = "Your application has been cancelled.\n";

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
                echo json_encode(["status" => "success", "message" => "OK"]);
            } catch (Exception $e) {
                echo json_encode(["status" => "failure", "message" => "Error sending cancel email: " . $e->getMessage()]);
            }
        } else {
            echo json_encode(["status" => "failure", "message" => "Doctor email not found"]);
        }
    } else {
        echo json_encode(["status" => "failure", "message" => "Error updating status"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
