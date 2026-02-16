<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
$usertype = $_SESSION["inv_usertype"];
if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
    header("Location: ../dashboard-executive.php");
    exit();
}
$userId = $_SESSION["inv_executiveId"];
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
<style>
    .calendar {
        margin: 20px 0;
    }

    .calendar th,
    .calendar td {
        width: 150px;
        padding: 10px;
        text-align: center;
        vertical-align: middle;
    }

    .calendar th {
        background-color: #f8f9fa;
    }

    .calendar td {
        height: 100px;
        border: 1px solid #dee2e6;
    }

    .calendar .today {
        background-color: #d4edda;
    }

    .calendar td:hover {
        background-color: #e2e6ea;
        cursor: pointer;
    }

    .calendar-nav {
        margin-bottom: 10px;
        text-align: center;
    }

    /* Style for selected dates */
    .selected-date {
        background-color: #007bff;
        color: white;
    }
</style>
<style>
    .img-thumbnail {
        max-width: 70%;
        margin: 10px;
    }

    .toggle-off {
        background: red;
        color: white;

    }
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/themes/base/jquery-ui.css"
    type="text/css" media="all" />
<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="/dashboard">
                                    <i class="fas fa-home"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="/doctors">Doctors</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Doctor Profiling</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>



        <!-- Basic Information -->
        <form id="doctorForm">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Basic Information</h4>
                    <div class="row form-row">
                        <div class="col-md-9">
                            <div class="form-group">
                                <div class="change-avatar">
                                    <div class="profile-img">
                                        <img id="profilePreview"
                                            src="https://img.freepik.com/premium-vector/microbiologist-vector-character-illustration-flat-style_1033579-58239.jpg?ga=GA1.1.2046630838.1734788459&semt=ais_hybrid"
                                            alt="Doctor Image" style="width: 120px; height: 120px; object-fit: cover;">
                                    </div>
                                    <div class="upload-img">
                                        <small id="reg-id" class="text-muted" style="font-weight: bold;">Reg ID will be
                                            generated automatically</small>

                                        <div class="change-photo-btn mt-2">
                                            <span><i class="fa fa-upload"></i> Upload Photo</span>
                                            <input type="file" class="upload" id="uploadPhoto"
                                                accept="image/jpeg, image/png, image/gif" required>
                                        </div>

                                        <small class="form-text text-muted">Allowed JPG, GIF, or PNG. Max size of
                                            2MB</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="">Live Consult</label>
                            <div class="ml-2">
                                <input type="checkbox" name="liveConsult" id="liveConsult" data-toggle="toggle"
                                    data-on="On" data-off="Off">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="username" required
                                    placeholder="Enter username" oninput="validateUsername()">
                                <div class="invalid-feedback">Username should not contain special characters.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" required id="first-name"
                                    oninput="generateRegId()">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" required id="last-name"
                                    oninput="generateRegId()">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Phone Number <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" required id="phone-number" maxlength="10"
                                    placeholder="Enter phone number" oninput="validatePhoneOrAadhaar()">
                                <div class="invalid-feedback">Phone number should be exactly 10 digits.</div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>WhatsApp Number <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" required id="whatsapp-number" maxlength="10"
                                    placeholder="Enter whatsapp number" oninput="validatePhoneOrAadhaar()">
                                <div class="invalid-feedback">WhatsApp number should be exactly 10 digits.</div>
                            </div>
                        </div>


                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Gender</label>
                                <select name="gender" class="form-control ">

                                    <option>Male</option>
                                    <option>Female</option>
                                    <option>Others</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-0">
                                <label>Date of Birth</label>
                                <input type="date" class="form-control datetimepicker">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Registration Number <span class="text-danger">*</span></label>
                                <input type="text" required class="form-control" id="aadhaar-number" maxlength="12"
                                    placeholder="Enter Registration number" oninput="validatePhoneOrAadhaar()">
                                <!-- <div class="invalid-feedback">Aadhaar number should be exactly 12 digits.</div> -->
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



            <!-- Contact Details -->
            <div class="card contact-card">
                <div class="card-body">
                    <h4 class="card-title">Contact Details </h4>
                    <div class="row form-row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Address Line 1 <span class="text-danger">*</span></label>
                                <input type="text" name="addressLine1" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Address Line 2</label>
                                <input type="text" name="addressLine2" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">City <span class="text-danger">*</span></label>
                                <input type="text" name="city" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">State / Province <span class="text-danger">*</span></label>
                                <input type="text" name="state" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Country <span class="text-danger">*</span></label>
                                <input type="text" name="country" class="form-control" value="India" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Postal Code <span class="text-danger">*</span></label>
                                <input type="text" name="postalCode" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Contact Details -->

            <!-- Pricing -->

            <!-- /Pricing -->

            <!-- Services and Specialization -->
            <div class="card services-card">
                <div class="card-body">
                    <h4 class="card-title">Services and Specialization</h4>
                    <div class="form-group">
                        <label>Services</label>
                        <input type="text" data-role="tagsinput" class="input-tags form-control"
                            placeholder="Enter Services" value="Tooth cleaning " name="services" id="services">
                        <small class="form-text text-muted">Note : Type & Press enter to add new services</small>
                    </div>
                    <div class="form-group">
                        <label>Specialization</label>
                        <input class="input-tags form-control" type="text" data-role="tagsinput"
                            placeholder="Enter Specialization" name="specialist" value="Children Care,Dental Care"
                            id="specialist">
                        <small class="form-text text-muted">Note : Type & Press enter to add new specialization</small>
                    </div>
                    <div class="form-group mb-0">
                        <label>Category <span class="text-danger">*</span></label>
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
                        <div class="row form-row education-cont">
                            <div class="col-12 col-md-10 col-lg-11">
                                <div class="row form-row">
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>Degree</label>
                                            <input type="text" name="degree" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>College/Institute</label>
                                            <input type="text" name="college" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>Year of Completion</label>
                                            <input type="text" name="year" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
                        <div class="row form-row experience-cont">
                            <div class="col-12 col-md-10 col-lg-11">
                                <div class="row form-row">
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>Hospital Name</label>
                                            <input type="text" name="hospital" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>From</label>
                                            <input type="text" name="from" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>To</label>
                                            <input type="text" name="to" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="form-group">
                                            <label>Designation</label>
                                            <input type="text" name="designation" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="add-more">
                        <a href="javascript:void(0);" class="add-experience"><i class="fa fa-plus-circle"></i> Add
                            More</a>
                    </div>
                </div>
            </div>
            <!-- /Experience -->



            <div class="submit-section submit-btn-bottom">
                <!-- <button type="submit" class="btn btn-primary submit-btn mb-3">
                    <i class="fas fa-file-alt"></i> Draft
                </button> -->
                <button type="submit" class="btn btn-success submit-btn mb-3" id="forward-profile">
                    <i class="fas fa-share"></i> Forward Profile
                </button>
            </div>
        </form>
        <div class="modal fade" id="doctorModal" tabindex="-1" role="dialog" aria-labelledby="doctorModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="doctorModalLabel">Matched Doctors</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">

                        </div>

                        <!-- Create New Profile Button -->
                        <div class="text-center mt-4">
                            <a href="#" class="nav-link" data-dismiss="modal">Create New Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <?php
        include('../footer.php');
        ?>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
        <script src="https://cdn.tiny.cloud/1/hrwjbctjyqabcbkyjn5vpdxg5ssfacuass8i3pf1ussse12h/tinymce/5/tinymce.min.js"
            referrerpolicy="origin"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
        <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
        <script src='src/jquery-customselect.js'></script>

        <link href='src/jquery-customselect.css' rel='stylesheet' />

        <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/themes/smoothness/jquery-ui.min.css"
            rel="stylesheet" type="text/css" />

        <script type="text/javascript">
            $(document).ready(function() {
                function checkDuplicate(field, value) {
                    if (value.length > 3) {
                        $.ajax({
                            url: 'inc/checkDuplicate.php',
                            type: 'POST',
                            data: {
                                field: field,
                                value: value
                            },
                            dataType: 'json',
                            success: function(response) {
                                if (response.exists) {
                                    $('#' + field).addClass('is-invalid');
                                    $('#' + field).next('.invalid-feedback').text(response.message).show();
                                    $('#forward-profile').prop('disabled', true); // Disable button

                                    // Populate and open modal with matched doctors
                                    populateDoctorsModal(response.rows);
                                    $('#doctorModal').modal('show');
                                } else {
                                    $('#' + field).removeClass('is-invalid');
                                    $('#' + field).next('.invalid-feedback').hide();
                                    checkFormValidity(); // Re-enable if no duplicates
                                }
                            }
                        });
                    }
                }

                function checkFormValidity() {
                    const phoneValid = !$('#phone-number').hasClass('is-invalid');
                    const aadhaarValid = !$('#aadhaar-number').hasClass('is-invalid');
                    const whatsappValid = !$('#whatsapp-number').hasClass('is-invalid');

                    // Enable button if phone OR Aadhaar is valid, and WhatsApp is valid (if provided)
                    if ((phoneValid || aadhaarValid) && whatsappValid) {
                        $('#forward-profile').prop('disabled', false); // Enable button
                    } else {
                        $('#forward-profile').prop('disabled', true); // Disable button
                    }
                }

                function populateDoctorsModal(doctors) {
                    let modalBody = $('#doctorModal .row');
                    modalBody.empty(); // Clear existing content

                    if (doctors.length > 0) {
                        doctors.forEach(function(doctor) {
                            let doctorCard = `
    <div class="col-md-6 col-lg-6 col-xl-6">
        <div class="card widget-profile pat-widget-profile">
            <div class="card-body">
                <div class="pro-widget-content">
                    <div class="profile-info-widget">
                        <a href="#" class="booking-doc-img">
                            <img src="inc/${doctor.doctorImg}" alt="Doctor Image">
                        </a>
                        <div class="profile-det-info">
                            <h3><a href="#">${doctor.name}</a></h3>
                            <div class="patient-details">
                                <h5><b>Doctor ID:</b> ${doctor.doctorCode}</h5>
                                <h5 class="mb-0"><i class="fas fa-user-md"></i> Gender: ${doctor.gender}</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row row-sm text-center">
                    <div class="col-12">
                        <a href="../../clinic/doctor-profile.php?dl=${btoa(doctor.doctorCode)}" target="_blank" style="background-color: #84C347;color:white;" class="btn view-btn" tabindex="0">View Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>`;

                            modalBody.append(doctorCard);
                        });
                    } else {
                        modalBody.append('<p class="text-center">No matching doctors found.</p>');
                    }
                }


                $('#phone-number').blur(function() {
                    checkDuplicate('phone-number', $(this).val());
                });

                $('#whatsapp-number').blur(function() {
                    checkDuplicate('phone-number', $(this).val());
                });

                $('#aadhaar-number').blur(function() {
                    checkDuplicate('aadhaar-number', $(this).val());
                });
                $('#uploadPhoto').on('change', function() {
                    const file = this.files[0];

                    if (file) {
                        // Validate file size (2MB = 2 * 1024 * 1024 bytes)
                        if (file.size > 2 * 1024 * 1024) {
                            Swal.fire({
                                icon: 'error',
                                title: 'File too large',
                                text: 'File size should not exceed 2MB!',
                            });
                            $(this).val(''); // Clear the input
                            return;
                        }

                        // Validate file type
                        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                        if (!allowedTypes.includes(file.type)) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Invalid file type',
                                text: 'Only JPG, PNG, or GIF files are allowed!',
                            });
                            $(this).val(''); // Clear the input
                            return;
                        }

                        // Show preview
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            $('#profilePreview').attr('src', e.target.result);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            });
            $(document).ready(function() {
                // Function to validate the form


                function bindTagAutocomplete(selector, field) {
                    $(selector).autocomplete({
                        minLength: 1,
                        source: function(request, response) {
                            $.ajax({
                                url: "../inc/term_suggestions.php",
                                dataType: "json",
                                data: {
                                    field: field,
                                    term: request.term
                                },
                                success: function(data) {
                                    response(data || []);
                                },
                                error: function() {
                                    response([]);
                                }
                            });
                        },
                        select: function(event, ui) {
                            $(selector).tagsinput('add', ui.item.value);
                            return false;
                        }
                    });
                }

                // Unified suggestions while adding services/speciality
                bindTagAutocomplete('#services', 'services');
                bindTagAutocomplete('#specialist', 'specialist');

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

                    return isValid; // Return form validity
                }

                // Run validation on input or change events
                $('#doctorForm [required]').on('input change', function() {
                    validateForm(); // Validate the form on each input or change
                });

                // Handle the form submission
                $('#forward-profile').on('click', function(e) {
                    e.preventDefault(); // Prevent default form submission

                    // Run validation
                    const isFormValid = validateForm();

                    if (!isFormValid) {
                        // If form is not valid, show Swal error message
                        Swal.fire({
                            title: 'Error',
                            text: 'Please fill out all required fields.',
                            icon: 'error',
                            confirmButtonColor: '#d33',
                        });
                    } else {
                        // Create an object with all the form data
                        const formData = new FormData();

                        // Append the regular form data
                        formData.append('username', $('#username').val());
                        formData.append('email', $('input[type="email"]').val());
                        formData.append('firstName', $('#first-name').val());
                        formData.append('lastName', $('#last-name').val());
                        formData.append('phoneNumber', $('#phone-number').val());
                        formData.append('whatsappNumber', $('#whatsapp-number').val());
                        formData.append('gender', $('select[name="gender"]').val());
                        formData.append('dob', $('input[type="date"]').val());
                        formData.append('regNumber', $('#aadhaar-number').val());
                        formData.append('bio', tinymce.get('bio').getContent()); // Get TinyMCE content
                        formData.append('addressLine1', $('input[name="addressLine1"]').val());
                        formData.append('addressLine2', $('input[name="addressLine2"]').val());
                        formData.append('city', $('input[name="city"]').val());
                        formData.append('state', $('input[name="state"]').val());
                        formData.append('country', $('input[name="country"]').val());
                        formData.append('postalCode', $('input[name="postalCode"]').val());
                        formData.append('services', $('#services').val()); // assuming it's a tagsinput field
                        formData.append('specialist', $('#specialist').val()); // assuming it's a tagsinput field
                        formData.append('category', $('#category').val());
                        formData.append('education', JSON.stringify(getEducationData())); // Convert to JSON string
                        formData.append('experience', JSON.stringify(getExperienceData()));
                        formData.append('doctorCode', $('#reg-id').text());
                        // If an image file is selected, append it
                        const imageFile = $('#uploadPhoto')[0].files[0];
                        if (imageFile) {
                            formData.append('doctorImg', imageFile);
                        }

                        Swal.fire({
                            title: 'Are you sure?',
                            text: 'You want to forward this profile?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#28a745',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, forward it!',
                            cancelButtonText: 'Cancel',
                        }).then((result) => {
                            if (result.isConfirmed) {

                                Swal.fire({
                                    title: 'Forwarding...',
                                    text: 'Please wait while we forward the doctor profile.',
                                    icon: 'info',
                                    allowOutsideClick: false,
                                    showConfirmButton: false,
                                    didOpen: () => {
                                        Swal.showLoading();

                                        $.ajax({
                                            url: 'inc/addDoctorProfile.php',
                                            type: 'POST',
                                            data: formData,
                                            processData: false,
                                            contentType: false,
                                            success: function(response) {
                                                Swal.close(); // close loading

                                                try {
                                                    const data = JSON.parse(response);

                                                    if (data.status === 'success') {
                                                        Swal.fire(
                                                            'Submitted!',
                                                            'Doctor profile has been submitted. Once approved by admin and verified by doctor, it will be live.',
                                                            'success'
                                                        ).then(() => {
                                                            location.reload();
                                                        });
                                                    } else {
                                                        Swal.fire(
                                                            'Error',
                                                            data.message || 'There was an error submitting the profile. Please try again later.',
                                                            'error'
                                                        );
                                                    }
                                                } catch (e) {
                                                    Swal.fire(
                                                        'Error',
                                                        'There was an error processing the response. Please try again later.',
                                                        'error'
                                                    );
                                                }
                                            },
                                            error: function() {
                                                Swal.close();
                                                Swal.fire(
                                                    'Error',
                                                    'There was an error submitting the profile. Please try again later.',
                                                    'error'
                                                );
                                            }
                                        });
                                    }
                                });

                            }
                        });

                    }
                });


                validateForm();

                // Function to gather education data
                // Function to gather education data with validation
                function getEducationData() {
                    let educationData = [];
                    let isValid = true; // Flag to track if all rows are valid

                    $('.education-cont').each(function(index) {
                        const degree = $(this).find('input[name="degree"]').val();
                        const college = $(this).find('input[name="college"]').val();
                        const year = $(this).find('input[name="year"]').val();

                        // Skip the first row (index 0) from validation
                        if (index === 0) {
                            // If the first row has any value, ensure all fields are filled
                            if ((degree || college || year) && !(degree && college && year)) {
                                isValid = false; // If any field is filled, all fields must be filled
                            } else if (degree && college && year) {
                                educationData.push({
                                    degree,
                                    college,
                                    year
                                });
                            }
                        } else {
                            // For all other rows, perform normal validation
                            if (degree && college && year) {
                                educationData.push({
                                    degree,
                                    college,
                                    year
                                });
                            } else {
                                isValid = false; // If any field is empty, set isValid to false
                            }
                        }
                    });

                    // If not valid, show the Swal alert
                    if (!isValid) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Please fill up all education rows or remove empty ones.',
                            confirmButtonText: 'Okay'
                        });
                    }

                    return educationData;
                }

                function getExperienceData() {
                    let experienceData = [];
                    let isValid = true; // Flag to track if all rows are valid

                    $('.experience-cont').each(function(index) {
                        const hospital = $(this).find('input[name="hospital"]').val();
                        const from = $(this).find('input[name="from"]').val();
                        const to = $(this).find('input[name="to"]').val();
                        const designation = $(this).find('input[name="designation"]').val();

                        // Skip the first row (index 0) from validation
                        if (index === 0) {
                            // If the first row has any value, ensure all fields are filled
                            if ((hospital || from || to || designation) && !(hospital && from && to && designation)) {
                                isValid = false; // If any field is filled, all fields must be filled
                            } else if (hospital && from && to && designation) {
                                experienceData.push({
                                    hospital,
                                    from,
                                    to,
                                    designation
                                });
                            }
                        } else {
                            // For all other rows, perform normal validation
                            if (hospital && from && to && designation) {
                                experienceData.push({
                                    hospital,
                                    from,
                                    to,
                                    designation
                                });
                            } else {
                                isValid = false; // If any field is empty, set isValid to false
                            }
                        }
                    });

                    // If not valid, show the Swal alert
                    if (!isValid) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Please fill up all experience rows or remove empty ones.',
                            confirmButtonText: 'Okay'
                        });
                    }

                    return experienceData;
                }



            });

            tinymce.init({
                selector: '#bio',
                plugins: 'advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker',
                toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link | print preview media fullpage | forecolor backcolor emoticons',
                autoresize_bottom_margin: 16,
                min_height: 400,
                menubar: false,
                setup: function(editor) {
                    editor.on('change', function(e) {
                        // var content = editor.getContent();
                        // updateFooterContent('update_left_format.php', editor.getContent(), '#status');
                        // $('#leftFooterContent').html(content);
                    });

                }
            });
            // Add this CSS class to your stylesheet or inline

            $.ajax({
                url: 'inc/fetchClinic.php',
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    const selectElement = $('#clinic');

                    // Populate the dropdown with options from the server
                    data.forEach(doctor => {
                        const option = $('<option>').val(doctor.id).text(doctor.name);
                        selectElement.append(option);
                    });
                },
                error: function(error) {
                    tostr.error('Error fetching product options:', error);
                }
            });


            $(document).ready(function() {
                $('#clinic').select2({
                    placeholder: "Select clinic",
                    allowClear: true
                });
            });


            // $('#username').on('input', function() {
            //     // Get the value of the invoice number input
            //     var username = $(this).val();

            //     // Make an AJAX request to check if the invoice number exists
            //     $.ajax({
            //         url: 'inc/check_username.php', // Replace with your server-side script
            //         type: 'POST',
            //         data: {
            //             username: username
            //         },
            //         success: function(response) {
            //             try {
            //                 var jsonResponse = JSON.parse(response);

            //                 if (jsonResponse.status === 'error') {
            //                     Swal.fire({
            //                         icon: 'error',
            //                         title: 'Error',
            //                         text: 'Error checking username. Please try again.',
            //                     });
            //                 } else if (jsonResponse.exists) {
            //                     Swal.fire({
            //                         icon: 'warning',
            //                         title: 'Username Exists',
            //                         text: 'Username already exists. Please use a different one.',
            //                     });
            //                     // Clear the value of the input
            //                     $('#username').val('');
            //                 } else {
            //                     // Invoice number is unique, do nothing
            //                 }
            //             } catch (error) {
            //                 console.error('Error parsing server response', error);
            //             }
            //         },
            //         error: function() {
            //             Swal.fire({
            //                 icon: 'error',
            //                 title: 'Error',
            //                 text: 'Error checking username. Please try again.',
            //             });
            //         }
            //     });
            // });

            $('#mobile').on('blur', function() {
                // Get the value of the invoice number input
                var mobile = $(this).val();

                // Make an AJAX request to check if the invoice number exists
                $.ajax({
                    url: 'inc/check_mobile.php', // Replace with your server-side script
                    type: 'POST',
                    data: {
                        mobile: mobile
                    },
                    success: function(response) {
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
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error checking username. Please try again.',
                        });
                    }
                });
            });


            function checkCount() {
                var id = $("#userId").val();
                $.ajax({
                    type: "POST",
                    url: "inc/checkLimit.php",
                    dataType: "json",
                    data: {
                        id: id,
                    },
                    beforeSend: function() {
                        //$('#addButton').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...').prop('disabled', true);
                    },
                    success: function(response) {
                        if (response.status === "success") {
                            validateForm();
                        } else if (response.status === "reached") {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Clinic Limit Reached!',
                                confirmButtonText: 'Ok',
                                cancelButtonText: 'No'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error(error);
                    },
                    complete: function() {
                        $("#addbutton").val("Edit");
                    },
                });
            }








            function generateRegId() {
                const firstName = document.getElementById('first-name').value.trim();
                const lastName = document.getElementById('last-name').value.trim();

                const firstNamePrefix = firstName.charAt(0).toUpperCase() || 'X'; // Default to 'X' if empty
                const lastNamePrefix = lastName.charAt(0).toUpperCase() || 'X'; // Default to 'X' if empty
                const randomNum = Math.floor(1000 + Math.random() * 9000); // Generate random 4-digit number

                const regId = `CM/${firstNamePrefix}${lastNamePrefix}/${randomNum}`;
                document.getElementById('reg-id').innerText = regId || 'Reg ID will be generated automatically';
            }

            function validateUsername() {
                const username = document.getElementById('username');
                const regex = /^[a-zA-Z0-9_]*$/; // Allows letters, numbers, and underscores only

                if (!regex.test(username.value)) {
                    username.classList.add('is-invalid');
                } else {
                    username.classList.remove('is-invalid');
                }
            }

            // Validate Phone Number and Aadhaar Number
            function validatePhoneOrAadhaar() {
                const phoneNumber = document.getElementById('phone-number');
                const aadhaarNumber = document.getElementById('aadhaar-number');
                const whatsappNumber = document.getElementById('whatsapp-number');

                const phoneRegex = /^\d{10}$/; // Exactly 10 digits
                const aadhaarRegex = /^\d{12}$/; // Exactly 12 digits

                let isValid = true;

                // Validate Phone Number (required)
                if (phoneNumber.value && !phoneRegex.test(phoneNumber.value)) {
                    phoneNumber.classList.add('is-invalid');
                    isValid = false;
                } else {
                    phoneNumber.classList.remove('is-invalid');
                }

                // Validate WhatsApp Number (optional but must be valid if provided)
                if (whatsappNumber.value && !phoneRegex.test(whatsappNumber.value)) {
                    whatsappNumber.classList.add('is-invalid');
                    isValid = false;
                } else {
                    whatsappNumber.classList.remove('is-invalid');
                }

                // Validate Aadhaar Number (commented out as per your original code)
                // if (aadhaarNumber.value && !aadhaarRegex.test(aadhaarNumber.value)) {
                //     aadhaarNumber.classList.add('is-invalid');
                //     isValid = false;
                // } else {
                //     aadhaarNumber.classList.remove('is-invalid');
                // }

                // Trigger Swal and Modal if valid Phone or WhatsApp is entered
                if (isValid && (
                        (phoneNumber.value && phoneRegex.test(phoneNumber.value)) ||
                        (whatsappNumber.value && phoneRegex.test(whatsappNumber.value))
                    )) {
                    // showFindingDoctorsLoader();
                }

                return isValid;
            }

            // Show SweetAlert Loader and Bootstrap Modal
            function showFindingDoctorsLoader() {
                Swal.fire({
                    title: 'Finding Doctors...',
                    html: 'Please wait while we have found matching doctors.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                    timer: 2000, // Demo timer
                }).then(() => {
                    $('#doctorModal').modal('show'); // Open Bootstrap Modal
                });
            }
        </script>
