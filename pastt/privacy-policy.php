<?php
include 'header.php';
?>
<div class="content">
    <div class="container my-5">
        <h2 class="mb-4">Privacy Policy</h2>
        <p><strong>Date:</strong> 20th September 2025</p>

        <p>At <strong>Clinomart</strong>, we are committed to protecting the privacy of our users. This Privacy Policy outlines how we collect, use, and safeguard your information when you use our website or mobile app.</p>

        <h4>Information We Collect</h4>
        <ul>
            <li>Personal information like name, phone number, and email address.</li>
            <li>Clinic or doctor preferences and booking details.</li>
            <li>Device and usage data to improve our services.</li>
        </ul>

        <h4>How We Use Your Information</h4>
        <ul>
            <li>To process your appointments and bookings.</li>
            <li>To communicate updates, offers, and important information.</li>
            <li>To improve our platform and provide better user experience.</li>
        </ul>

        <h4>Data Protection</h4>
        <p>We adopt industry-standard security measures to protect your data. Your personal information will never be shared with unauthorized third parties.</p>

        <h4>Contact Information</h4>
        <p>If you have any questions regarding this Privacy Policy, please contact us:</p>
        <p>
            <strong>Address:</strong> 224/2/A, Cinema Road, Bankura-722101, West Bengal, India<br>
            <strong>Phone:</strong> 7384958496<br>
            <strong>Email:</strong> <a href="mailto:contact.clinomart@gmail.com">contact.clinomart@gmail.com</a>
        </p>
    </div>
</div>

<?php
include 'footer.php';
?>

<script>
    $(document).ready(function() {

        // Generate OTP button click handler
        $('#generateOtpBtn').on('click', function() {
            var mobile = $("input[name='mobile']").val().trim();

            // Validate mobile number (must be 10 digits)
            if (mobile.length === 10 && /^\d+$/.test(mobile)) {
                $.ajax({
                    url: 'ajax/checkAccount.php',
                    type: 'POST',
                    data: {
                        mobile: mobile
                    },
                    success: function(response) {
                        if (response === 'exists') {
                            Swal.fire({
                                title: 'Sending OTP',
                                text: 'Sending OTP to number XXXXXX' + mobile.slice(-4),
                                icon: 'info',
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            // Simulate OTP generation (Replace this with actual OTP sending via AJAX)
                            setTimeout(function() {
                                Swal.fire('OTP Generated', 'Please enter the OTP sent to your mobile. Temp OTP - 123456', 'success');

                                // Hide mobile field and show OTP field
                                $("input[name='mobile']").prop("disabled", true);
                                $('#generateOtpBtn').hide();
                                $('#otpField').show();
                                $('#submitBtn').show();
                            }, 2000);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Account Not Found!',
                                text: 'Click below to sign up.',
                                showCancelButton: true,
                                confirmButtonText: 'Sign Up',
                                cancelButtonText: 'Close'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = 'register.php';
                                }
                            });
                        }
                    }
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Mobile Number',
                    text: 'Please enter a valid 10-digit mobile number.'
                });
            }
        });


        // Form submit handler
        $('#loginForm').on('submit', function(e) {
            e.preventDefault();

            var otp = $("input[name='otp']").val().trim();

            // Validate OTP
            if (otp === '123456') { // Check if OTP is correct
                var mobile = $("input[name='mobile']").val().trim();

                // Send mobile number and OTP to backend via AJAX
                $.ajax({
                    url: 'ajax/loginCheck.php',
                    type: 'POST',
                    data: {
                        mobile: mobile
                    },
                    success: function(response) {
                        // Parse the response if it's not already an object
                        var response = typeof response === 'object' ? response : JSON.parse(response);

                        if (response.success) {
                            // Show success message
                            Swal.fire({
                                icon: 'success',
                                title: 'Login Successful',
                                text: 'Redirecting to your dashboard...',
                                showConfirmButton: false, // Hide the confirm button
                                timer: 2000 // Automatically redirect after 2 seconds
                            }).then(() => {
                                // Redirect to index.php after successful login
                                window.location.href = response.redirect;
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Login Failed',
                                text: 'Failed to fetch user data.'
                            });
                        }
                    },

                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred during the login process.'
                        });
                    }
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Incorrect OTP',
                    text: 'Please enter the correct OTP.'
                });
            }
        });

    });
</script>