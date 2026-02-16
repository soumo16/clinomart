<?php
include 'header.php';
?>
<!-- FAQ Section -->
<section class="section section-faq">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2>Frequently Asked Questions</h2>
            <p>Find answers to common questions about Clinomart services and bookings.</p>
        </div>
        <div class="faq-container">
            <div class="faq-item">
                <div class="faq-question">
                    <h5>How do I book an appointment with a doctor?</h5>
                </div>
                <div class="faq-answer">
                    <p>You can book an appointment easily via the Clinomart app or website by selecting your preferred doctor and available slot.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h5>Which types of doctors are available on Clinomart?</h5>
                </div>
                <div class="faq-answer">
                    <p>We have doctors in Allopathy, Homeopathy, and Ayurveda who are verified and onboarded through our platform.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h5>Is payment secure on Clinomart?</h5>
                </div>
                <div class="faq-answer">
                    <p>Yes, all transactions are processed through secure payment gateways with SSL encryption for safety.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h5>Can I cancel or reschedule my appointment?</h5>
                </div>
                <div class="faq-answer">
                    <p>Yes, you can cancel or reschedule your appointment based on the clinic’s policy via the app or website.</p>
                </div>
            </div>
        </div>
    </div>
</section>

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