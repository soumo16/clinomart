<?php
session_start();
include_once ("config/config.php");
date_default_timezone_set('Asia/Kolkata');



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST["username"] ?? '');
    $password = trim($_POST["password"] ?? '');

    if (empty($username)) {
        echo json_encode(["fail" => "username_empty"]);
        exit();
    }
    if (empty($password)) {
        echo json_encode(["fail" => "password_empty"]);
        exit();
    }

    $sql = "SELECT sl_no, name, password, usertype, status, useraccess FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['password'];
        $usertype = $row['usertype'];
        $status = $row['status'];
        $id = $row['sl_no'];

        if ($status !== 'active') {
            echo json_encode(["deactivated" => true]);
            exit();
        }

        if (password_verify($password, $hashed_password)) {
            $_SESSION["inv_login"] = true;
            $_SESSION["inv_userid"] = $id;
            $_SESSION["inv_username"] = $username;
            $_SESSION["inv_usertype"] = $usertype;
            $_SESSION["base_url"] = $base_url;

            $user_ip = getUserIP();
            $date_time = date("Y-m-d H:i:s");
            $insertLogSql = "INSERT INTO loginout(userid, logintime, ipaddress) VALUES ('$id', '$date_time', '$user_ip')";
            mysqli_query($conn, $insertLogSql);

            $response = ["login" => "success", "usertype" => $usertype];
            if ($usertype === 'executive') {
                $_SESSION["inv_executiveId"] = $row['sl_no'];
            }

            echo json_encode($response);
        } else {
            echo json_encode(["fail" => "invalid_credentials"]);
        }
    } else {
        echo json_encode(["fail" => "invalid_credentials"]);
    }
    mysqli_close($conn);
}

function getUserIP() {
    $client = @$_SERVER['HTTP_CLIENT_IP'];
    $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
    $remote = $_SERVER['REMOTE_ADDR'];

    if (filter_var($client, FILTER_VALIDATE_IP)) {
        return $client;
    } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
        return $forward;
    } else {
        return $remote;
    }
}
?>
