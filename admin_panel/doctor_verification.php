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
    <link rel="stylesheet"
        href="<?php echo $base_url; ?>assets/plugins/bootstrap-tagsinput/css/bootstrap-tagsinput.css">

    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/dropzone/dropzone.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style2.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/datatables/datatables.min.css">
    <!-- toastr -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>toastr/toastr.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/themes/base/jquery-ui.css"
        type="text/css" media="all" />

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
        <div class="modal fade" id="verificationModal" tabindex="-1" aria-labelledby="verificationModalLabel"
            aria-hidden="true">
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
                        <p class="mt-3">You will be redirected to the homepage in <span id="countdown">3</span> seconds.</p>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>


    <div class="content container-fluid">

        <div class="page-header">
            <div class="row align-items-center">
                <!-- Logo Section -->
                <div class="col-md-6 text-md-end ">
                    <h3 style="color: #01579E; font-weight: bold; margin-bottom: 5px;">Doctor Verification Form</h3>
                    <p style="color: #666666; font-size: 14px;">Please view the details below or you can edit or reject.
                    </p>
                </div>
                <div class="col-md-6 text-right">
                    <div class="d-flex text-right mx-3 float-right  align-items-center">
                        <img src="https://clinomart.sftslnspanel.com/clinic/logo.png" alt="Clinomart Logo"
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
                <br>
                <small class="text-dark"> (Dont put Dr. in name)</small>
            </p>
            <form id="doctorForm">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Basic Information</h4>
                        <div class="row form-row">
                            <div class="col-md-12 text-center">
                                <div class="form-group">
                                    <div class="change-avatar">
                                        <div class="profile-img">
                                            <img id="profilePreview" alt="Doctor Image"
                                                style="width: 120px; height: 120px; object-fit: cover;">
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 text-center">
                                <div class="form-group">
                                    <div class="change-avatar">

                                        <p class="text-muted" style="font-weight: bold;">Doctor ID - <span
                                                id="doctorCode"></span> </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="username">Username <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="username" required
                                        placeholder="Enter username">
                                    <div class="invalid-feedback">Username should not contain special characters.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first-name">First Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="first-name" required
                                        oninput="generateRegId()">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last-name">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="last-name" required
                                        oninput="generateRegId()">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone-number">Phone Number <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="phone-number" maxlength="10"
                                        placeholder="Enter phone number" oninput="validatePhoneOrAadhaar()">
                                    <div class="invalid-feedback">Phone number should be exactly 10 digits.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="gender">Gender</label>
                                    <select name="gender" class="form-control" id="gender">
                                        <option>Male</option>
                                        <option>Female</option>
                                        <option>Others</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="dob">Date of Birth</label>
                                    <input type="date" class="form-control" id="dob">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="aadhaar-number">Registration Number <span
                                            class="text-danger">*</span></label>
                                    <input type="text" required class="form-control" id="aadhaar-number"
                                        placeholder="Enter Registration number" oninput="validatePhoneOrAadhaar()">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Basic Information -->

                <!-- About Me -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">About Doctor <span class="text-danger">*</span></h4>
                        <div class="form-group mb-0">

                            <textarea id="bio" name="bio" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <!-- /About Me -->



                <div class="card contact-card">
                    <div class="card-body">
                        <h4 class="card-title">Contact Details</h4>
                        <div class="row form-row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="addressLine1">Address Line 1 <span class="text-danger">*</span></label>
                                    <input type="text" name="addressLine1" class="form-control" id="addressLine1"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="addressLine2">Address Line 2</label>
                                    <input type="text" name="addressLine2" class="form-control" id="addressLine2">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="city">City <span class="text-danger">*</span></label>
                                    <input type="text" name="city" class="form-control" id="city" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="state">State / Province <span class="text-danger">*</span></label>
                                    <input type="text" name="state" class="form-control" id="state" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="country">Country <span class="text-danger">*</span></label>
                                    <input type="text" name="country" class="form-control" id="country" value="India"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="postalCode">Postal Code <span class="text-danger">*</span></label>
                                    <input type="text" name="postalCode" class="form-control" id="postalCode" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Contact Details -->

                <!-- Services and Specialization -->
                <div class="card services-card">
                    <div class="card-body">
                        <h4 class="card-title">Services and Specialization</h4>
                        <div class="form-group">
                            <label for="services">Services</label>
                            <input type="text" data-role="tagsinput" class="input-tags form-control" id="services"
                                placeholder="Enter Services" value="" name="services">
                            <small class="form-text text-muted">Note: Type & Press enter to add new services</small>
                        </div>
                        <div class="form-group">
                            <label for="specialist">Specialization</label>
                            <input class="input-tags form-control" type="text" data-role="tagsinput" id="specialist"
                                placeholder="Enter Specialization" name="specialist" value="">
                            <small class="form-text text-muted">Note: Type & Press enter to add new
                                specialization</small>
                        </div>
                        <div class="form-group mb-0">
                            <label for="category">Category <span class="text-danger">*</span></label>
                            <select class="form-control" name="category" id="category" required>
                                <option value="" disabled selected>Select Category</option>
                                <option value="Homeopathy">Homeopathy</option>
                                <option value="Allopathy">Allopathy</option>
                                <option value="Ayurveda">Ayurveda</option>
                            </select>
                            <small class="form-text text-muted">Note: Select the appropriate category</small>
                        </div>
                    </div>
                </div>
                <!-- /Services and Specialization -->

                <!-- Education -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Education</h4>
                        <div class="education-info">

                        </div>
                        <div class="add-more">
                            <a href="javascript:void(0);" class="add-education"><i class="fa fa-plus-circle"></i> Add
                                More</a>
                        </div>
                    </div>
                </div>
                <!-- /Education -->

                <!-- Experience -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Experience</h4>
                        <div class="experience-info">

                        </div>
                        <div class="add-more">
                            <a href="javascript:void(0);" class="add-experience"><i class="fa fa-plus-circle"></i> Add
                                More</a>
                        </div>
                    </div>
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
                    <button type="button" class="btn btn-warning text-white submit-btn mb-3" id="save-details-btn"
                        style="display:none;">
                        <i class="fa fa-save"></i> Save Details
                    </button>
                </div>

            </form>


        </div>








    </div>
</body>

<script src="<?php echo $base_url; ?>assets/js/jquery-3.2.1.min.js"></script>
<script src="<?php echo $base_url; ?>assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo $base_url; ?>assets/plugins/datatables/datatables.min.js"></script>
<!-- Bootstrap Core JS -->
<script src="<?php echo $base_url; ?>assets/js/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"
    integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6"
    crossorigin="anonymous"></script>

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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
<script src="https://cdn.tiny.cloud/1/hrwjbctjyqabcbkyjn5vpdxg5ssfacuass8i3pf1ussse12h/tinymce/5/tinymce.min.js"
    referrerpolicy="origin"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
<script src="<?php echo $base_url; ?>toastr.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Auto-trigger the modal on page load
        var modal = new bootstrap.Modal(document.getElementById('verificationModal'));
        modal.show();

        // Countdown and redirect
        let countdownElement = document.getElementById('countdown');
        let countdown = 3; // Countdown in seconds
        let baseUrl = "<?= $base_url; ?>";

        let interval = setInterval(() => {
            countdown--;
            countdownElement.textContent = countdown;

            if (countdown <= 0) {
                clearInterval(interval);
                window.location.href = 'https://clinomart.sftslnspanel.com';
            }
        }, 1000);
    });

    $(document).ready(function() {


        // Event listener for the "Edit Details" button
        $("#edit-details-btn").on("click", function() {
            toggleFields(true); // Enable all fields
            $(this).hide(); // Hide the "Edit Details" button
            $("#save-details-btn").show(); // Show the "Save Details" button
        });

        // Event listener for the "Save Details" button
        $("#save-details-btn").on("click", function() {
            if (!validateForm()) {
                Swal.fire({
                    title: 'Error',
                    text: 'Please fill out all required fields.',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                });
                return;
            }
            toggleFields(false); // Disable all fields
            $(this).hide(); // Hide the "Save Details" button
            $("#edit-details-btn").show(); // Show the "Edit Details" button
            submitForm();
        });

        // Form validation
        function validateForm() {
            let isValid = true;

            // Validate fields with the `required` attribute
            $('#doctorForm [required]').each(function() {
                if ($(this).val() === null || $(this).val().trim() === '') {
                    $(this).addClass('is-invalid'); // Add Bootstrap invalid class
                    isValid = false;
                } else {
                    $(this).removeClass('is-invalid'); // Remove invalid class
                }
            });

            return isValid;
        }

        // Forward Profile Button Click Event
        function submitForm() {
            // Validate form
            const isFormValid = validateForm();
            if (!isFormValid) {
                Swal.fire({
                    title: 'Error',
                    text: 'Please fill out all required fields.',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                });
                return;
            }

            // Prepare FormData
            const formData = new FormData();
            formData.append('username', $('#username').val());
            formData.append('email', $('input[type="email"]').val());
            formData.append('firstName', $('#first-name').val());
            formData.append('lastName', $('#last-name').val());
            formData.append('phoneNumber', $('#phone-number').val());
            formData.append('gender', $('select[name="gender"]').val());
            formData.append('dob', $('input[type="date"]').val());
            formData.append('regNumber', $('#aadhaar-number').val());
            formData.append('bio', tinymce.get('bio').getContent());
            formData.append('addressLine1', $('input[name="addressLine1"]').val());
            formData.append('addressLine2', $('input[name="addressLine2"]').val());
            formData.append('city', $('input[name="city"]').val());
            formData.append('state', $('input[name="state"]').val());
            formData.append('country', $('input[name="country"]').val());
            formData.append('postalCode', $('input[name="postalCode"]').val());
            formData.append('services', $('#services').val());
            formData.append('specialist', $('#specialist').val());
            formData.append('category', $('#category').val());
            formData.append('education', JSON.stringify(getEducationData()));
            formData.append('experience', JSON.stringify(getExperienceData()));
            formData.append('doctorCode', $('#doctorCode').text());

            // Confirmation prompt
            Swal.fire({
                title: 'Are you sure?',
                text: 'You want to edit changes to this doctor?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, edit it!',
                cancelButtonText: 'Cancel',
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Editing...',
                        text: 'Please wait while we update the doctor profile.',
                        icon: 'info',
                        showConfirmButton: false,
                        didOpen: () => {
                            // Perform the AJAX request when Swal is fully rendered
                            $.ajax({
                                url: 'doctor/inc/updateDoctorProfile.php',
                                type: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function(data) {

                                    Swal.close();

                                    if (data.status === 'success') {
                                        Swal.fire(
                                            'Edited!',
                                            data.message,
                                            'success'
                                        ).then(() => {
                                            // location.reload();
                                        });
                                    } else {
                                        Swal.fire(
                                            'Error',
                                            data.message || 'There was an error updating the profile.',
                                            'error'
                                        );
                                    }
                                },
                                error: function() {
                                    Swal.close(); // Close the loading modal
                                    Swal.fire(
                                        'Error',
                                        'Unable to update the profile. Please try again later.',
                                        'error'
                                    );
                                }
                            });
                        },
                        allowOutsideClick: false // Prevent closing the modal by clicking outside
                    });

                }
            });
        }


        // Function to gather education data
        function getEducationData() {
            let educationData = [];
            let isValid = true;

            $('.education-cont').each(function(index) {
                const degree = $(this).find('input[name="degree"]').val();
                const college = $(this).find('input[name="college"]').val();
                const year = $(this).find('input[name="year"]').val();

                if (degree && college && year) {
                    educationData.push({
                        degree,
                        college,
                        year
                    });
                } else if (index !== 0) {
                    isValid = false;
                }
            });

            if (!isValid) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Please fill all education rows or remove incomplete rows.',
                    confirmButtonText: 'Okay',
                });
            }

            return educationData;
        }

        // Function to gather experience data
        function getExperienceData() {
            let experienceData = [];
            let isValid = true;

            $('.experience-cont').each(function(index) {
                const hospital = $(this).find('input[name="hospital"]').val();
                const from = $(this).find('input[name="from"]').val();
                const to = $(this).find('input[name="to"]').val();
                const designation = $(this).find('input[name="designation"]').val();

                if (hospital && from && to && designation) {
                    experienceData.push({
                        hospital,
                        from,
                        to,
                        designation
                    });
                } else if (index !== 0) {
                    isValid = false;
                }
            });

            if (!isValid) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Please fill all experience rows or remove incomplete rows.',
                    confirmButtonText: 'Okay',
                });
            }

            return experienceData;
        }
        // Function to enable or disable fields
        function toggleFields(enable) {
            const isReadOnly = !enable;
            $('#username').prop('readonly', isReadOnly);
            $('#email').prop('readonly', isReadOnly);
            $('#first-name').prop('readonly', isReadOnly);
            $('#last-name').prop('readonly', isReadOnly);
            $('#phone-number').prop('readonly', isReadOnly);
            $('select[name="gender"]').prop('disabled', isReadOnly);
            $('input[name="dob"]').prop('readonly', isReadOnly);
            $('#aadhaar-number').prop('readonly', isReadOnly);
            tinymce.activeEditor.setMode(enable ? 'design' : 'readonly'); // Enable/disable TinyMCE editor
            $('input[name="addressLine1"]').prop('readonly', isReadOnly);
            $('input[name="addressLine2"]').prop('readonly', isReadOnly);
            $('input[name="city"]').prop('readonly', isReadOnly);
            $('input[name="state"]').prop('readonly', isReadOnly);
            $('input[name="country"]').prop('readonly', isReadOnly);
            $('input[name="postalCode"]').prop('readonly', isReadOnly);
            $('#services').tagsinput(enable ? 'enable' : 'disable'); // Enable/disable tagsinput for services
            $('#specialist').tagsinput(enable ? 'enable' : 'disable'); // Enable/disable tagsinput for specialist
            $('#category').prop('disabled', isReadOnly);
            $('#education').prop('readonly', isReadOnly);
            $('#experience').prop('readonly', isReadOnly);

            // Handle dynamically added rows (education and experience)
            $(".education-info input, .experience-info input").each(function() {
                $(this).prop('readonly', isReadOnly);
            });
            $(".education-info .trash, .experience-info .trash").toggle(enable); // Show/hide trash icons for editing rows
        }


        function fetchDoc() {
            var doctorId = '<?php echo $decodedId; ?>';

            // Clear the fields before populating with new data
            $('#profilePreview').attr('src', ''); // Clear the profile image
            $('#doctorCode').text('');
            $('#username').val('');
            $('#email').val('');
            $('#first-name').val('');
            $('#last-name').val('');
            $('#phone-number').val('');
            $('select[name="gender"]').val(''); // Clear gender selection
            $('input[name="dob"]').val('');
            $('#aadhaar-number').val('');
            // $('#bio').val('');
            $('input[name="addressLine1"]').val('');
            $('input[name="addressLine2"]').val('');
            $('input[name="city"]').val('');
            $('input[name="state"]').val('');
            $('input[name="country"]').val('');
            $('input[name="postalCode"]').val('');
            $('#services').tagsinput('removeAll'); // Clear the tagsinput for services
            $('#specialist').tagsinput('removeAll'); // Clear the tagsinput for specialist
            $('#category').val('');
            $('#education').val('');
            $('#experience').val('');

            // Send the doctor ID via Ajax to fetch detailed information
            $.ajax({
                url: 'doctor/inc/fetchDocDetails.php',
                type: 'GET',
                data: {
                    doctor_id: doctorId
                },
                success: function(response) {
                    // Parse the response (JSON data)
                    var doctorData = JSON.parse(response);

                    if (doctorData.error) {
                        alert(doctorData.error); // Show an error if the doctor is not found
                    } else {
                        // Populate the modal with the doctor's data
                        var userType = 'doctor'; // Fetch user type
                        var doctorStatus = doctorData.status;
                        if (userType === 'executive' && doctorStatus !== 'rejected') {
                            $('#edit-details-btn').prop('disabled', true);

                        } else {
                            $('#edit-details-btn').prop('disabled', false);
                        }
                        if (userType === 'executive' && doctorStatus == 'rejected') {
                            $('#resubmit-btn').show();

                        }
                        var doctorImg = doctorData.doctorImg;
                        var imageUrl = doctorImg && doctorImg.trim() !== "" ?
                            './doctor/inc/' + doctorImg :
                            'https://img.freepik.com/premium-vector/microbiologist-vector-character-illustration-flat-style_1033579-58239.jpg?ga=GA1.1.2046630838.1734788459&semt=ais_hybrid';

                        // Ensure the path is correct (Check if image is inside "images/")
                        if (!doctorImg.includes('images/')) {
                            imageUrl = './inc/images/' + doctorImg; // Adjust the path here if needed
                        }

                        // Update the profile image source
                        $('#profilePreview').attr('src', imageUrl);

                        // Map fields to the respective input fields
                        $('#doctorCode').text(doctorData.doctorCode || 'Not Available');
                        $('#username').val(doctorData.username || '');
                        $('#email').val(doctorData.email || '');
                        $('#first-name').val(doctorData.firstName || '');
                        $('#last-name').val(doctorData.lastName || '');
                        $('#phone-number').val(doctorData.phoneNumber || '');
                        $('select[name="gender"]').val(doctorData.gender || 'Male');
                        $('#dob').val(doctorData.dob || ''); // Set dob value (correct way)
                        $('#aadhaar-number').val(doctorData.regNumber || ''); // Aadhaar number is regNumber

                        // tinymce.get('bio').setContent(doctorData.bio || ''); // Set the bio content as HTML

                        tinymce.init({
                            selector: "#bio",
                            plugins: 'advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker',
                            toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link | print preview media fullpage | forecolor backcolor emoticons',
                            autoresize_bottom_margin: 16,
                            min_height: 400,
                            menubar: false,
                            setup: function(editor) {
                                editor.on('init', function(e) {
                                    //this gets executed AFTER TinyMCE is fully initialized
                                    editor.setContent(doctorData.bio || '');
                                });
                            }
                        });
                        $('input[name="addressLine1"]').val(doctorData.addressLine1 || '');
                        $('input[name="addressLine2"]').val(doctorData.addressLine2 || '');
                        $('input[name="city"]').val(doctorData.city || '');
                        $('input[name="state"]').val(doctorData.state || '');
                        $('input[name="country"]').val(doctorData.country || 'India');
                        $('input[name="postalCode"]').val(doctorData.postalCode || '');
                        var services = doctorData.services ? doctorData.services.split(',') : [];
                        services.forEach(function(service) {
                            $('#services').tagsinput('add', service.trim()); // Add each service tag
                        });

                        var specialists = doctorData.specialist ? doctorData.specialist.split(',') : [];
                        specialists.forEach(function(specialty) {
                            $('#specialist').tagsinput('add', specialty.trim()); // Add each tag
                        });

                        $('#category').val(doctorData.category || '');
                        if (doctorData.education && doctorData.education !== '[]') {
                            var educationData = JSON.parse(doctorData.education);
                            educationData.forEach(function(item, index) {
                                // Add education row dynamically
                                var educationContent = '<div class="row form-row education-cont">' +
                                    '<div class="col-12 col-md-10 col-lg-11">' +
                                    '<div class="row form-row">' +
                                    '<div class="col-12 col-md-6 col-lg-4">' +
                                    '<div class="form-group">' +
                                    '<label>Degree</label>' +
                                    '<input type="text" name="degree" class="form-control" value="' + item.degree + '">' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="col-12 col-md-6 col-lg-4">' +
                                    '<div class="form-group">' +
                                    '<label>College/Institute</label>' +
                                    '<input type="text" name="college" class="form-control" value="' + item.college + '">' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="col-12 col-md-6 col-lg-4">' +
                                    '<div class="form-group">' +
                                    '<label>Year of Completion</label>' +
                                    '<input type="text" name="year" class="form-control" value="' + item.year + '">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="col-12 col-md-2 col-lg-1"><label class="d-md-block d-sm-none d-none">&nbsp;</label><a href="#" class="btn btn-danger trash"><i class="far fa-trash-alt"></i></a></div>' +
                                    '</div>';
                                $(".education-info").append(educationContent);
                            });
                        }

                        // Auto-fill experience data
                        if (doctorData.experience && doctorData.experience !== '[]') {
                            var experienceData = JSON.parse(doctorData.experience);
                            experienceData.forEach(function(item, index) {
                                // Add experience row dynamically
                                var experienceContent = '<div class="row form-row experience-cont">' +
                                    '<div class="col-12 col-md-10 col-lg-11">' +
                                    '<div class="row form-row">' +
                                    '<div class="col-12 col-md-6 col-lg-4">' +
                                    '<div class="form-group">' +
                                    '<label>Hospital Name</label>' +
                                    '<input type="text" name="hospital" class="form-control" value="' + item.hospital + '">' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="col-12 col-md-6 col-lg-4">' +
                                    '<div class="form-group">' +
                                    '<label>From</label>' +
                                    '<input type="text" name="from" class="form-control" value="' + item.from + '">' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="col-12 col-md-6 col-lg-4">' +
                                    '<div class="form-group">' +
                                    '<label>To</label>' +
                                    '<input type="text" name="to" class="form-control" value="' + item.to + '">' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="col-12 col-md-6 col-lg-4">' +
                                    '<div class="form-group">' +
                                    '<label>Designation</label>' +
                                    '<input type="text" name="designation" class="form-control" value="' + item.designation + '">' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '</div>' +
                                    '<div class="col-12 col-md-2 col-lg-1"><label class="d-md-block d-sm-none d-none">&nbsp;</label><a href="#" class="btn btn-danger trash"><i class="far fa-trash-alt"></i></a></div>' +
                                    '</div>';
                                $(".experience-info").append(experienceContent);
                            });
                        }
                        toggleFields(false);
                    }
                },
                error: function() {
                    alert('Error fetching doctor details!');
                }
            });
        }
        fetchDoc();

        $('#reject-btn').click(function() {
            Swal.fire({
                title: 'Reason for rejection',
                input: 'select',
                inputOptions: {
                    'Not interested': 'Not interested',
                    'Already listed': 'Already listed',
                    'Misinformation': 'Misinformation',
                    'Other': 'Other'
                },
                inputPlaceholder: 'Choose a reason',
                showCancelButton: true,
                confirmButtonText: 'Next',
                cancelButtonText: 'Cancel',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Please select a reason!';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    let selectedReason = result.value;

                    if (selectedReason === 'Other') {
                        // Prompt user to type their reason
                        Swal.fire({
                            title: 'Other Reason',
                            input: 'text',
                            inputPlaceholder: 'Type your reason (max 150 characters)',
                            inputAttributes: {
                                maxlength: 150
                            },
                            showCancelButton: true,
                            confirmButtonText: 'Submit',
                            cancelButtonText: 'Cancel',
                            inputValidator: (value) => {
                                if (!value) {
                                    return 'Please type your reason!';
                                }
                            }
                        }).then((customReasonResult) => {
                            if (customReasonResult.isConfirmed) {
                                // Process the custom reason
                                submitRejection(customReasonResult.value);
                            }
                        });
                    } else {
                        // Process the predefined reason
                        submitRejection(selectedReason);
                    }
                }
            });

            function submitRejection(reason) {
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

                // Use dynamic variables
                var name = 'Dr. ' + $('#first-name').val() + ' ' + $('#last-name').val();

                var email = $('#email').val();
                let decodedId = '<?php echo $decodedId; ?>'; // Replace with your decoded ID logic
                // AJAX request
                $.ajax({
                    url: 'sendFakeReject.php',
                    type: 'POST',
                    data: {
                        action: 'reject',
                        reason: reason,
                        name: name,
                        id: decodedId,
                        email: email
                    },
                    success: function(response) {
                        Swal.close(); // Close loading modal
                        response = JSON.parse(response);
                        if (response.success) {

                            Swal.fire({
                                title: 'Profile Rejected',
                                text: 'Your profile will not go live with Clinomart.',
                                icon: 'success'
                            }).then(() => {
                                window.location.href = 'https://clinomart.sftslnspanel.com/';
                            });

                        } else {
                            Swal.fire('Error', 'There was an issue rejecting your profile. Please try again.', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Unable to process your request. Please try again.', 'error');
                    }
                });
            }
        });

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
                    var name = 'Dr. ' + $('#first-name').val() + ' ' + $('#last-name').val();
                    var email = $('#email').val();
                    var decodedId = '<?php echo $decodedId; ?>'; // Replace with your dynamic decoded ID logic
                    var doctorCode = $('#doctorCode').text(); // Get Doctor ID
                    var username = $('#username').val(); // Get Username

                    Swal.fire({
                        title: 'Sending Approval Request...',
                        text: 'Your profile is being approved. Please wait.',
                        icon: 'info',
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: 'sendFakeApproval.php',
                        type: 'POST',
                        data: {
                            action: 'approve',
                            name: name,
                            decodedId: decodedId,
                            email: email,
                            doctorCode: doctorCode, // Send Doctor ID
                            username: username // Send Username
                        },
                        success: function(response) {
                            response = JSON.parse(response);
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

                                setTimeout(function() {
                                    window.location.href = 'https://clinomart.com/admin_panel/clinic/signin-clinic.php';
                                }, 3000);
                            } else {
                                Swal.fire('Error', 'There was an issue approving your profile. Please try again.', 'error');
                            }
                        }
                    });
                }
            });
        });


    });
</script>