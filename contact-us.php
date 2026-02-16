<?php
include 'header.php';
?>
<style>
    .contact-details-card {
        background: #ffffff;
        border-left: 5px solid #09E5AB;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        padding: 30px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .contact-details-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    }

    .contact-details-card h3 {
        color: #09E5AB;
        font-weight: 600;
        margin-bottom: 25px;
        font-size: 1.6rem;
    }

    .contact-details-card ul {
        padding-left: 0;
        list-style: none;
    }

    .contact-details-card ul li {
        margin-bottom: 18px;
        font-size: 15px;
        display: flex;
        align-items: center;
        transition: color 0.3s;
    }

    .contact-details-card ul li i {
        font-size: 20px;
        width: 30px;
        text-align: center;
        color: #09E5AB;
        margin-right: 12px;
    }

    .contact-details-card ul li a {
        color: #343a40;
        text-decoration: none;
        transition: color 0.3s;
    }

    .contact-details-card ul li a:hover {
        color: #007bff;
    }

    @media (max-width: 767px) {
        .contact-details-card {
            margin-top: 20px;
            padding: 25px;
        }
    }
</style>
<div class="content mb-5">
    <div class="container-fluid py-2">
        <div class="row justify-content-center">
            <!-- Contact Form -->
            <div class="col-md-7">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-body p-4">
                        <h3 class="mb-4 text-primary">Get in Touch</h3>
                        <form>
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" placeholder="Enter your full name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" placeholder="Enter your email" required>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="message" rows="5" placeholder="Write your message here" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" onclick="insertEnquiry()">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Details -->
            <div class="col-md-4 mt-4 mt-md-0">
                <div class="contact-details-card h-100">
                    <h3>Contact Details</h3>
                    <ul>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <span><strong>Contact:</strong> <a href="tel:7384958496">7384958496</a></span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span><strong>Email:</strong> <a href="mailto:contact.clinomart@gmail.com">contact.clinomart@gmail.com</a></span>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span><strong>Registered Office:</strong> 224/2/A, Cinema Road, Bankura-722101, W.B</span>
                        </li>
                        <li>
                            <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d1877180.677592397!2d84.76776123046875!3d23.229673483278308!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2s!5e0!3m2!1sen!2sin!4v1758376570944!5m2!1sen!2sin" width="600" height="230" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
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

    function insertEnquiry() {
		var formData = {
			name: $('#name').val().trim(),
			email: $('#email').val().trim(),
			message: $('#message').val(),
		};

		// Validation
		if (!formData.name || !formData.email || !formData.message) {
			Swal.fire({
				icon: 'error',
				title: 'All fields are required',
			});
			return;
		}

		$.ajax({
			url: 'ajax/insertEnquiry.php',
			type: 'POST',
			data: formData,
			dataType: 'json',

			// 🔥 SweetAlert loading
			beforeSend: function () {
				Swal.fire({
					title: 'Submitting...',
					text: 'Please wait',
					allowOutsideClick: false,
					allowEscapeKey: false,
					didOpen: () => {
						Swal.showLoading();
					}
				});
			},

			success: function (response) {
				if (response.status === "success") {

					// 🔥 Close loading and show success
					Swal.fire({
						icon: 'success',
						title: 'Enquiry has been submitted!',
						showConfirmButton: true,
						timer: 2000
					}).then(() => {
						location.reload(); // Reload page
					});

				} else {
					Swal.fire({
						icon: 'error',
						title: 'Error',
						text: response.message
					});
				}
			},

			error: function (xhr, status, error) {
				Swal.fire({
					icon: 'error',
					title: 'Something went wrong',
					text: 'Please try again.'
				});
				console.log(xhr.responseText);
			}
		});
	}
</script>