<?php
session_start();
include('../header.php');
include_once("../config.php");
include_once("../sessionValidation.php");

$name = $_SESSION["clinic_username"];
$clinicId = isset($_SESSION["clinic_userid"]) ? $_SESSION["clinic_userid"] : 0;

// Initialize doctor ID filter
$doctorIdFilter = "AND id IN (0)"; // Default to prevent SQL error

// Fetch doctor IDs mapped to the clinic
$mappingQuery = "SELECT doctor_id FROM clinic_mapping WHERE clinic_id = '$clinicId'";
$mappingResult = mysqli_query($conn, $mappingQuery);

$doctorIds = [];
while ($row = mysqli_fetch_assoc($mappingResult)) {
    $doctorIds[] = $row['doctor_id'];
}

// Ensure doctorIds is never empty
$doctorIds = !empty($doctorIds) ? implode(',', $doctorIds) : "0";

// Fetch doctor details based on the mapped doctor IDs
$query = "SELECT 
            d.id, d.status, d.doctorImg, d.doctorStatus, d.doctorCode, d.password, 
            CONCAT('Dr. ', d.firstName, ' ', d.lastName) AS doctorName, 
            d.email, d.phoneNumber, d.regNumber, 
            cm.fees, 
            cm.status AS cm_status,
            cm.discontinueremarks, cm.disconby, cm.disconddate, 
            cm.discontinuestatus, cm.discontinuetype
          FROM doctors d
          LEFT JOIN clinic_mapping cm 
            ON d.id = cm.doctor_id 
           AND cm.clinic_id = '$clinicId'
          WHERE d.status = 'approved' 
            AND d.id IN ($doctorIds)
          ORDER BY d.id DESC";


// Debug Query
// echo "Query: " . $query . "<br>";

// Execute the query with error handling
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn)); // Show error if query fails
}

$doctors = [];
while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = $row;
}


// If no doctors are found


?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/themes/base/jquery-ui.css" type="text/css" media="all" />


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
                            <li class="breadcrumb-item active" aria-current="page">Live Doctors</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- /Page Header -->


        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="datatable table table-hover table-center mb-0">
                        <thead>
                            <tr>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Registration Number</th>
                                <th>Status</th>
                                <th>Fees</th>

                                <th>Scheduling</th>
                                <th>Discontinue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($doctors as $doctor): ?>

                                <?php
                                $isPending = ($doctor['cm_status'] === 'pending');
                                $fee = $doctor['fees'] ?? 0;
                                ?>

                                <tr>

                                    <!-- Doctor -->
                                    <td>
                                        <h2 class="table-avatar">
                                            <a target="_blank"
                                                href="doctor-profile.php?dl=<?= base64_encode($doctor['doctorCode']) ?>"
                                                class="avatar avatar-sm mr-2">
                                                <img class="avatar-img rounded-circle"
                                                    src="../../doctor/inc/<?= $doctor['doctorImg'] ?>"
                                                    alt="Doctor Image">
                                            </a>
                                            <a target="_blank"
                                                href="doctor-profile.php?dl=<?= base64_encode($doctor['doctorCode']) ?>">
                                                <?= $doctor['doctorName'] ?>
                                            </a>
                                        </h2>
                                    </td>

                                    <!-- Email -->
                                    <td><?= $doctor['email'] ?></td>

                                    <!-- Phone -->
                                    <td><?= $doctor['phoneNumber'] ?></td>

                                    <!-- Reg -->
                                    <td><?= $doctor['regNumber'] ?></td>

                                    <!-- Status -->
                                    <td>
                                        <?php if ($isPending): ?>
                                            <span class="badge badge-warning">Pending</span><br>
                                            <small class="text-muted">Waiting for confirmation</small>
                                        <?php else: ?>
                                            <span class="badge <?= $doctor['doctorStatus'] === 'active'
                                                                    ? 'badge-success'
                                                                    : 'badge-danger' ?>">
                                                <?= ucfirst($doctor['doctorStatus']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Fees -->
                                    <td>
                                        <?php if ($isPending): ?>
                                            <span class="text-muted">—</span>
                                        <?php else: ?>
                                            <div class="fee-container" data-doctor-id="<?= $doctor['id'] ?>">
                                                <?php if ($fee == 0): ?>
                                                    <i class="fas fa-hourglass-half text-warning"></i>
                                                <?php else: ?>
                                                    <span class="fee-amount"><?= $fee ?></span>
                                                    <i class="fas fa-pencil-alt text-primary fee-edit-icon"></i>
                                                <?php endif; ?>

                                                <div class="row">
                                                    <div class="col-md-9">
                                                        <input type="number"
                                                            class="form-control fee-input d-none"
                                                            value="<?= $fee ?>" min="1">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <i class="fas fa-check text-success fee-save-icon d-none"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Schedule -->
                                    <td>
                                        <?php if ($isPending): ?>
                                            <span class="text-muted">Locked</span>
                                        <?php else: ?>
                                            <a href="manage-schedule.php?dl=<?= base64_encode($doctor['id']) ?>"
                                                class="btn btn-success btn-sm">
                                                <i class="fas fa-calendar-alt"></i>
                                            </a>
                                            <a href="viewSchedules.php?dl=<?= base64_encode($doctor['id']) ?>"
                                                class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Discontinue -->
                                    <td>
                                        <?php if ($isPending): ?>
                                            <span class="badge badge-secondary">Awaiting Approval</span>

                                        <?php elseif ($doctor['discontinuestatus'] === 'Y'): ?>
                                            <span class="badge badge-danger">
                                                <?= $doctor['discontinuetype'] ?> Discontinued
                                            </span>
                                            <p class="mt-1 mb-1" style="font-size:12px;">
                                                <b>Note:</b> <?= $doctor['discontinueremarks'] ?><br>
                                                <b>Date:</b> <?= $doctor['disconddate'] ?>
                                            </p>

                                            <?php if ($doctor['discontinuetype'] !== 'Permanently'): ?>
                                                <button class="btn btn-success btn-sm continueDoctor"
                                                    data-doctorid="<?= $doctor['id'] ?>">
                                                    <i class="fa fa-refresh"></i> Continue
                                                </button>
                                            <?php endif; ?>

                                        <?php else: ?>
                                            <a href="manage-discontinue.php?disconid=<?= base64_encode($doctor['id']) ?>"
                                                class="btn btn-danger btn-sm">
                                                <i class="fa fa-chain-broken"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>
                        </tbody>

                    </table>




                </div>
            </div>
        </div>

    </div>

    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="content">

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()"
                        data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="doctorInfoModal" tabindex="-1" role="dialog" aria-labelledby="doctorInfoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="doctorInfoModalLabel">Doctor Information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="booking-doc-info">
                        <form id="doctorForm">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Basic Information</h4>
                                    <div class="row form-row">
                                        <div class="col-md-12 text-center">
                                            <div class="form-group">
                                                <div class="change-avatar">
                                                    <div class="profile-img">
                                                        <img id="profilePreview"
                                                            alt="Doctor Image" style="width: 120px; height: 120px; object-fit: cover;">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 text-center">
                                            <div class="form-group">
                                                <div class="change-avatar">

                                                    <p class="text-muted" style="font-weight: bold;">Doctor ID - <span id="doctorCode"></span> </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="username">Username <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="username" required placeholder="Enter username">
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
                                                <input type="text" class="form-control" id="first-name" required oninput="generateRegId()">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="last-name">Last Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="last-name" required oninput="generateRegId()">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="phone-number">Phone Number <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control" id="phone-number" maxlength="10" placeholder="Enter phone number" oninput="validatePhoneOrAadhaar()">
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
                                                <label for="aadhaar-number">Registration Number <span class="text-danger">*</span></label>
                                                <input type="number" required class="form-control" id="aadhaar-number" maxlength="12" placeholder="Enter Registration number" oninput="validatePhoneOrAadhaar()">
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
                                                <input type="text" name="addressLine1" class="form-control" id="addressLine1" required>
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
                                                <input type="text" name="country" class="form-control" id="country" value="India" required>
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
                                        <input type="text" data-role="tagsinput" class="input-tags form-control" id="services" placeholder="Enter Services" value="" name="services">
                                        <small class="form-text text-muted">Note: Type & Press enter to add new services</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="specialist">Specialization</label>
                                        <input class="input-tags form-control" type="text" data-role="tagsinput" id="specialist" placeholder="Enter Specialization" name="specialist" value="">
                                        <small class="form-text text-muted">Note: Type & Press enter to add new specialization</small>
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

                                    </div>
                                    <div class="add-more">
                                        <a href="javascript:void(0);" class="add-experience"><i class="fa fa-plus-circle"></i> Add More</a>
                                    </div>
                                </div>
                            </div>




                            <div class="submit-section submit-btn-bottom">


                                <button type="button" class="btn btn-warning text-white submit-btn mb-3" id="edit-details-btn">
                                    <i class="fa fa-edit"></i> Edit Details
                                </button>
                                <button type="button" class="btn btn-warning text-white submit-btn mb-3" id="save-details-btn" style="display:none;">
                                    <i class="fa fa-save"></i> Save Details
                                </button>
                                <button type="button" class="btn btn-primary text-white submit-btn mb-3" id="resubmit-btn" style="display:none;">
                                    <i class="fa fa-undo"></i> Resubmit
                                </button>
                            </div>

                        </form>
                    </div>
                    <!-- Forward to Doctor Toggle -->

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
    <script src="https://cdn.tiny.cloud/1/hrwjbctjyqabcbkyjn5vpdxg5ssfacuass8i3pf1ussse12h/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>

    <script src='src/jquery-customselect.js'></script>

    <link href='src/jquery-customselect.css' rel='stylesheet' />

    <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/themes/smoothness/jquery-ui.min.css"
        rel="stylesheet" type="text/css" />

    <script>
        $(document).on("click", ".toggle-password", function() {
            const $row = $(this).closest("tr"); // Select the closest row
            const $passwordHidden = $row.find(".password-hidden"); // Find hidden password within the row
            const $passwordVisible = $row.find(".password-visible"); // Find visible password within the row
            const $icon = $(this).find("i");

            if ($passwordHidden.is(":visible")) {
                $passwordHidden.hide(); // Hide the hidden password
                $passwordVisible.show(); // Show the plain text password
                $icon.removeClass("fa-eye").addClass("fa-eye-slash");
            } else {
                $passwordHidden.show(); // Show the hidden password
                $passwordVisible.hide(); // Hide the plain text password
                $icon.removeClass("fa-eye-slash").addClass("fa-eye");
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

        function approveApplication(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to send confirmation mail?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, send!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "inc/sendMail.php",
                        data: {
                            id: id
                        },
                        success: function(response) {
                            var res = JSON.parse(response);
                            if (res.status === "success") {
                                Swal.fire(
                                    'Application Approved',
                                    'Your application has been approved successfully but is yet to be confirmed by the doctor.',
                                    'success'
                                ).then(() => {
                                    // Refresh the table on success
                                    setTimeout(function() {
                                        location.reload();
                                    }, 1000);
                                });
                            } else {
                                Swal.fire(
                                    'Error!',
                                    res.message,
                                    'error'
                                );
                            }
                        },

                        error: function() {
                            Swal.fire(
                                'Error!',
                                'There was a problem with the approval.',
                                'error'
                            );
                        }
                    });
                }
            });
        }


        function exportToCSV() {
            // Get the table element with the ID 'dataTable'
            var table = document.querySelector('#dataTable');

            // Collect the data from the table
            var data = [];

            // Extract header (thead) text
            var headers = Array.from(table.querySelectorAll('thead th')).map(cell => cell.innerText.trim());
            data.push(headers);

            // Extract rows (tbody) text
            var rows = Array.from(table.querySelectorAll('tbody tr'));
            rows.forEach(row => {
                var rowData = Array.from(row.cells).map(cell => cell.innerText.trim());
                data.push(rowData);
            });

            // Convert the data to CSV format
            var csvContent = data.map(row => row.join(',')).join('\n');

            // Convert the content to a blob
            var blob = new Blob([csvContent], {
                type: 'text/csv;charset=utf-8'
            });

            // Create a download link and trigger a click to download the CSV file
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'exported_data.csv';
            link.click();
        }
        $(document).ready(function() {

            $('.login-report-btn').click(function() {
                var doctorName = $(this).data('doctor-name'); // Get the doctor's name from the button

                // Create sample login report content
                var reportContent = "Name,Last Login,Status\n"; // CSV header
                reportContent += doctorName + ",2025-01-25 08:30,Active\n"; // Sample data

                // Create a downloadable CSV file
                var blob = new Blob([reportContent], {
                    type: 'text/csv;charset=utf-8;'
                });
                var link = document.createElement('a');

                // Generate the file name dynamically based on the doctor's name
                var filename = 'login_report_' + doctorName.replace(/\s+/g, '_').toLowerCase() + '.csv';

                if (navigator.msSaveBlob) { // For IE
                    navigator.msSaveBlob(blob, filename);
                } else {
                    link.href = URL.createObjectURL(blob);
                    link.setAttribute('download', filename);
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            });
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
                            willClose: () => {
                                // AJAX to updateDoctorProfile.php
                                $.ajax({
                                    url: 'inc/updateDoctorProfile.php',
                                    type: 'POST',
                                    data: formData,
                                    processData: false,
                                    contentType: false,
                                    success: function(response) {
                                        try {
                                            const data = JSON.parse(response);
                                            Swal.close();
                                            if (data.status === 'success') {
                                                Swal.fire(
                                                    'Edited!',
                                                    'Doctor profile has been successfully updated.',
                                                    'success'
                                                ).then(() => {
                                                    location.reload();
                                                });
                                            } else {
                                                Swal.fire(
                                                    'Error',
                                                    data.message || 'There was an error updating the profile. Please try again later.',
                                                    'error'
                                                );
                                            }
                                        } catch (e) {
                                            Swal.fire(
                                                'Error',
                                                'Invalid server response. Please try again later.',
                                                'error'
                                            );
                                        }
                                    },
                                    error: function() {
                                        Swal.fire(
                                            'Error',
                                            'Unable to update the profile. Please try again later.',
                                            'error'
                                        );
                                    },
                                });
                            },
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
            $('#resubmit-btn').on('click', function() {
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Do you want to resubmit this profile?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, resubmit it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Get doctor code
                        var doctorCode = $('#doctorCode').text(); // Assuming doctor code is in this element

                        // Send the resubmit request via AJAX
                        $.ajax({
                            url: 'inc/updateResubmit.php',
                            type: 'POST',
                            data: {
                                doctor_code: doctorCode
                            },
                            success: function(response) {
                                var res = JSON.parse(response);
                                if (res.success) {
                                    Swal.fire(
                                        'Resubmitted!',
                                        'The profile has been successfully resubmitted.',
                                        'success'
                                    ).then(() => {
                                        // Reload the page after success
                                        location.reload();
                                    });
                                    // Optionally reload the page or update the status dynamically
                                } else {
                                    Swal.fire(
                                        'Error!',
                                        res.message || 'Something went wrong. Please try again later.',
                                        'error'
                                    );
                                }
                            },
                            error: function() {
                                Swal.fire(
                                    'Error!',
                                    'Could not connect to the server. Please try again later.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
            $(".view-details-btn").on("click", function() {
                var doctorId = $(this).data("doctor-id");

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
                $('#bio').val('');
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
                    url: 'inc/fetchDocDetails.php',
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
                            var userType = '<?php echo $_SESSION["clinic_usertype"];  ?>'; // Fetch user type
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
                                './inc/' + doctorImg :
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
                            tinymce.get('bio').setContent(doctorData.bio || ''); // Set the bio content as HTML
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
            });

            $('.doctor-toggle').change(function() {
                const $toggle = $(this);
                const isChecked = $toggle.is(':checked');
                const email = $toggle.data('email');
                const name = $toggle.data('name');
                const id = $toggle.attr('id').split('_')[1]; // Extract the ID from the checkbox's id
                const status = isChecked ? 'Active' : 'Inactive'; // Set status based on toggle state

                Swal.fire({
                    title: 'Are you sure?',
                    text: `Do you want to mark ${name} as ${status}?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: `Yes, mark as ${status}!`,
                    cancelButtonText: 'No, cancel!',
                }).then(result => {
                    if (result.isConfirmed) {
                        // Show loading Swal
                        Swal.fire({
                            title: 'Processing...',
                            text: 'Please wait while we update the status...',
                            icon: 'info',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Send AJAX request to update the doctor's status
                        $.ajax({
                            url: 'inc/doctorLoginUpdate.php',
                            type: 'POST',
                            data: {
                                id: id,
                                status: status // Send the status (Active or Inactive)
                            },
                            success: function(response) {
                                Swal.close(); // Close loading Swal
                                response = JSON.parse(response);
                                if (response.success) {
                                    Swal.fire(
                                        `${status}!`,
                                        `${name} has been marked as ${status}.`,
                                        'success'
                                    ).then(() => {
                                        // Reload the page after success
                                        location.reload();
                                    });
                                    // Update the toggle to reflect the new status
                                    // $toggle.prop('checked', isChecked); // Enable or disable toggle based on action
                                } else {
                                    Swal.fire(
                                        'Failed!',
                                        `Could not update the status of ${name}.`,
                                        'error'
                                    );
                                    $toggle.prop('checked', !isChecked); // Revert toggle
                                }
                            },
                            error: function() {
                                Swal.close(); // Close loading Swal
                                Swal.fire(
                                    'Error!',
                                    'An error occurred while updating the status.',
                                    'error'
                                );
                                $toggle.prop('checked', !isChecked); // Revert toggle
                            }
                        });
                    } else {
                        // If the user cancels, revert the toggle state
                        $toggle.prop('checked', !isChecked);
                    }
                });
            });


        });
        $(document).on("click", ".fee-edit-icon", function() {
            let container = $(this).closest(".fee-container");
            let feeAmount = container.find(".fee-amount");
            let feeInput = container.find(".fee-input");
            let saveIcon = container.find(".fee-save-icon");

            feeAmount.addClass("d-none"); // Hide current fee
            $(this).addClass("d-none"); // Hide edit icon
            feeInput.removeClass("d-none").focus(); // Show input field
            saveIcon.removeClass("d-none"); // Show tick icon
        });

        $(document).on("click", ".fee-save-icon", function() {
            let container = $(this).closest(".fee-container");
            let feeInput = container.find(".fee-input");
            let doctorId = container.data("doctor-id");
            let newFee = feeInput.val();

            if (newFee <= 0) {
                Swal.fire("Invalid Fee", "Fee amount must be greater than zero.", "error");
                return;
            }

            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to update the fee amount?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Update it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "inc/updateFee.php",
                        type: "POST",
                        data: {
                            doctor_id: doctorId,
                            fees: newFee
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: "Updated!",
                                    text: "Fee has been updated successfully.",
                                    icon: "success",
                                    timer: 2000,
                                    showConfirmButton: false
                                });

                                setTimeout(() => {
                                    location.reload();
                                }, 2000);
                            } else {
                                Swal.fire("Error!", "Failed to update fee. Try again.", "error");
                            }
                        },
                        error: function() {
                            Swal.fire("Error!", "Unable to process request. Try again.", "error");
                        }
                    });
                }
            });
        });
        $(document).on("click", ".continueDoctor", function() {
            let doctorId = $(this).data("doctorid");

            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to continue this doctor?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Continue"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "inc/doctorContinue.php",
                        type: "POST",
                        data: {
                            doctor_id: doctorId,

                        },
                        success: function(response) {
                            if (response.trim() === "success") {
                                Swal.fire("Success!", "Doctor has been continued.", "success").then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire("Error!", "Something went wrong.", "error");
                            }
                        }
                    });
                }
            });
        });
    </script>