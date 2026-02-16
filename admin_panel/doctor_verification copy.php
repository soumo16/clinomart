<?php
// $base_url = ($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://' . $_SERVER['HTTP_HOST'];

include_once("config/config.php");
$rowcontent = $conn->query("select * from content where sl_no='1'")->fetch_assoc();
if (isset($_GET['doc'])) {
    // Retrieve the encrypted ID from the URL
    $encryptedId = $_GET['doc'];

    // Decode it back
    $decodedId = base64_decode(urldecode($encryptedId));

    // Database query without prepared statements
    $query = "SELECT * FROM doctors WHERE id = '$decodedId'";

    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $doctor = $result->fetch_assoc();
        $name = "Dr. " . $doctor['firstName'] . $doctor['lastName'];
        $status = $doctor['status'];
    } else {
        $status = 'invalid'; // No matching record found
    }
} else {
    $status = 'invalid'; // No ID provided
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title><?php echo $rowcontent['companyName']; ?> - Dashboard</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="https://clinomart.sftslnspanel.com/clinic/logo.png">

    <!-- Bootstrap CSS -->

    <!-- Fontawesome CSS -->

    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/font-awesome.min.css">

    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/feathericon.min.css">

    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/morris/morris.css">
    <!-- Select2 CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/select2/css/select2.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/bootstrap-tagsinput/css/bootstrap-tagsinput.css">

    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/dropzone/dropzone.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style2.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/datatables/datatables.min.css">
    <!-- toastr -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>toastr/toastr.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />


    <!--[if lt IE 9]>
			<script src="assets/js/html5shiv.min.js"></script>
			<script src="assets/js/respond.min.js"></script>
		<![endif]-->
</head>
<style>
    .header .header-left .logo img {
        max-height: 55px !important;
        width: 160px;
    }
</style>

<body>

    <?php if ($status !== 'forwarded'): ?>
        <!-- Bootstrap Modal -->
        <div class="modal fade" id="verificationModal" tabindex="-1" aria-labelledby="verificationModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="verificationModalLabel">
                            <?php if ($status === 'rejected'): ?>
                                Profile Rejected
                            <?php elseif ($status === 'approved'): ?>
                                Profile Approved
                            <?php elseif ($status === 'resubmitted'): ?>
                                Profile Resubmitted
                            <?php else: ?>
                                Invalid Request
                            <?php endif; ?>
                        </h5>
                    </div>
                    <div class="modal-body">
                        <?php if ($status === 'rejected'): ?>
                            <p class="text-danger">
                                The profile for <strong><?= htmlspecialchars($name) ?></strong> has been rejected.
                                You can resubmit the profile for approval.
                            </p>
                        <?php elseif ($status === 'approved'): ?>
                            <p class="text-success">
                                The profile for <strong><?= htmlspecialchars($name) ?></strong> is already approved
                                and live on <strong>Clinomart</strong>.
                            </p>
                        <?php elseif ($status === 'resubmitted'): ?>
                            <p class="text-info">
                                The profile for <strong><?= htmlspecialchars($name) ?></strong> has been resubmitted.
                                Once you receive the pending approval email, you can review and confirm the details.
                            </p>
                        <?php else: ?>
                            <p class="text-muted">
                                Invalid request. Please check the verification link.
                            </p>
                        <?php endif; ?>
                        <p class="mt-3">You will be redirected to the homepage in <span id="countdown">5</span> seconds.</p>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Auto-trigger the modal on page load
                var modal = new bootstrap.Modal(document.getElementById('verificationModal'));
                modal.show();

                // Countdown and redirect
                let countdownElement = document.getElementById('countdown');
                let countdown = 5; // Countdown in seconds
                let baseUrl = "<?= $base_url; ?>";

                let interval = setInterval(() => {
                    countdown--;
                    countdownElement.textContent = countdown;

                    if (countdown <= 0) {
                        clearInterval(interval);
                        window.location.href = baseUrl;
                    }
                }, 1000);
            });
        </script>
    <?php endif; ?>


    <div class="content container-fluid">

        <div class="page-header">
            <div class="row align-items-center">
                <!-- Logo Section -->
                <div class="col-md-6 text-md-end ">
                    <h3 style="color: #01579E; font-weight: bold; margin-bottom: 5px;">Doctor Verification Form</h3>
                    <p style="color: #666666; font-size: 14px;">Please view the details below or you can edit or reject.</p>
                </div>
                <div class="col-md-6 text-right">
                    <div class="d-flex text-right mx-3 float-right  align-items-center">
                        <img src="https://clinomart.sftslnspanel.com/clinic/logo.png"
                            alt="Clinomart Logo"
                            style="max-height: 60px; background-color: #ffffff; padding: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">

                    </div>
                </div>

                <!-- Text Section -->

            </div>
        </div>

        <div class="">
            <!-- Basic Information -->
            <p class="text-danger text-center" id="edit-disclaimer">
                Please click on the "Edit Details" button below to edit your details.
            </p>
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Basic Information</h4>
                    <div class="row form-row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="change-avatar">
                                    <div class="profile-img">
                                        <img src="<?php echo $base_url; ?>assets/img/doctors/doctor-thumb-02.jpg" alt="User Image">
                                    </div>
                                    <div class="upload-img">
                                        <small id="reg-id" class="text-muted" style="font-weight: bold;">Reg ID - #CM/RG/1451</small>
                                        <div class="hide-first">
                                            <div class="change-photo-btn mt-2">
                                                <span><i class="fa fa-upload"></i> Upload Photo</span>
                                                <input type="file" class="upload" disabled>
                                            </div>

                                            <small class="form-text text-muted">Allowed JPG, GIF or PNG. Max size of 2MB</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="username" placeholder="Enter username" oninput="validateUsername()" disabled>
                                <div class="invalid-feedback">Username should not contain special characters.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="first-name" oninput="generateRegId()" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="last-name" oninput="generateRegId()" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phone Number <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="phone-number" maxlength="10" placeholder="Enter phone number" oninput="validatePhoneOrAadhaar()" disabled>
                                <div class="invalid-feedback">Phone number should be exactly 10 digits.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Gender</label>
                                <select class="form-control" disabled>
                                    <option>Male</option>
                                    <option>Female</option>
                                    <option>Others</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label>Date of Birth</label>
                                <input type="date" class="form-control datetimepicker" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Registration Number <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="aadhaar-number" maxlength="12" placeholder="Enter Aadhaar number" oninput="validatePhoneOrAadhaar()" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- About Me -->
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">About Doctor</h4>
                    <div class="form-group mb-0">
                        <label>Biography</label>
                        <textarea id="bio" name="bio" class="form-control" disabled></textarea>
                    </div>
                </div>
            </div>

            <!-- Contact Details -->
            <div class="card contact-card">
                <div class="card-body">
                    <h4 class="card-title">Contact Details</h4>
                    <div class="row form-row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Address Line 1</label>
                                <input type="text" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Address Line 2</label>
                                <input type="text" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">City</label>
                                <input type="text" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">State / Province</label>
                                <input type="text" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Country</label>
                                <input type="text" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Postal Code</label>
                                <input type="text" class="form-control" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Services and Specialization -->
            <div class="card services-card">
                <div class="card-body">
                    <h4 class="card-title">Services and Specialization</h4>
                    <div class="form-group">
                        <label>Services</label>
                        <input type="text" data-role="tagsinput" class="input-tags form-control" placeholder="Enter Services" name="services" value="Tooth cleaning" id="services" disabled>
                        <small class="form-text text-muted">Note: Type & Press enter to add new services</small>
                    </div>
                    <div class="form-group">
                        <label>Specialization</label>
                        <input class="input-tags form-control" type="text" data-role="tagsinput" placeholder="Enter Specialization" name="specialist" value="Children Care,Dental Care" id="specialist" disabled>
                        <small class="form-text text-muted">Note: Type & Press enter to add new specialization</small>
                    </div>
                    <div class="form-group mb-0">
                        <label>Category</label>
                        <select class="form-control" name="category" id="category" disabled>
                            <option value="" disabled selected>Select Category</option>
                            <option value="Homeopathy">Homeopathy</option>
                            <option value="Allopathy">Allopathy</option>
                            <option value="Ayurveda">Ayurveda</option>
                        </select>
                        <small class="form-text text-muted">Note: Select the appropriate category</small>
                    </div>
                </div>
            </div>


            <!-- Education -->
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Education</h4>
                    <div class="education-info">
                        <div class="row form-row education-cont">
                            <div class="col-12 col-md-10 col-lg-11">
                                <div class="row form-row">
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>Degree</label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>College/Institute</label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>Year of Completion</label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="add-more">
                        <a href="javascript:void(0);" class="add-education"><i class="fa fa-plus-circle"></i> Add More</a>
                    </div>
                </div>
            </div>
            <!-- /Education -->

            <!-- Experience -->
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Experience</h4>
                    <div class="experience-info">
                        <div class="row form-row experience-cont">
                            <div class="col-12 col-md-10 col-lg-11">
                                <div class="row form-row">
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>Hospital Name</label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>From</label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>To</label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>Designation</label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="add-more">
                        <a href="javascript:void(0);" class="add-experience"><i class="fa fa-plus-circle"></i> Add More</a>
                    </div>
                </div>
            </div>
            <!-- /Experience -->
        </div>





        <div class="submit-section submit-btn-bottom">
            <button type="button" class="btn btn-success submit-btn mb-3" id="approve-btn">
                <i class="fa fa-check"></i> Approve
            </button>
            <button type="button" class="btn btn-danger submit-btn mb-3" id="reject-btn">
                <i class="fa fa-times"></i> Reject
            </button>

            <button type="button" class="btn btn-warning text-white submit-btn mb-3" id="edit-details-btn">
                <i class="fa fa-edit"></i> Edit Details
            </button>
            <button type="submit" class="btn btn-warning text-white submit-btn mb-3" id="save-details-btn" style="display:none;">
                <i class="fa fa-save"></i> Save Details
            </button>
        </div>


    </div>
</body>

<script src="<?php echo $base_url; ?>assets/js/jquery-3.2.1.min.js"></script>
<script src="<?php echo $base_url; ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo $base_url; ?>assets/plugins/datatables/datatables.min.js"></script>
<!-- Bootstrap Core JS -->
<script src="<?php echo $base_url; ?>assets/js/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>

<!-- Slimscroll JS -->
<script src="<?php echo $base_url; ?>assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>

<script src="<?php echo $base_url; ?>assets/plugins/raphael/raphael.min.js"></script>
<script src="<?php echo $base_url; ?>assets/plugins/morris/morris.min.js"></script>
<script src="<?php echo $base_url; ?>assets/js/chart.morris.js"></script>
<!-- Select2 JS -->
<script src="<?php echo $base_url; ?>assets/plugins/select2/js/select2.min.js"></script>
<script src="<?php echo $base_url; ?>assets/js/bootstrap-datetimepicker.min.js"></script>
<!-- Custom JS -->
<script src="<?php echo $base_url; ?>assets/js/script.js"></script>

<!-- Sticky Sidebar JS -->
<script src="<?php echo $base_url; ?>assets/plugins/theia-sticky-sidebar/ResizeSensor.js"></script>
<script src="<?php echo $base_url; ?>assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js"></script>


<!-- Dropzone JS -->
<script src="<?php echo $base_url; ?>assets/plugins/dropzone/dropzone.min.js"></script>

<!-- Bootstrap Tagsinput JS -->
<script src="<?php echo $base_url; ?>assets/plugins/bootstrap-tagsinput/js/bootstrap-tagsinput.js"></script>

<!-- Profile Settings JS -->
<script src="<?php echo $base_url; ?>assets/js/profile-settings.js"></script>


<!-- toastr -->
<script src="<?php echo $base_url; ?>toastr/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo $base_url; ?>toastr.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
    $(document).ready(function() {
        // Edit details button click event
        $('#edit-details-btn').click(function() {
            // Hide the disclaimer message
            $('#edit-disclaimer').hide();

            // Enable all form fields for editing
            $('input, select, textarea').prop('disabled', false);

            // Change button text to Save details
            $('#edit-details-btn').hide();
            $('#save-details-btn').show();
        });

        // Approve Button Click Event
        $('#approve-btn').click(function() {
            Swal.fire({
                title: 'Are you sure you want to approve?',
                text: 'Your profile will be live with this information. You can double verify your information.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, approve it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Get the name from a form or variable (e.g., user name input field or a predefined value)
                    var name = $('#user-name').val(); // Assuming there is an input field with id 'user-name'

                    // Show loading animation during approval process
                    Swal.fire({
                        title: 'Sending Approval Request...',
                        text: 'Your profile is being approved. Please wait.',
                        icon: 'info',
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Send Approval Request via AJAX
                    $.ajax({
                        url: 'sendFakeApproval.php', // PHP endpoint for approval
                        type: 'POST',
                        data: {
                            action: 'approve',
                            name: name // Send the name in the AJAX request
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Request Sent!',
                                    text: 'Thank you for your patience. Your profile will be live soon.',
                                    icon: 'success',
                                    showConfirmButton: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    }
                                });

                                // Redirect after a few seconds
                                setTimeout(function() {
                                    window.location.href = 'https://clinomart.sftslnspanel.com/';
                                }, 3000); // Redirect after 3 seconds
                            } else {
                                Swal.fire('Error', 'There was an issue approving your profile. Please try again.', 'error');
                            }
                        }
                    });
                }
            });
        });


        // Reject Button Click Event
        $('#reject-btn').click(function() {
            Swal.fire({
                title: 'Reason for rejection',
                input: 'select',
                inputOptions: {
                    'Not interested': 'Not interested',
                    'Already listed': 'Already listed',
                    'Misinformation': 'Misinformation'
                },
                inputPlaceholder: 'Choose a reason',
                showCancelButton: true,
                confirmButtonText: 'Submit',
                cancelButtonText: 'Cancel',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Please select a reason!';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading Swal before AJAX request
                    Swal.fire({
                        title: 'Processing...',
                        text: 'Please wait while we process your request.',
                        icon: 'info',
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    let reason = result.value;
                    $.ajax({
                        url: 'sendFakeReject.php', // Temporary PHP endpoint for rejection
                        type: 'POST',
                        data: {
                            action: 'reject',
                            reason: reason,
                            name: 'Dr. Ruby Perrin'
                        },
                        success: function(response) {
                            if (response.success) {
                                if (reason === 'Misinformation') {
                                    Swal.fire({
                                        title: 'Disclaimer',
                                        text: 'You can edit your details. If you do not want to edit, click "I don\'t want to edit".',
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonText: 'Edit Details',
                                        cancelButtonText: 'I don\'t want to edit'
                                    }).then((response) => {
                                        if (response.isConfirmed) {
                                            $('#edit-details-btn').show();
                                            $('#edit-disclaimer').show();
                                        } else {
                                            // If "I don\'t want to edit" is clicked, continue with rejection
                                            $.ajax({
                                                url: 'sendFakeReject.php', // Send rejection again for "I don't want to edit"
                                                type: 'POST',
                                                data: {
                                                    action: 'reject',
                                                    reason: 'Misinformation',
                                                    name: 'Dr. Ruby Perrin'
                                                },
                                                success: function(rejectionResponse) {
                                                    if (rejectionResponse.success) {
                                                        Swal.fire({
                                                            title: 'Profile Rejected',
                                                            text: 'Your profile will not go live with Clinomart.',
                                                            icon: 'error'
                                                        });
                                                        window.location.href = 'https://clinomart.sftslnspanel.com/';
                                                    } else {
                                                        Swal.fire('Error', 'There was an issue rejecting your profile. Please try again.', 'error');
                                                    }
                                                }
                                            });
                                        }
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Profile Rejected',
                                        text: 'Your profile will not go live with Clinomart.',
                                        icon: 'error'
                                    });
                                    window.location.href = 'https://clinomart.sftslnspanel.com/';
                                }
                            } else {
                                Swal.fire('Error', 'There was an issue rejecting your profile. Please try again.', 'error');
                            }
                        }
                    });
                }
            });
        });


        // Save details button click event
        $('#save-details-btn').click(function() {
            // Simulate saving process
            Swal.fire({
                title: 'Details Saved',
                text: 'Details are saved successfully! You can approve to send the edit request and go live with Clinomart.',
                icon: 'success',
                confirmButtonText: 'OK'
            });

            // After saving, disable all fields and revert buttons back
            $('input, select, textarea').prop('disabled', true);
            $('#save-details-btn').hide();
            $('#edit-details-btn').show();
        });
    });
</script>