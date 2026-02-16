<?php
include 'header.php';
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    $postLoginRedirect = './index.php';
    if (!empty($_SESSION['temp_url']) && stripos($_SESSION['temp_url'], 'login.php') === false && stripos($_SESSION['temp_url'], 'register.php') === false) {
        $postLoginRedirect = './' . ltrim($_SESSION['temp_url'], '/');
        unset($_SESSION['temp_url']);
    }
    header("Location: " . $postLoginRedirect);
    exit;
}
?>
<div class="content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-md-8 offset-md-2">

                <!-- Register Content -->
                <div class="account-content">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-md-7 col-lg-6 login-left">
                            <img src="assets/img/login-banner.png" class="img-fluid" alt="Doccure Register">
                        </div>
                        <div class="col-md-12 col-lg-6 login-right">
                            <div class="login-header">
                                <h3>Patient Register <a class="d-none" href="doctor-register.html">Are you a Doctor?</a></h3>
                            </div>

                            <!-- Register Form -->
                            <form id="signupForm" action="#">
                                <div class="form-group form-focus">
                                    <input type="text" class="form-control floating" id="firstName" name="firstName" required>
                                    <label class="focus-label">First Name</label>
                                </div>
                                <div class="form-group form-focus">
                                    <input type="text" class="form-control floating" id="lastName" name="lastName" required>
                                    <label class="focus-label">Last Name</label>
                                </div>
                                <div class="form-group form-focus">
                                    <input type="text" class="form-control floating" id="email" name="email">
                                    <label class="focus-label">Email ID</label>
                                </div>
                                <div class="form-group form-focus">
                                    <input type="text" class="form-control floating" id="mobileNumber" name="mobileNumber" required>
                                    <label class="focus-label">Mobile Number</label>
                                </div>

                                <div id="otpField" class="form-group form-focus" style="display:none;">
                                    <input type="text" class="form-control floating" id="otp" name="otp" required>
                                    <label class="focus-label">Enter OTP</label>
                                </div>
                                <div class="text-right">
                                    <a class="forgot-link" href="login.php">Already have an account?</a>
                                </div>
                                <button id="generateOtpBtn" class="btn btn-primary btn-block btn-lg login-btn" type="button">Generate OTP</button>
                                <button id="submitBtn" class="btn btn-primary btn-block btn-lg login-btn" type="button" style="display:none;">Submit</button>
                            </form>
                            <!-- /Register Form -->

                        </div>
                    </div>
                </div>
                <!-- /Register Content -->

            </div>
        </div>

    </div>

</div>
<?php
include 'footer.php';

?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {

        $('#generateOtpBtn').click(function() {
            var firstName = $('#firstName').val().trim();
            var lastName = $('#lastName').val().trim();
            var mobileNumber = $('#mobileNumber').val().trim();
            var email = $('#email').val().trim();

            // Basic validations
            if (!firstName || !lastName || !mobileNumber || !email) {
                Swal.fire('Validation Error', 'Please fill in all required fields.', 'error');
                return;
            }

            if (mobileNumber.length !== 10 || !/^[0-9]+$/.test(mobileNumber)) {
                Swal.fire('Invalid Number', 'Please enter a valid 10-digit mobile number.', 'error');
                return;
            }

            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                Swal.fire('Invalid Email', 'Please enter a valid email address.', 'error');
                return;
            }

            // Check if account already exists
            $.ajax({
                url: 'ajax/checkAccount2.php',
                type: 'POST',
                data: {
                    mobile: mobileNumber,
                    email: email
                },
                success: function(response) {
                    if (response === 'exists') {
                        Swal.fire({
                            icon: 'info',
                            title: 'Already Registered',
                            text: 'This mobile/email is already registered. Please login.',
                            confirmButtonText: 'Login'
                        }).then(() => {
                            window.location.href = 'login.php';
                        });
                    } else {
                        // Send OTP via email
                        Swal.fire({
                            title: 'Sending OTP',
                            text: 'Sending email to ' + email,
                            icon: 'info',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            didOpen: () => Swal.showLoading()
                        });

                        $.ajax({
                            url: 'ajax/generateOtp2.php',
                            type: 'POST',
                            data: {
                                email: email,
                                firstName:firstName,
                                lastName: lastName
                            },
                            success: function(response) {
                                Swal.close();
                                var data = typeof response === 'object' ? response : JSON.parse(response);

                                if (data.sent) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'OTP Sent!',
                                        text: 'Please check your email.',
                                        timer: 2000,
                                        showConfirmButton: false
                                    });

                                    $("input[name='email']").prop("disabled", true);
                                    $('#generateOtpBtn').hide();
                                    $('#otpField').show();
                                    $('#submitBtn').show();
                                } else {
                                    Swal.fire('Error', data.message, 'error');
                                }
                            },
                            error: function() {
                                Swal.close();
                                Swal.fire('Error', 'Unable to send OTP. Try again later.', 'error');
                            }
                        });
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Unable to check account. Try again later.', 'error');
                }
            });
        });


        // Handle form submission
      $('#submitBtn').click(function(e) {
    e.preventDefault();

    var formData = {
        firstName: $('#firstName').val().trim() || 'NA',
        lastName: $('#lastName').val().trim() || 'NA',
        email: $('#email').val().trim() || 'NA',
        mobileNumber: $('#mobileNumber').val().trim() || 'NA',
        otp: $('#otp').val().trim()
    };

    $.ajax({
        url: 'ajax/createAccount.php',
        type: 'POST',
        data: formData,
        success: function(response) {
            var parsed = typeof response === 'object' ? response : JSON.parse(response);
            if (parsed.success) {
                Swal.fire({
                    title: 'Registered Successfully!',
                    text: 'Your account has been created.',
                    icon: 'success',
                    confirmButtonText: 'Proceed',
                    allowOutsideClick: false
                }).then(() => {
                    window.location.href = 'details-fillup.php?pid=' + parsed.patientId;
                });
            } else {
                Swal.fire('Error', parsed.message, 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'There was an issue processing your request.', 'error');
        }
    });
});



        // $('#signupForm').submit(function(event) {
        //     event.preventDefault(); // Prevent the form from submitting normally

        //     // Get form data
        //     var formData = $(this).serialize();

        //     // Redirect to login_proceed.php with form data (in a real-world scenario, you should validate the OTP here)
        //     $.post('login_proceed.php', formData, function(response) {
        //         // Handle response from login_proceed.php
        //         window.location.href = 'index.php';
        //     });
        // });
    });
</script>
