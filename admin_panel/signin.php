<?php
session_start();
include_once("config/config.php");
if (isset($_SESSION['inv_username']) && isset($_SESSION['inv_userid']) && $_SESSION["inv_login"] === true) {
  header("location: dashboard.php");
  exit;
}
$rowcontent = $conn->query("select * from content where sl_no='1'")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clinomart - Doctor Panel Login</title>

  <link rel="shortcut icon" type="image/x-icon" href="../fav.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

  <style>
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #e5f4ff 0%, #f3fff9 50%, #e8f1ff 100%);
      position: relative;
      overflow: hidden;
    }

    /* Password container */
    .password-container {
      position: relative;
    }

    .password-toggle {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #6c757d;
      cursor: pointer;
      z-index: 5;
      padding: 5px;
    }

    .password-toggle:hover {
      color: #2087ff;
    }

    .instructions {
      font-size: 0.75rem;
      color: #6c757d;
      margin-top: 5px;
      text-align: left;
    }

    /* Floating soft circles in background */
    body::before,
    body::after {
      content: "";
      position: absolute;
      width: 350px;
      height: 350px;
      border-radius: 50%;
      filter: blur(90px);
      opacity: .45;
      z-index: -1;
    }

    body::before {
      background: #78c9ff;
      top: -80px;
      left: -90px;
    }

    body::after {
      background: #7dffd8;
      bottom: -120px;
      right: -90px;
    }

    .login-card {
      background: #ffffffd9;
      backdrop-filter: blur(18px);
      border-radius: 22px;
      padding: 45px 38px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, .12);
      transition: 0.3s ease;
    }

    .login-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 30px 65px rgba(0, 0, 0, .18);
    }

    .login-logo {
      width: 150px;
      background: #ffffff;
      border-radius: 10%;
      padding: 10px;
      margin-bottom: 25px;
      box-shadow: 0 5px 18px rgba(0, 0, 0, .10);
    }

    h4 {
      font-weight: 700;
      color: #0b335c;
    }

    .small-text {
      font-size: 14px;
      color: #5f6b7a;
    }

    .form-control {
      height: 45px;
      border-radius: 10px;
      border: 1px solid #d4dce6;
    }

    .form-control:focus {
      border-color: #2087ff;
      box-shadow: 0 0 0 3px rgba(32, 135, 255, .2);
    }

    .btn-primary {
      height: 45px;
      border-radius: 10px;
      font-weight: 600;
      background: linear-gradient(135deg, #0084ff, #0066ff);
      border: none;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #006fea, #0052cc);
    }

    @media(max-width:576px) {
      .login-card {
        padding: 32px 22px;
      }

      .login-logo {
        width: 120px;
      }
    }
  </style>
</head>

<body>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">

        <div class="login-card text-center">
          <img src="../logo.png" class="login-logo" alt="Logo">

          <p class="small-text mb-4">Admin / System Panel</p>

          <form>
            <div class="mb-3 text-start">
              <label class="form-label">Username</label>
              <input type="text" id="username" class="form-control" placeholder="Enter Username">
            </div>
            <div class="mb-4 text-start">
              <label class="form-label">Password</label>
              <div class="password-container">
                <input type="password" id="password" class="form-control" placeholder="Enter Password">
                <button type="button" id="password-toggle" class="password-toggle">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
              
            </div>
            <button type="button" id="login" class="btn btn-primary w-100">Login</button>
          </form>
        </div>

      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>

    document.addEventListener('DOMContentLoaded', function () {
      const passwordInput = document.getElementById('password');
      const passwordToggle = document.getElementById('password-toggle');
      const passwordIcon = passwordToggle.querySelector('i');

      // Toggle password visibility
      passwordToggle.addEventListener('click', function () {
        if (passwordInput.type === 'password') {
          passwordInput.type = 'text';
          passwordIcon.classList.remove('bi-eye');
          passwordIcon.classList.add('bi-eye-slash');
        } else {
          passwordInput.type = 'password';
          passwordIcon.classList.remove('bi-eye-slash');
          passwordIcon.classList.add('bi-eye');
        }
      });

      // Form submission
      document.getElementById('loginForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const username = document.getElementById('username').value;
        const password = passwordInput.value;

        if (username && password) {
          // Simulate login process
          const loginBtn = document.getElementById('login');
          const originalText = loginBtn.innerHTML;

          loginBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Logging in...';
          loginBtn.disabled = true;

          setTimeout(function () {
            alert(`Login attempted with:\nUsername: ${username}\nPassword: ${password}`);
            loginBtn.innerHTML = originalText;
            loginBtn.disabled = false;
          }, 1500);
        } else {
          alert('Please enter both username and password');
        }
      });
    });

    $(document).ready(function () {
      $('#login').click(function () {
        var username = $.trim($('#username').val());
        var password = $.trim($('#password').val());

        if (username.length === 0 || password.length === 0) {
          Swal.fire({
            icon: 'warning',
            title: 'Oops...',
            text: 'Please enter your Username and Password'
          });
          return;
        }

        $.ajax({
          type: "POST",
          url: "login_code.php",
          data: {
            username: username,
            password: password
          },
          beforeSend: function () {
            $('#login').html('<span class="spinner-border spinner-border-sm"></span> Processing...').prop('disabled', true);
          },
          success: function (result) {
            $('#login').html('Login').prop('disabled', false);
            var data = JSON.parse(result);

            if (data.login === 'success') {
              if (data.usertype === 'admin') {
                window.location.href = "dashboard.php";
              } else if (data.usertype === 'executive') {
                window.location.href = "dashboard-executive.php";
              } else if (data.usertype === 'cc') {
                window.location.href = "dashboard-cc.php";
              }
            } else if (data.deactivated) {
              Swal.fire({
                icon: 'error',
                title: 'Access Denied',
                text: 'Your access is temporarily deactivated. Please contact admin.'
              });
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: 'Invalid username or password.'
              });
            }
          },
          error: function () {
            $('#login').html('Login').prop('disabled', false);
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'Something went wrong. Try again.'
            });
          }
        });
      });

    });
  </script>

</body>

</html>