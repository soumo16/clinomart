<?php
session_start();

?>

<!--
Author: Colorlib
Author URL: https://colorlib.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->
<!DOCTYPE html>
<html>
<head>
<title>Creative Colorlib SignUp Form</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- Custom Theme files -->
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<!-- //Custom Theme files -->
<!-- web font -->
<link href="//fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,700,700i" rel="stylesheet">
<!-- //web font -->
</head>
<body>
	<!-- main -->
	<div class="main-w3layouts wrapper">
		<h1>Creative SignUp Form</h1>
		<div class="main-agileinfo">
			<div class="agileits-top">
				<form action="#" method="post">
					<input class="text" type="text" name="Username" placeholder="Username" required="">
					<input class="text email" type="email" name="email" placeholder="Email" required="">
					<input class="text" type="password" name="password" placeholder="Password" required="">
					<input class="text w3lpass" type="password" name="password" placeholder="Confirm Password" required="">
					<div class="wthree-text">
						<label class="anim">
							<input type="checkbox" class="checkbox" required="">
							<span>I Agree To The Terms & Conditions</span>
						</label>
						<div class="clear"> </div>
					</div>
					<input type="submit" value="SIGNUP">
				</form>
				<p>Don't have an Account? <a href="#"> Login Now!</a></p>
			</div>
		</div>
		<!-- copyright -->
		<div class="colorlibcopy-agile">
			<p>© 2018 Colorlib Signup Form. All rights reserved | Design by <a href="https://colorlib.com/" target="_blank">Colorlib</a></p>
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
    <!-- jQuery
    <script src="plugins/jquery/jquery.min.js"></script> -->

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
    <script>
        $('#aadhar').on('blur', function () {
            // Get the value of the invoice number input
            var aadharNumber = $(this).val();

            // Make an AJAX request to check if the invoice number exists
            $.ajax({
                url: 'check_aadhar_number.php', // Replace with your server-side script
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


        $('#mobile').on('blur', function () {
            // Get the value of the invoice number input
            var mobileNumber = $(this).val();

            // Make an AJAX request to check if the invoice number exists
            $.ajax({
                url: 'check_mobile_number.php', // Replace with your server-side script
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

        function addExecutive(){
            var name = document.getElementById('name').value;
            var address = document.getElementById('address').value;
            var mobile = document.getElementById('mobile').value;
            var email = document.getElementById('email').value;
            var aadhar = document.getElementById('aadhar').value;
            $.ajax({
                type: "POST",
                url: "insert-executive.php",
                dataType: "json",
                data: {
                    name: name,
                    address: address,
                    mobile: mobile,
                    email: email,
                    aadhar: aadhar,
                },
                success: function (response) {
                    if (response.status === "success") {
                        Swal.fire({
                            icon: 'success',
                            title: 'Executive added successfully!',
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