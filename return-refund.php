<?php
include 'header.php';
?>
<div class="content">
    <div class="container my-5">
        <h2 class="mb-4">Return and Refund Policy</h2>
        <p><strong>Date:</strong> 20th September 2025</p>

        <p>At <strong>Clinomart</strong>, we value our patients and aim to provide hassle-free booking services. The following refund policy applies to all appointments:</p>

        <ul>
            <li>If you cancel a booking at least 24 hours before the scheduled appointment, you are eligible for a full refund.</li>
            <li>Cancellations made less than 24 hours before the appointment may not be refunded.</li>
            <li>Refunds will be processed using the same payment method used for booking.</li>
            <li>For any issues regarding refunds, please contact our support team immediately.</li>
        </ul>

        <h4>Contact Information</h4>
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