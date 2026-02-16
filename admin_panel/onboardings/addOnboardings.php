<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
    header("Location: ../dashboard-executive.php");
    exit();
}
?>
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
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">



<!-- Bootstrap Toggle CSS -->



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
                                <a href="#">Clinics</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Clinic Profiling</li>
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
                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="change-avatar">
                                    <div class="profile-img">
                                        <img id="profilePreview" src="https://cdn-icons-png.flaticon.com/128/169/169869.png"
                                            alt="Doctor Image" style="width: 120px; height: 120px; object-fit: cover;">
                                    </div>
                                    <div class="upload-img">
                                        <small id="reg-id" class="text-muted" style="font-weight: bold;">Clinic ID will be generated automatically</small>

                                        <div class="change-photo-btn mt-2">
                                            <span><i class="fa fa-upload"></i> Upload Photo</span>
                                            <input type="file" class="upload" id="uploadPhoto" accept="image/jpeg, image/png, image/gif" required>
                                        </div>

                                        <small class="form-text text-muted">Allowed JPG, GIF, or PNG. Max size of 2MB</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-4" style="">
                                    <label for="">Add More Images</label>
                                    <button type="button" class="btn btn-primary  w-100" onclick="imageModal()"><i class="fas fa-file-upload"></i></button>


                                </div>
                                <div class="col-md-4 d-none" style="">
                                    <label for="">Type</label>
                                    <div class="col-md-4">
                                        <input type="checkbox" name="boardingType" id="boardingType" checked
                                            data-toggle="toggle" data-on="Clinic" data-off="Doctor">
                                    </div>
                                </div>
                                <div class="col-sm-4" style="">
                                    <label for="">Live Consult</label>
                                    <div class="ml-2">
                                        <input type="checkbox" name="liveConsult" id="liveConsult" data-toggle="toggle"
                                            data-on="On" data-off="Off">
                                    </div>
                                </div>
                                <div class="col-sm-4" style="">
                                    <label for="">Location</label>
                                    <div class="ml-2">
                                        <input type="checkbox" name="location" id="location" checked
                                            data-toggle="toggle" data-on="Urban" data-off="Rural">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Clinic Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" required id="clinic-name" oninput="generateRegId()">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="username" required placeholder="Enter username" onblur="checkExistence('username',this.value);" oninput="validateUsername()">
                                <div class="invalid-feedback">Username should not contain special characters.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" id="email" class="form-control" onblur="checkExistence('email',this.value);" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phone Number <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" required id="phone-number" maxlength="10" onblur="checkExistence('phoneNumber',this.value);" placeholder="Enter phone number" oninput="validatePhoneOrAadhaar()">
                                <div class="invalid-feedback">Phone number should be exactly 10 digits.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alternate Number </label>
                                <input type="number" class="form-control" id="alt-phone-number" maxlength="10" placeholder="Enter phone number" oninput="validatePhoneOrAadhaar()">
                                <div class="invalid-feedback">Phone number should be exactly 10 digits.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Basic Information -->

            <!-- About Me -->
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">About Clinic <span class="text-danger">*</span></h4>
                    <div class="form-group mb-0">

                        <textarea id="bio" name="bio" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <!-- /About Me -->

            <!-- Contact Details -->
            <div class="card contact-card">
                <div class="card-body">
                    <h4 class="card-title">Documentation </h4>
                    <div class="row" id="docContainer">
                        <div class="form-row w-100">
                            <div class="col-md-4 mb-3">
                                <label>Document Type</label><span style="color:red;">*</span>
                                <select name="doctype[]" class="form-control" disabled>
                                    <option value="trade_license" selected>Trade License</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-4">
                                <label>Document Number</label><span style="color:red;">*</span>
                                <input type="text" class="form-control" name="docNo[]" placeholder="Doc No">
                            </div>

                            <div class="col-md-4 mb-4">
                                <label>Document</label><span style="color:red;">*</span>
                                <input type="file" class="form-control" name="doc[]" placeholder="Document">
                            </div>
                        </div>
                        <div class="form-row w-100">
                            <div class="col-md-4 mb-3">
                                <label>Document Type</label><span style="color:red;">*</span>
                                <select name="doctype[]" class="form-control" disabled>
                                    <option value="registration_certificate" selected>Registration Certificate</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-4">
                                <label>Document Number</label><span style="color:red;">*</span>
                                <input type="text" class="form-control" name="docNo[]" placeholder="Doc No">
                            </div>

                            <div class="col-md-4 mb-4">
                                <label>Document</label><span style="color:red;">*</span>
                                <input type="file" class="form-control" name="doc[]" placeholder="Document">
                            </div>
                        </div>

                        <!-- Button to Add Rows -->

                    </div>
                    <button type="button" class="btn btn-info" onclick="addRow()">
                        <i class="fa fa-plus"></i> Add Document
                    </button>
                </div>
            </div>
            <!-- /Contact Details -->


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
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Longitude <span class="text-danger">*</span></label>
                                <input type="text" name="longitude" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label">Latitude <span class="text-danger">*</span></label>
                                <input type="text" name="latitude" class="form-control" required>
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
                        <input type="text" data-role="tagsinput" class="input-tags form-control" placeholder="Enter Services" value="Tooth cleaning " name="services" id="services">
                        <small class="form-text text-muted">Note : Type & Press enter to add new services</small>
                    </div>
                    <div class="form-group">
                        <label>Specialization</label>
                        <input class="input-tags form-control" type="text" data-role="tagsinput" placeholder="Enter Specialization" name="specialist" value="Children Care,Dental Care" id="specialist">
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






            <div class="submit-section submit-btn-bottom">
                <!-- <button type="submit" class="btn btn-primary submit-btn mb-3">
                    <i class="fas fa-file-alt"></i> Draft
                </button> -->
                <button type="submit" class="btn btn-success submit-btn mb-3" id="forward-profile">
                    <i class="fas fa-share"></i> Forward Profile
                </button>
            </div>
        </form>
        <div class="modal fade" id="doctorModal" tabindex="-1" role="dialog" aria-labelledby="doctorModalLabel" aria-hidden="true">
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

    </div>

</div>
<div class="modal fade" id="imageModal" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Upload Images</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="imageTable">
                        <thead>
                            <tr>
                                <th scope="col">Image</th>
                                <th scope="col">Preview</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                    <div class="upload-container">
                        <input type="file" id="imageInput" name="images[]" multiple
                            accept="image/*" />
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger"
                    data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php
include('../footer.php');
?>

<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.tiny.cloud/1/hrwjbctjyqabcbkyjn5vpdxg5ssfacuass8i3pf1ussse12h/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>

<script src='src/jquery-customselect.js'></script>

<link href='src/jquery-customselect.css' rel='stylesheet' />

<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/themes/smoothness/jquery-ui.min.css"
    rel="stylesheet" type="text/css" />

<script type="text/javascript">
    function checkExistence(field, value) {
        $.ajax({
            url: 'check_existence.php', // Backend script
            type: 'POST',
            data: {
                field: field,
                value: value
            },
            success: function(response) {
                if (response > 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Duplicate Found!',
                        text: field + " already exists!",
                        confirmButtonColor: '#d33',
                    });

                    // Disable the forward button if duplicate exists
                    $("#forward-profile").prop("disabled", true);
                } else {
                    // Enable the forward button if no duplicate
                    $("#forward-profile").prop("disabled", false);
                }
            }
        });
    }
</script>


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
            if (!$('#phone-number').hasClass('is-invalid') && !$('#aadhaar-number').hasClass('is-invalid')) {
                $('#forward-profile').prop('disabled', false); // Enable button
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
                },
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
                formData.append('clinic_name', $('#clinic-name').val());
                formData.append('altphoneNumber', $('#alt-phone-number').val());
                formData.append('phoneNumber', $('#phone-number').val());



                formData.append('bio', tinymce.get('bio').getContent()); // Get TinyMCE content
                formData.append('addressLine1', $('input[name="addressLine1"]').val());
                formData.append('addressLine2', $('input[name="addressLine2"]').val());
                formData.append('city', $('input[name="city"]').val());
                formData.append('state', $('input[name="state"]').val());
                formData.append('country', $('input[name="country"]').val());
                formData.append('longitude', $('input[name="longitude"]').val());
                formData.append('latitude', $('input[name="latitude"]').val());
                formData.append('postalCode', $('input[name="postalCode"]').val());
                formData.append('services', $('#services').val()); // assuming it's a tagsinput field
                formData.append('specialist', $('#specialist').val()); // assuming it's a tagsinput field
                formData.append('category', $('#category').val());

                formData.append('clinicCode', $('#reg-id').text());
                // If an image file is selected, append it
                const imageFile = $('#uploadPhoto')[0].files[0];
                if (imageFile) {
                    formData.append('clinicImg', imageFile);
                }
                let docIsValid = true; // Track document validity
                $('#docContainer .form-row').each(function() {
                    const row = $(this);
                    const docType = row.find('select[name="doctype[]"]').val();
                    const docNo = row.find('input[name="docNo[]"]').val();
                    const docFileInput = row.find('input[name="doc[]"]')[0];
                    const otherDocInput = row.find('input[name="other_doc[]"]')[0];

                    // Validate required fields in each row
                    if (!docType || !docNo || !docFileInput.files.length) {
                        docIsValid = false;
                        return false; // Break the loop
                    }

                    formData.append('doctype[]', docType);
                    formData.append('docNo[]', docNo);
                    formData.append('docFiles[]', docFileInput.files[0]);

                    if (docType === 'others' && otherDocInput) {
                        formData.append('other_doc[]', otherDocInput.value);
                    } else {
                        formData.append('other_doc[]', '');
                    }
                });

                if (!docIsValid) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Please provide all required document details before submission.',
                        icon: 'error',
                        confirmButtonColor: '#d33',
                    });
                    return;
                }
                // Append modal images (correct way)
                if (additionalImages.length > 0) {
                    additionalImages.forEach((img, index) => {
                        formData.append('additional_images[]', img);
                    });
                }

                const liveConsult = $('#liveConsult').prop('checked') ? 'on' : 'off';
                const location = $('#location').prop('checked') ? 'urban' : 'rural';
                formData.append('liveConsult', liveConsult);
                formData.append('location', location);
                // Show confirmation prompt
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
                            text: 'Please wait while we forward the clinic profile.',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading();

                                // NOW do AJAX here
                                $.ajax({
                                    url: 'inc/addClinicProfile.php',
                                    type: 'POST',
                                    data: formData,
                                    processData: false,
                                    contentType: false,
                                    success: function(response) {
                                        Swal.close(); // close loading automatically

                                        try {
                                            const data = JSON.parse(response);
                                            if (data.status === 'success') {
                                                Swal.fire(
                                                    'Submitted!',
                                                    'Clinic profile has been submitted. Once approved by admin and verified by doctor, it will be live.',
                                                    'success'
                                                ).then(() => {
                                                    window.location.reload(true);
                                                });
                                            } else {
                                                Swal.fire('Error', data.message || 'Error submitting.', 'error');
                                            }
                                        } catch (e) {
                                            Swal.fire('Error', 'Response parsing error.', 'error');
                                        }
                                    },
                                    error: function() {
                                        Swal.close();
                                        Swal.fire('Error', 'There was an error submitting the profile.', 'error');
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
        const clinicName = document.getElementById('clinic-name').value.trim();

        if (clinicName === '') {
            document.getElementById('reg-id').innerText = 'Clinic ID will be generated automatically';
            return;
        }

        // Extract the first letter of each word in the clinic name
        const words = clinicName.split(/\s+/);
        const initials = words.map(word => word.charAt(0).toUpperCase()).join('') || 'X'; // Default to 'X' if empty

        // Generate a random 3-digit number
        const randomNum = Math.floor(100 + Math.random() * 900); // Ensures 3-digit number

        // Format: CM/C/{wordInitials}{random3Digits}
        const regId = `CM/C/${initials}${randomNum}`;

        document.getElementById('reg-id').innerText = regId;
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
        const phoneRegex = /^\d{10}$/; // Exactly 10 digits
        const aadhaarRegex = /^\d{12}$/; // Exactly 12 digits

        if (phoneNumber.value && !phoneRegex.test(phoneNumber.value)) {
            phoneNumber.classList.add('is-invalid');
        } else {
            phoneNumber.classList.remove('is-invalid');
        }

        // if (aadhaarNumber.value && !aadhaarRegex.test(aadhaarNumber.value)) {
        //     aadhaarNumber.classList.add('is-invalid');
        // } else {
        //     aadhaarNumber.classList.remove('is-invalid');
        // }

        // Trigger Swal and Modal if valid Aadhaar or Phone is entered
        // if (
        //     (phoneNumber.value && phoneRegex.test(phoneNumber.value)) ||
        //     (aadhaarNumber.value && aadhaarRegex.test(aadhaarNumber.value))
        // ) {
        //     showFindingDoctorsLoader();
        // }
        if (phoneNumber.value && phoneRegex.test(phoneNumber.value))

        {
            // showFindingDoctorsLoader();
        }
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
<script type="text/javascript">
    $(document).ready(function() {
        $('#boardingType').bootstrapToggle();
    });

    $(document).ready(function() {
        $('#location').bootstrapToggle();
    });



    function addRow() {
        // Get last document type, number, and file input from added rows
        var docType = $('#docContainer select[name="doctype[]"]').last().val();
        var docNo = $('#docContainer input[name="docNo[]"]').last().val();

        // Create a new row structure
        var newRow = $('<div class="form-row w-100 new-doc-row"></div>');

        // Append Document Type dropdown
        newRow.append(`
        <div class="col-md-4 mb-3">
            <label>Document Type</label>
            <select name="doctype[]" class="form-control" onchange="toggleOtherDocField(this)">
                <option value="aadhar" ${docType === 'aadhar' ? 'selected' : ''}>Aadhar Card</option>
                <option value="voter" ${docType === 'voter' ? 'selected' : ''}>Voter Card</option>
                <option value="pan" ${docType === 'pan' ? 'selected' : ''}>PAN Card</option>
                <option value="others" ${docType === 'others' ? 'selected' : ''}>Others</option>
            </select>
        </div>
    `);

        // Append Document Number Input
        newRow.append(`
        <div class="col-md-4 mb-3">
            <label>Document Number</label>
            <input type="text" class="form-control" name="docNo[]" value="${docNo || ''}">
        </div>
    `);

        // Append File Upload Input
        newRow.append(`
        <div class="col-md-3 mb-3">
            <label>Document File</label>
            <input type="file" class="form-control" name="doc[]">
        </div>
    `);

        // Append delete button
        newRow.append(`
        <div class="col-md-1">
            <button type="button" class="btn btn-danger" style="margin-top:32px;" onclick="removeRow(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>
    `);

        // Append the row AFTER the default ones
        $('#docContainer').append(newRow);
    }

    // Function to handle "Others" document type input
    function toggleOtherDocField(selectElement) {
        var selectedValue = selectElement.value;
        var parentRow = $(selectElement).closest('.form-row');

        // Remove existing "other document" input if it exists
        parentRow.find('.other-doc-field').remove();

        // If "Others" is selected, add an extra input field
        if (selectedValue === 'others') {
            parentRow.append(`
            <div class="col-md-3 mb-3 other-doc-field">
                <label>Name</label>
                <input type="text" class="form-control" name="other_doc[]" placeholder="Specify Document">
            </div>
        `);
        }
    }

    // Function to remove a row
    function removeRow(button) {
        $(button).closest('.form-row').remove();
    }


    let additionalImages = [];

    $(document).ready(function() {

        const imageTable = $('#imageTable tbody');
        const imageInput = $('#imageInput');

        $('#imageInput').on('change', function(e) {
            const files = Array.from(e.target.files);

            files.forEach(file => {

                // ❌ Prevent duplicates
                const exists = additionalImages.some(img =>
                    img.name === file.name && img.size === file.size
                );
                if (exists) return;

                additionalImages.push(file);

                const reader = new FileReader();
                reader.onload = function(ev) {
                    imageTable.append(`
                    <tr data-name="${file.name}" data-size="${file.size}">
                        <td>${file.name}</td>
                        <td>
                            <img src="${ev.target.result}"
                                 class="img-thumbnail"
                                 style="width:80px;">
                        </td>
                        <td>
                            <button type="button"
                                class="btn btn-sm btn-danger remove-image">
                                Remove
                            </button>
                        </td>
                    </tr>
                `);
                };
                reader.readAsDataURL(file);
            });

            // 🔁 Reset input so same image can be reselected
            $(this).val('');
        });

        // ✅ Remove image (UI + memory)
        imageTable.on('click', '.remove-image', function() {
            const row = $(this).closest('tr');
            const name = row.data('name');
            const size = row.data('size');

            additionalImages = additionalImages.filter(img =>
                !(img.name === name && img.size === size)
            );

            row.remove();
        });

    });


    $('#username').on('blur', function() {
        // Get the value of the invoice number input
        var username = $(this).val();
        // Check if the input is not empty
        if (username === '') {
            return; // Do nothing if the input is empty
        }

        // Make an AJAX request to check if the invoice number exists
        $.ajax({
            url: 'inc/check_username.php', // Replace with your server-side script
            type: 'POST',
            data: {
                username: username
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
                            title: 'Username Exists',
                            text: 'Username already exists. Please use a different one.',
                        });
                        // Clear the value of the input
                        $('#username').val('');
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
                    text: 'Error checking invoice number. Please try again.',
                });
            }
        });
    });

    $(document).ready(function() {
        $('#name').on('change', function() {
            const nameInput = $('#name').val().trim();
            if (nameInput === "") {
                alert("Please enter your name.");
                return;
            }

            const nameParts = nameInput.split(' ');

            const firstLetterOfFirstName = nameParts[0][0].toUpperCase();
            let firstLetterOfSurname = '';

            if (nameParts.length > 1) {
                firstLetterOfSurname = nameParts[nameParts.length - 1][0].toUpperCase();
            } else {
                firstLetterOfSurname = 'X'; // Default character if no surname is provided
            }

            const randomNumbers = Math.floor(100 + Math.random() * 900); // Generates a random 3-digit number

            const registrationId = firstLetterOfFirstName + firstLetterOfSurname + randomNumbers;

            $('#regId').val(registrationId);
        });
    });


    $(document).ready(function() {
        const $checkbox = $('#boardingType');
        const $label = $('#toggleLabel');

        $checkbox.change(function() {
            if (this.checked) {
                $label.text('Clinic Name');
            } else {
                $label.text('Doctor Name');
            }
        });

        if ($checkbox.prop('checked')) {
            $label.text('Clinic Name');
        } else {
            $label.text('Doctor Name');
        }
    });

    function imageModal() {
        $("#imageModal").modal('show');
    }



    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }

    // Function to handle the successful retrieval of location
    function showPosition(position) {
        const lat = position.coords.latitude;
        const lng = position.coords.longitude;

        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(response => response.json())
            .then(data => {
                if (data && data.address) {
                    const address = data.display_name;
                    document.getElementById('address').value = address;
                } else {
                    alert("No results found");
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }


    function showError(error) {
        switch (error.code) {
            case error.PERMISSION_DENIED:
                alert("User denied the request for Geolocation.");
                break;
            case error.POSITION_UNAVAILABLE:
                alert("Location information is unavailable.");
                break;
            case error.TIMEOUT:
                alert("The request to get user location timed out.");
                break;
            case error.UNKNOWN_ERROR:
                alert("An unknown error occurred.");
                break;
        }
    }

    // Add event listener to the button
    document.getElementById('getLocation').addEventListener('click', getLocation);

    function checkForm() {
        const fields = [{
                id: '#name',
                name: 'Name'
            },
            {
                id: '#address',
                name: 'Address'
            },
            {
                id: '#username',
                name: 'Username'
            }
        ];

        let allFieldsFilled = true;

        // Iterate over each field
        fields.forEach(field => {
            const value = $(field.id).val().trim();

            if (value.length === 0 || value === '0') {
                toastr.error(`${field.name} is required`);
                allFieldsFilled = false;
            }
        });

        // Call addOnboarding() only if all fields are filled

        const boardingType = $('#boardingType').prop('checked') ? 'clinic' : 'doctor';
        const liveConsult = $('#liveConsult').prop('checked') ? 'on' : 'off';
        const location = $('#location').prop('checked') ? 'urban' : 'rural';
        if (allFieldsFilled) {
            addOnboarding(boardingType, liveConsult, location);
        }

    }

    function addOnboarding(boardingType, liveConsult, location) {
        const form = $('#boardingForm')[0];
        const formData = new FormData(form);

        // Append image data (if any)
        const imageInput = $('#imageInput')[0];
        const imageFiles = imageInput.files;
        if (imageFiles.length > 0) {
            for (let i = 0; i < imageFiles.length; i++) {
                formData.append('images[]', imageFiles[i]);
            }
        }

        // Collect files from both default and dynamically added rows
        $('#docContainer .form-row, #dynamicRows .form-row').each(function() {
            const row = $(this);
            const docType = row.find('select[name="doctype[]"]').val();
            const docNo = row.find('input[name="docNo[]"]').val();
            const docFileInput = row.find('input[name="doc[]"]')[0];
            const otherDocInput = row.find('input[name="other_doc[]"]')[0];

            // Only append if the document type and number are filled
            if (docType && docNo) {
                formData.append('doctype[]', docType);
                formData.append('docNo[]', docNo);

                // Append the document file if present
                if (docFileInput && docFileInput.files.length > 0) {
                    formData.append('docFiles[]', docFileInput.files[0]);
                }

                // Append the specified document name if "others" is chosen
                if (docType === 'others' && otherDocInput) {
                    const specifiedDoc = otherDocInput.value;
                    formData.append('other_doc[]', specifiedDoc);
                } else {
                    formData.append('other_doc[]', ''); // Placeholder for consistency
                }
            }
        });

        // Append other data
        formData.append('boardingType', boardingType);
        formData.append('liveConsult', liveConsult);
        formData.append('location', location);

        $.ajax({
            type: "POST",
            url: "inc/inseert.php",
            dataType: "json",
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function() {
                Swal.fire({
                    title: 'Please wait...',
                    text: 'Processing your request',
                    icon: 'info',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                $("#addButton").addClass("loading");
            },
            success: function(response) {
                Swal.close(); // Close the loading modal

                if (response.status === "success") {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Onboarding added successfully!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(function() {
                        if (response.insertedId) {
                            window.location.href = 'viewSubscriptions.php?id=' + response.insertedId;
                        } else {
                            location.reload();
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }

                $("#addButton").removeClass("loading");
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    title: 'Error!',
                    text: error,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            },
            complete: function() {
                $("#addButton").removeClass("loading");
            },
        });
    }
</script>
