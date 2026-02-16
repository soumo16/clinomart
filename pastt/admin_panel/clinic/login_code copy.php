<?php
session_start();
include_once ("../config/config.php");

date_default_timezone_set('Asia/Kolkata');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $password = "";
    $username_err = $password_err = "";

    if (empty(trim($_POST["username"]))) {
        $username_err = "error";
        echo json_encode(array("fail1" => 'error1'));
        exit();
    } else {
        $username = trim($_POST["username"]);
    }

    if (empty(trim($_POST["password"]))) {
        $password_err = "error";
        echo json_encode(array("fail2" => 'error2'));
        exit();
    } else {
        $password = trim($_POST["password"]);
    }

    if (empty($username_err) && empty($password_err)) {
        $sql = "SELECT sl_no, name, password, usertype, useraccess FROM clinicusers WHERE username = '$username' AND status = 'active'";

        $result = mysqli_query($conn, $sql);

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $hashed_password = $row['password'];
            $usertype = $row['usertype'];
            $id = $row['sl_no'];
            $useraccess = $row['useraccess'];
            if (password_verify($password, $hashed_password)) {
                $user_ip = getUserIP();

                $_SESSION["cinic_login"] = true;
                $_SESSION["clinic_userid"] = $id;
                $_SESSION["clinic_username"] = $username;
                $_SESSION["clinic_useraccess"] = $username;
                $_SESSION["clinic_usertype"] = $row['usertype'];
                $_SESSION["base_url"] = $base_url;
                $date_time = date("Y-m-d H:i:s");
                $insertLogSql = "INSERT INTO loginout(userid, logintime, ipaddress) VALUES ('$id', '$date_time', '$user_ip')";

                if (mysqli_query($conn, $insertLogSql)) {
                    $response = array("login" => 'success', "usertype" => $usertype);

                    if ($usertype === 'clinic') {
                        $execQuery = "SELECT userId FROM clinicusers WHERE usertype = 'clinic' AND sl_no = '$id' ";
                        $execResult = mysqli_query($conn, $execQuery);
                        if ($execResult->num_rows > 0) {
                            $execRow = $execResult->fetch_assoc();
                            $response["clinicId"] = $execRow['userId'];
                            $_SESSION["clinicId"] = $execRow['userId'];
                        }
                    } else if ($usertype === 'doctor') {
                        $execQuery = "SELECT userId FROM clinicusers WHERE usertype = 'doctor' AND sl_no = '$id' ";
                        $execResult = mysqli_query($conn, $execQuery);
                        if ($execResult->num_rows > 0) {
                            $execRow = $execResult->fetch_assoc();
                            $response["doctorId"] = $execRow['userId'];
                            $_SESSION["clinic_doctorId"] = $execRow['userId'];
                        }
                    }

                    echo json_encode($response);
                } else {
                    echo json_encode(array("fail3" => 'error3', "message" => "Error inserting login record: " . mysqli_error($conn)));
                }
            } else {
                echo json_encode(array("fail3" => 'error3'));
            }
        } else {
            echo json_encode(array("fail4" => 'error4'));
        }
    }
    mysqli_close($conn);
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