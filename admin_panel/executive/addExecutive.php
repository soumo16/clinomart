<?php
session_start();
include_once ("../config/config.php");

?>
<!DOCTYPE html>
<html>

<head>
    <title>Registration Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <script
        type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
    <!-- Custom Theme files -->
    <link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
    <!-- //Custom Theme files -->
    <!-- web font -->
    <link href="//fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,700,700i" rel="stylesheet">
    <link rel="stylesheet" href="material.css">

    <!-- //web font -->
</head>

<body>
    <!-- main -->
    <div class="main-w3layouts wrapper">
        <h1>Registration Form</h1>
        <div class="main-agileinfo">
            <div class="agileits-top">
                <form action="#" method="post">
                    <input class="text email" type="text" name="name" id="name" placeholder="Name" required="">
                    <input class="text email" type="text" name="address" id="address" placeholder="Address" required="">
                    <input class="text email" type="email" name="email" id="email" placeholder="Email" required="">
                    <input class="text email" type="text" name="mobile" id="mobile" placeholder="Mobile" required="">
                    <input class="text email" type="text" name="aadhar" id="aadhar" placeholder="Aadhar" required="">
                    <input class="text email" type="text" name="username" id="username" placeholder="Username"
                        required="">
                    <input class="text email" type="password" name="password" id="password" placeholder="Password"
                        required="">
                    <button type="button" onclick="addExecutive()" class="submit" id="submit">Signup</button>
                </form>

            </div>
        </div>
        <!-- copyright -->
        <div class="colorlibcopy-agile">
            <p>© 2024 All rights reserved </p>
        </div>
        <!-- //copyright -->
        <ul class="colorlib-bubbles">
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
        </ul>
    </div>
    <!-- //main -->
</body>

</html>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
<script>
    $('#aadhar').on('input', function () {
        // Get the value of the invoice number input
        var aadharNumber = $(this).val();

        // Make an AJAX request to check if the invoice number exists
        $.ajax({
            url: 'inc/check_aadhar_number.php', // Replace with your server-side script
            type: 'POST',
            data: {
                aadharNumber: aadharNumber
            },
            success: function (response) {
                try {
                    var jsonResponse = JSON.parse(response);

                    if (jsonResponse.status === 'error') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error checking aadhar number. Please try again.',
                        });
                    } else if (jsonResponse.exists) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Aadhar Number Exists',
                            text: 'Aadhar number already exists. Please use a different one.',
                        });
                        // Clear the value of the input
                        $('#aadhar').val('');
                    } else {
                        // Invoice number is unique, do nothing
                    }
                } catch (error) {
                    console.error('Error parsing server response', error);
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error checking invoice number. Please try again.',
                });
            }
        });
    });

    $('#username').on('input', function () {
        // Get the value of the invoice number input
        var username = $(this).val();

        // Make an AJAX request to check if the invoice number exists
        $.ajax({
            url: 'inc/check_username.php', // Replace with your server-side script
            type: 'POST',
            data: {
                username: username
            },
            success: function (response) {
                try {
                    var jsonResponse = JSON.parse(response);

                    if (jsonResponse.status === 'error') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error checking username. Please try again.',
                        });
                    } else if (jsonResponse.exists) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Username Exists',
                            text: 'Username already exists. Please use a different one.',
                        });
                        // Clear the value of the input
                        $('#username').val('');
                    } else {
                        // Invoice number is unique, do nothing
                    }
                } catch (error) {
                    console.error('Error parsing server response', error);
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error checking invoice number. Please try again.',
                });
            }
        });
    });



    $('#mobile').on('input', function () {
        // Get the value of the invoice number input
        var mobileNumber = $(this).val();

        // Make an AJAX request to check if the invoice number exists
        $.ajax({
            url: 'inc/check_mobile_number.php', // Replace with your server-side script
            type: 'POST',
            data: {
                mobileNumber: mobileNumber
            },
            success: function (response) {
                try {
                    var jsonResponse = JSON.parse(response);

                    if (jsonResponse.status === 'error') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error checking aadhar number. Please try again.',
                        });
                    } else if (jsonResponse.exists) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Mobile Number Exists',
                            text: 'Mobile number already exists. Please use a different one.',
                        });
                        // Clear the value of the input
                        $('#mobile').val('');
                    } else {
                        // Invoice number is unique, do nothing
                    }
                } catch (error) {
                    console.error('Error parsing server response', error);
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error checking invoice number. Please try again.',
                });
            }
        });
    });



    function addExecutive() {
        var name = document.getElementById('name').value;
        var address = document.getElementById('address').value;
        var mobile = document.getElementById('mobile').value;
        var email = document.getElementById('email').value;
        var aadhar = document.getElementById('aadhar').value;
        var username = document.getElementById('username').value;
        var password = document.getElementById('password').value;
        $.ajax({
            type: "POST",
            url: "inc/insert-executive.php",
            dataType: "json",
            data: {
                name: name,
                address: address,
                mobile: mobile,
                email: email,
                aadhar: aadhar,
                username: username,
                password: password,
            },
            beforeSend: function () {
                $('#submit').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...').prop('disabled', true);
            },
            success: function (response) {

                if (response.status === "Success") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Registration succesfull!',
                        showCancelButton: false,
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload(); // Reload the page
                        }
                    });
                } else {
                    alert("Error: " + response.message, "Error");
                }
            },
            error: function (xhr, status, error) {
                // Handle error, e.g., show an error message
                console.error(error); // Log the error to the console for debugging purposes
            }

        });
    }
</script>