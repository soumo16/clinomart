<?php
session_start();
include_once("../config/config.php");
$conn = new mysqli($localhost, $username, $password, $dbname);

if (isset($_SESSION['username'])) {
    if ($_SESSION['usertype'] == 'doctor') {
        header("Location: dashboard-doctor.php");
        exit;
    } else {
        header("Location: dashboard-clinic.php");
        exit;
    }
}

$rowcontent = $conn->query("SELECT * FROM content WHERE sl_no='1'")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinomart - Login</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <!-- Fontawesome -->
    <link rel="stylesheet" href="../assets/css/font-awesome.min.css">
    <!-- Toastr -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>toastr/toastr.css">

    <!-- Custom CSS -->
    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-container {
            display: flex;
            height: 100vh;
        }

        .login-left {
            flex: 1;
            background: url('https://img.freepik.com/free-photo/professional-dentist-tools-dental-office_1204-397.jpg?uid=R109184685&ga=GA1.1.2046630838.1734788459&semt=ais_hybrid&w=740&q=80') no-repeat center center;
            background-size: cover;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-left::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .login-left .overlay-content {
            position: relative;
            color: #fff;
            text-align: center;
            z-index: 1;
        }

        .login-left .overlay-content h1 {
            font-size: 36px;
            font-weight: bold;
        }

        .login-left .overlay-content p {
            font-size: 18px;
            margin-top: 10px;
        }

        .login-right {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f9f9f9;
            position: relative;
        }

        .login-box {
            width: 90%;
            max-width: 400px;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .login-box img {
            width: 200px;
            margin-bottom: 20px;
        }

        .login-box h2 {
            margin-bottom: 20px;
            font-weight: bold;
        }

        .login-box input,
        .login-box select {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
            transition: all 0.3s;
        }

        .login-box input:focus,
        .login-box select:focus {
            border-color: #f0ad4e;
            box-shadow: 0 0 5px rgba(240, 173, 78, 0.5);
            outline: none;
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #f0ad4e;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .login-box button:hover {
            background: #ec971f;
        }

        .password-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .password-wrapper input {
            padding-right: 35px;
        }

        .password-wrapper .toggle-password {
            position: absolute;
            right: 10px;
            top: 38%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 16px;
            color: #666;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .login-left,
            .login-right {
                flex: unset;
                width: 100%;
                height: 50vh;
            }

            .login-left .overlay-content h1 {
                font-size: 28px;
            }
        }

        /* Overlay for disabled login */
        .disabled-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.7);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            flex-direction: column;
            text-align: center;
        }

        .disabled-overlay h1 {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .disabled-overlay p {
            font-size: 18px;
        }

        .disabled-overlay button {
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 16px;
            background-color: #f0ad4e;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            color: #fff;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <!-- Left Side with Image -->
        <div class="login-left">
            <div class="overlay-content">
                <h1><?php echo $rowcontent['companyName']; ?></h1>
                <p>Clinic/Doctor Login</p>
            </div>
        </div>

        <!-- Right Side with Login Form -->
        <div class="login-right">
            <div class="login-box">
                <img src="../../logo.png" alt="Clinomart Logo">

                <form>
                    <input type="text" id="username" placeholder="ID / Username / Email">
                    <div class="password-wrapper">
                        <input type="password" id="password" placeholder="Password">
                        <span class="toggle-password" id="togglePassword">👁️</span>
                    </div>
                    <select id="login-as">
                        <option value="" disabled selected>Login As</option>
                        <option value="doctor">Doctor</option>
                        <option value="clinic">Clinic</option>
                    </select>
                    <button type="button" id="login">Login</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Full page overlay for disabled login -->
    <!-- <div class="disabled-overlay" id="disabledOverlay">
    <h1>Login Disabled</h1>
    <p>Clinic login is temporarily deactivated.</p>

</div> -->

    <!-- JS Libraries -->
    <script src="../assets/js/jquery-3.2.1.min.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="<?php echo $base_url; ?>toastr/toastr.min.js"></script>

    <!-- JS Login Logic -->
    <script>
        document.getElementById("togglePassword").addEventListener("click", function() {
            const pwd = document.getElementById("password");
            if (pwd.type === "password") {
                pwd.type = "text";
                this.textContent = "👁️"; // change icon
            } else {
                pwd.type = "password";
                this.textContent = "👁️";
            }
        });

        $(document).ready(function() {
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-bottom-right",
            };

            $('#login').click(function() {
                var username = $('#username').val().trim();
                var password = $('#password').val().trim();
                var loginAs = $('#login-as').val();

                if (!username || !password || !loginAs) {
                    toastr.error("Please enter Username, Password and select Login As.");
                    return;
                }

                $.ajax({
                    type: "POST",
                    url: "login_code.php",
                    data: {
                        username: username,
                        password: password,
                        loginAs: loginAs
                    },
                    dataType: "json", // 🔥 IMPORTANT
                    beforeSend: function() {
                        $('#login').text('Processing...').prop('disabled', true);
                    },
                    success: function(data) {

                        $('#login').text('Login').prop('disabled', false);

                        console.log(data); // debug – remove later

                        if (data.login === 'success') {

                            if (data.usertype === 'clinic') {
                                window.location.href = "dashboard-clinic.php";

                            } else if (data.usertype === 'doctor') {
                                window.location.href = "dashboard-doctor.php";
                            }

                        } else if (data.fail5 === 'error5') {

                            toastr.error("Your account is temporarily deactivated. Contact admin.");

                        } else {

                            toastr.error("Invalid credentials.");
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText); // debug
                        toastr.error("Error occurred. Try again.");
                        $('#login').text('Login').prop('disabled', false);
                    }
                });

            });
        });
    </script>

</body>

</html>