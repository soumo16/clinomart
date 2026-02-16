<?php
require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';
require '../../PHPMailer/src/Exception.php';
include_once("../../config/config.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $conn->real_escape_string($_POST["id"]);
    $sql_qry = "SELECT name, email, regId FROM doctor WHERE id = '$id'";
    $res = $conn->query($sql_qry);
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $name = $row['name'];
        $email = $row['email'];
        $regId = $row['regId'];
        $subject = "Application Approval Confirmation";
        $message = "Dear $name,

   \n\nPlease visit $base_url/account_confirm.php?id=$regId to activate your account.
        \n\nBest regards,\nClinomart";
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
            echo json_encode(["status" => "failure", "message" => "Error sending approval email: " . $e->getMessage()]);
        }
    } else {
        echo json_encode(["status" => "failure", "message" => "Company email not found"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
