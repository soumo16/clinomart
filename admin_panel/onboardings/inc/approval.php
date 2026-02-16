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
    $slots = $conn->real_escape_string($_POST["slots"]);
    $sql_qry = "SELECT * FROM onboardings WHERE id = '$id'";
    $res = $conn->query($sql_qry);
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $email = $row['email'];
        $name = $row['name'];
        $address = $row['address'];
        $mobile = $row['contact'];
        $regId = $row['registrationId'];
        $username = $row['username'];
        $type = $row['boardType'];
        $subId = $row['subId'];
        $subTime = $row['subTime'];
        $subCount = $row['subCount'];
        $password = generateRandomPassword();
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $subject = "Clinic Approval Confirmation";
        $message = "Dear $name,\n\nYour application with ID: $regId has been approved.\nYour username is: $username\nYour password is: $password\n\nBest regards,\nClinomart";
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
            $count = 10;
            $update_qry = "UPDATE onboardings SET status = 'active', joiningDate = '$joiningDate', doctorCount = '10', slots = '$slots' WHERE id = '$id'";
            if ($conn->query($update_qry) === TRUE) {
                $subscription_qry = "SELECT id FROM subscription WHERE id = '6'"; // Modify the condition as needed
                $subscription_res = $conn->query($subscription_qry);
                if ($subscription_res->num_rows > 0) {
                    $subscription_row = $subscription_res->fetch_assoc();
                    $subscription_id = $subscription_row['id'];
                    $insert_user_qry = "INSERT INTO clinicusers (name, email, mobile, address, username, password, usertype, userid, useraccess, subId, subCount, subTime, status) VALUES ('$name', '$email', '$mobile', '$address', '$username', '$hashedPassword', '$type', '$id', 'yes', '$subId', '$subCount', '$subTime', 'active')";
                    if ($conn->query($insert_user_qry) === TRUE) {
                        echo json_encode(["status" => "success", "message" => "OK"]);
                    } else {
                        echo json_encode(["status" => "failure", "message" => "Error inserting into users table: " . $conn->error]);
                    }
                } else {
                    echo json_encode(["status" => "failure", "message" => "Subscription ID not found"]);
                }
            } else {
                echo json_encode(["status" => "failure", "message" => "Error updating table: " . $conn->error]);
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

function generateRandomPassword() {
    return str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
}
?>
