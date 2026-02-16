<?php
session_start();
include_once("../config/config.php");

date_default_timezone_set('Asia/Kolkata');

/* =========================
   COMMON FUNCTIONS
========================= */

function getUserIP()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP']) && filter_var($_SERVER['HTTP_CLIENT_IP'], FILTER_VALIDATE_IP)) {
        return $_SERVER['HTTP_CLIENT_IP'];
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR']) && filter_var($_SERVER['HTTP_X_FORWARDED_FOR'], FILTER_VALIDATE_IP)) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    return $_SERVER['REMOTE_ADDR'];
}

function logLogin($conn, $userId, $userType)
{
    $ip       = mysqli_real_escape_string($conn, getUserIP());
    $userId  = (int)$userId;
    $userType = mysqli_real_escape_string($conn, $userType);

    $sql = "
    INSERT INTO loginout 
        (userid, userType, status, ipaddress, logintime)
    VALUES 
        ($userId, '$userType', 'loggedIn', '$ip', NOW())
";

    mysqli_query($conn, $sql);
}

/* =========================
   LOGIN PROCESS
========================= */

if (
    isset($_POST['username']) &&
    isset($_POST['password']) &&
    isset($_POST['loginAs'])
) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $loginAs  = $_POST['loginAs'];

    /* =========================
       DOCTOR LOGIN
    ========================= */
    if ($loginAs === 'doctor') {

        $sql = "SELECT * FROM doctors 
                WHERE doctorCode = '$username' 
                   OR username = '$username' 
                   OR email = '$username'";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {

            $doctor = mysqli_fetch_assoc($result);

            if ($doctor['password'] === $password) {

                if ($doctor['doctorStatus'] === 'active') {

                    /* Increment login count */
                    $loginTimes = ($doctor['loginTimes'] ?? 0) + 1;
                    mysqli_query(
                        $conn,
                        "UPDATE doctors SET loginTimes = '$loginTimes' WHERE id = '{$doctor['id']}'"
                    );

                    /* Sessions */
                    $_SESSION['username'] = "Dr. {$doctor['firstName']} {$doctor['lastName']}";
                    $_SESSION['usertype'] = 'doctor';
                    $_SESSION['doctorId'] = $doctor['id'];

                    $_SESSION["cinic_login"] = true;
                    $_SESSION["clinic_userid"] = $doctor['id'];
                    $_SESSION["clinic_username"] = $username;
                    $_SESSION["clinic_useraccess"] = $username;
                    $_SESSION["clinic_usertype"] = 'doctor';
                    $_SESSION["base_url"] = $base_url;

                    /* Log login */
                    logLogin($conn, $doctor['id'], 'doctor');

                    echo json_encode(['login' => 'success', 'usertype' => 'doctor']);
                    exit;
                } else {
                    echo json_encode(['login' => 'failed', 'fail5' => 'error5']); // inactive
                    exit;
                }
            } else {
                echo json_encode(['login' => 'failed', 'fail3' => 'error3']); // wrong password
                exit;
            }
        } else {
            echo json_encode(['login' => 'failed', 'fail4' => 'error4']); // user not found
            exit;
        }
    }

    /* =========================
       CLINIC LOGIN
    ========================= */ elseif ($loginAs === 'clinic') {

        $sql = "SELECT * FROM clinics 
                WHERE clinicCode = '$username' 
                   OR username = '$username' 
                   OR email = '$username'";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {

            $clinic = mysqli_fetch_assoc($result);

            if ($clinic['password'] === $password) {

                if ($clinic['clinic_status'] === 'active') {

                    /* Increment login count */
                    $loginTimes = ($clinic['login_times'] ?? 0) + 1;
                    mysqli_query(
                        $conn,
                        "UPDATE clinics SET login_times = '$loginTimes' WHERE id = '{$clinic['id']}'"
                    );

                    /* Sessions */
                    $_SESSION['username'] = $clinic['clinic_name'];
                    $_SESSION['usertype'] = 'clinic';
                    $_SESSION['doctorId'] = $clinic['id'];

                    $_SESSION["cinic_login"] = true;
                    $_SESSION["clinic_userid"] = $clinic['id'];
                    $_SESSION["clinic_username"] = $username;
                    $_SESSION["clinic_useraccess"] = $username;
                    $_SESSION["clinic_usertype"] = 'clinic';
                    $_SESSION["base_url"] = $base_url;

                    /* Log login */
                    logLogin($conn, $clinic['id'], 'clinic');

                    echo json_encode(['login' => 'success', 'usertype' => 'clinic']);
                    exit;
                } else {
                    echo json_encode(['login' => 'failed', 'fail5' => 'error5']); // inactive
                    exit;
                }
            } else {
                echo json_encode(['login' => 'failed', 'fail3' => 'error3']); // wrong password
                exit;
            }
        } else {
            echo json_encode(['login' => 'failed', 'fail4' => 'error4']); // user not found
            exit;
        }
    }

    /* =========================
       INVALID LOGIN TYPE
    ========================= */ else {
        echo json_encode(['login' => 'failed', 'fail4' => 'error4']);
        exit;
    }
} else {
    echo json_encode(['login' => 'failed', 'fail4' => 'error4']); // missing params
    exit;
}
