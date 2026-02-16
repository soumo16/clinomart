<?php
include 'header.php';
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    $postLoginRedirect = './index.php';
    if (!empty($_SESSION['temp_url']) && stripos($_SESSION['temp_url'], 'login.php') === false && stripos($_SESSION['temp_url'], 'register.php') === false) {
        $postLoginRedirect = './' . ltrim($_SESSION['temp_url'], '/');
        unset($_SESSION['temp_url']);
    }
    echo '<script type="text/javascript">
        window.location.href = "' . $postLoginRedirect . '";
    </script>';
    exit;
}
?>
<div class="content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-md-8 offset-md-2">

                <!-- Login Tab Content -->
                <div class="account-content">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-md-7 col-lg-6 login-left">
                            <img src="assets/img/login-banner.png" class="img-fluid" alt="Doccure Login">
                        </div>
                        <div class="col-md-12 col-lg-6 login-right">
                            <div class="login-header">
                                <h3>Login <span>Clinomart</span></h3>
                            </div>
                            <form id="loginForm" action="#">
                                <div class="form-group form-focus">
                                    <input type="number" class="form-control floating" name="mobile" required>
                                    <label class="focus-label">Mobile Number</label>
                                </div>

                                <div class="form-group form-focus">
                                    <input type="email" class="form-control floating" name="email" required>
                                    <label class="focus-label">Email ID</label>
                                </div>

                                <div id="otpField" class="form-group form-focus" style="display:none;">
                                    <input type="number" class="form-control floating" name="otp" required>
                                    <label class="focus-label">Enter OTP</label>
                                </div>

                                <button id="generateOtpBtn" class="btn btn-primary btn-block btn-lg login-btn"
                                    type="button">
                                    Generate OTP
                                </button>

                                <!-- Note about OTP delivery -->
                                <p class="text-center mt-2 text-muted" style="font-size: 14px;">
                                    <i class="fas fa-info-circle"></i> OTP will be sent to registered email address
                                    only.
                                </p>

                                <button id="submitBtn" class="btn btn-primary btn-block btn-lg login-btn" type="submit"
                                    style="display:none;">
                                    Submit
                                </button>
                                <p id="otpTimer" class="text-center mt-2 text-primary"
                                    style="display:none;font-size:14px;"></p>


                                <div class="text-center dont-have">
                                    Don’t have an account? <a href="register.php">Register</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- /Login Tab Content -->

            </div>
        </div>

    </div>

</div>
<?php
include 'footer.php';
?>
<script>
    function startOtpTimer() {
        let timeLeft = 30;
        $("#otpTimer").show().text("Resend OTP in " + timeLeft + " sec");

        let timerInterval = setInterval(() => {
            timeLeft--;
            $("#otpTimer").text("Resend OTP in " + timeLeft + " sec");

            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                $("#otpTimer").hide();
                $("#generateOtpBtn").prop("disabled", false).text("Resend OTP");
            }
        }, 1000);
    }

    $(document).ready(function() {

        $('#generateOtpBtn').on('click', function() {

            var btn = $(this);

            // 🚀 Disable immediately to prevent double click
            btn.prop("disabled", true);

            var mobile = $("input[name='mobile']").val().trim();
            var email = $("input[name='email']").val().trim();

            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (mobile.length === 10 && /^\d+$/.test(mobile) && emailRegex.test(email)) {

                $.ajax({
                    url: 'ajax/checkAccount.php',
                    type: 'POST',
                    data: {
                        mobile: mobile,
                        email: email
                    },

                    success: function(response) {

                        if (response === 'exists') {

                            Swal.fire({
                                title: 'Sending OTP',
                                text: 'Sending email to ' + email,
                                icon: 'info',
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            $.ajax({
                                url: 'ajax/generateOtp.php',
                                type: 'POST',
                                data: {
                                    email: email
                                },

                                success: function(response) {
                                    Swal.close();

                                    var data = typeof response === 'object' ?
                                        response :
                                        JSON.parse(response);

                                    if (data.sent) {

                                        Swal.fire({
                                            icon: 'success',
                                            title: 'OTP Sent!',
                                            text: 'Please check your email.',
                                            timer: 2000,
                                            showConfirmButton: false
                                        });

                                        $("input[name='email']").prop("disabled", true);
                                        $("#otpField").show();
                                        $("#submitBtn").show();

                                        btn.text("OTP Sent");
                                        startOtpTimer();
                                    } else {
                                        btn.prop("disabled", false);
                                        Swal.fire('Error', data.message, 'error');
                                    }
                                },

                                error: function() {
                                    Swal.close();
                                    btn.prop("disabled", false);
                                    Swal.fire('Error', 'Unable to send OTP.', 'error');
                                }
                            });

                        } else {
                            btn.prop("disabled", false);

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
                    },

                    error: function() {
                        btn.prop("disabled", false);
                        Swal.fire('Error', 'Server error.', 'error');
                    }
                });

            } else {
                btn.prop("disabled", false);

                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Input',
                    text: 'Please enter valid details.'
                });
            }
        });




        // Form submit handler
        $('#loginForm').on('submit', function(e) {
            e.preventDefault();

            var otp = $("input[name='otp']").val().trim();
            var mobile = $("input[name='mobile']").val().trim();

            $.ajax({
                url: 'ajax/loginCheck.php',
                type: 'POST',
                dataType: 'json', // VERY IMPORTANT
                data: {
                    mobile: mobile,
                    otp: otp
                },

                success: function(response) {

                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Login Successful',
                            text: 'Redirecting...',
                            showConfirmButton: false,
                            timer: 2000
                        }).then(() => {
                            window.location.href = response.redirect;
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Login Failed',
                            text: response.message || 'Login failed'
                        });
                    }
                },

                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Server error: ' + error
                    });
                }
            });
        });


    });
</script>
