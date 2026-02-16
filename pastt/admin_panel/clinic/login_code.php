<?php
session_start();
include_once ("../config/config.php");

date_default_timezone_set('Asia/Kolkata');
if (isset($_POST['username']) && isset($_POST['password']) && isset($_POST['loginAs'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $loginAs = $_POST['loginAs'];

    if ($loginAs === 'doctor') {
        // Check if the user is a doctor
        $sql = "SELECT * FROM doctors WHERE doctorCode = '$username' OR username = '$username' OR email = '$username'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $doctor = mysqli_fetch_assoc($result);

            // Check if the password matches
            if ($doctor['password'] === $password) {
                // Check if the doctor's status is active
                if ($doctor['doctorStatus'] === 'active') {
                    // Increment login times
                    $loginTimes = $doctor['loginTimes'] ? $doctor['loginTimes'] + 1 : 1;
                    $updateLoginTimes = "UPDATE doctors SET loginTimes = '$loginTimes' WHERE id = '$username' OR email = '$username'";
                    mysqli_query($conn, $updateLoginTimes);

                    // Set session variables
                    $_SESSION['username'] = "Dr. " . $doctor['firstName'] . " " . $doctor['lastName'];
                    $_SESSION['usertype'] = 'doctor';
                    $_SESSION['doctorId'] = $doctor['id'];

                    $_SESSION["cinic_login"] = true;
                    $_SESSION["clinic_userid"] = $doctor['id'];
                    $_SESSION["clinic_username"] = $username;
                    $_SESSION["clinic_useraccess"] = $username;
                    $_SESSION["clinic_usertype"] = 'doctor';
                    $_SESSION["base_url"] = $base_url;

                    // Send response
                    echo json_encode(['login' => 'success', 'usertype' => 'doctor']);
                } else {
                    echo json_encode(['login' => 'failed', 'fail5' => 'error5']);
                }
            } else {
                echo json_encode(['login' => 'failed', 'fail3' => 'error3']); // Password mismatch
            }
        } else {
            echo json_encode(['login' => 'failed', 'fail4' => 'error4']); // User not found
        }
    } else if ($loginAs === 'clinic') {
        // Check if the user is a clinic
        $sql = "SELECT * FROM clinics WHERE clinicCode = '$username' OR username = '$username' OR email = '$username'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $clinic = mysqli_fetch_assoc($result);

            // Check if the password matches
            if ($clinic['password'] === $password) {
                // Increment login times
                if ($clinic['clinic_status'] === 'active') {
                $loginTimes = $clinic['login_times'] ? $clinic['login_times'] + 1 : 1;
                $updateLoginTimes = "UPDATE clinics SET login_times = '$loginTimes' WHERE  clinicCode = '$username' OR username = '$username' OR email = '$username'";
                mysqli_query($conn, $updateLoginTimes);

                // Set session variables
               
                $_SESSION['username'] =  $clinic['clinic_name'] ;
                $_SESSION['usertype'] = 'clinic';
                $_SESSION['doctorId'] = $clinic['id'];

                $_SESSION["cinic_login"] = true;
                $_SESSION["clinic_userid"] = $clinic['id'];
                $_SESSION["clinic_username"] = $username;
                $_SESSION["clinic_useraccess"] = $username;
                $_SESSION["clinic_usertype"] = 'clinic';
                $_SESSION["base_url"] = $base_url;
                // Send response
                echo json_encode(['login' => 'success', 'usertype' => 'clinic']);
            } else {
                echo json_encode(['login' => 'failed', 'fail5' => 'error5']);
            }
            }
       
            else {
                echo json_encode(['login' => 'failed', 'fail3' => 'error3']); // Password mismatch
            }
        } else {
            echo json_encode(['login' => 'failed', 'fail4' => 'error4']); // User not found
        }
    } else {
        echo json_encode(['login' => 'failed', 'fail4' => 'error4']); // Invalid login type
    }
} else {
    echo json_encode(['login' => 'failed', 'fail4' => 'error4']); // Missing parameters
}


function getUserIP()
{
    $client = @$_SERVER['HTTP_CLIENT_IP'];
    $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
    $remote = $_SERVER['REMOTE_ADDR'];

    if (filter_var($client, FILTER_VALIDATE_IP)) {
        $ip = $client;
    } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
        $ip = $forward;
    } else {
        $ip = $remote;
    }
    return $ip;
}
?>