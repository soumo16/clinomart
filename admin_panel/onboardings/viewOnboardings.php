<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
$usertype = $_SESSION["inv_usertype"];
$name = $_SESSION["inv_username"];

//var_dump($userId);
// if (isset($_SESSION["inv_usertype"]) && $_SESSION["inv_usertype"] != "admin") {
//     header("Location: ../dashboard-executive.php");
//     exit();
// }
$executiveId = $_SESSION['inv_executiveId'] ?? null; // Get the executive ID from the session
$userType = $_SESSION['userType'] ?? null; // Get the user type from the session

if ($userType === 'executive' && $executiveId) {
    // Modify the query to include the executive filter and the approved status filter
    $query = "SELECT id, status, clinicImg,clinic_status,username,password, qr_code, clinic_name, email, phoneNumber,  executive_id
              FROM clinics
              WHERE executive_id = '$executiveId' AND status = 'approved'
              ORDER BY id DESC";
} else {
    // Default query for other user types, filtered by 'approved' status
    $query = "SELECT id, status, clinicImg,clinic_status,username,password, clinic_name, email, qr_code, phoneNumber,additional_images
              FROM clinics
              WHERE status = 'approved'
              ORDER BY id DESC";
}

$result = mysqli_query($conn, $query);

$doctors = [];
while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = $row;
}

?>
<style>
    .toggle-off {
        background: red;
        color: white;

    }

    .toggle {
        width: 100% !important;
    }

    #imageModal {
        z-index: 9999 !important;
    }

    .clinic-gallery {
        display: inline-block;
        text-align: center;
    }

    .thumb-gallery {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
    }

    .thumb-gallery img {
        transition: transform 0.2s ease;
    }

    .thumb-gallery img:hover {
        transform: scale(1.1);
        border-color: #007bff;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/themes/base/jquery-ui.css" type="text/css" media="all" />
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">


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
                            <li class="breadcrumb-item active" aria-current="page">Live Clinics</li>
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
                                <th>Images</th>
                                <th>Email</th>
                                <th>Phone Number</th>

                                <th>Status</th>
                                <th>Info</th>
                                <th>QR Code</th>


                                <?php if (isset($_SESSION["inv_usertype"]) && $_SESSION["inv_usertype"] == "admin"): ?>
                                    <th>Username</th>
                                    <th>Password</th>
                                    <th>Login</th>
                                    <th>Report</th> <!-- Added new column -->
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($doctors as $doctor): ?>
                                <tr>
                                    <td>
                                        <h2 class="table-avatar">
                                            <a href="./inc/<?= $doctor['clinicImg'] ?>" data-lightbox="clinic-<?= $doctor['id'] ?>" class="avatar avatar-sm mr-2">
                                                <img class="avatar-img " src="./inc/<?= $doctor['clinicImg'] ?>" alt="Clinic Image">
                                            </a>

                                            <a href="#"><?= htmlspecialchars($doctor['clinic_name']) ?></a>

                                        </h2>


                                    </td>
                                    <td>
                                        <?php if (!empty($doctor['additional_images'])): ?>

                                            <?php
                                            $additionalImages = json_decode($doctor['additional_images'], true);

                                            // Safety fallback
                                            if (!is_array($additionalImages)) {
                                                $additionalImages = [];
                                            }
                                            ?>

                                            <?php if (!empty($additionalImages)): ?>
                                                <div class="clinic-gallery mt-2">

                                                    <!-- Primary image -->
                                                    <a href="./inc/<?= htmlspecialchars($additionalImages[0]) ?>"
                                                        data-lightbox="clinic-<?= $doctor['id'] ?>"
                                                        data-title="<?= htmlspecialchars($doctor['clinic_name']) ?>">

                                                        <img src="./inc/<?= htmlspecialchars($additionalImages[0]) ?>"
                                                            alt="Clinic Main Image"
                                                            class="img-thumbnail main-gallery-img"
                                                            style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px;">
                                                    </a>

                                                    <!-- Thumbnails -->
                                                    <div class="thumb-gallery mt-1">
                                                        <?php foreach ($additionalImages as $index => $imgPath): ?>
                                                            <?php if ($index > 0): ?>
                                                                <a href="./inc/<?= htmlspecialchars($imgPath) ?>"
                                                                    data-lightbox="clinic-<?= $doctor['id'] ?>"
                                                                    data-title="<?= htmlspecialchars($doctor['clinic_name']) ?>">

                                                                    <img src="./inc/<?= htmlspecialchars($imgPath) ?>"
                                                                        alt="Thumbnail <?= $index ?>"
                                                                        class="img-thumbnail thumb-img"
                                                                        style="width: 35px; height: 35px; object-fit: cover; border-radius: 4px; margin-right: 3px;">
                                                                </a>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </div>

                                                </div>
                                            <?php endif; ?>

                                        <?php endif; ?>

                                    </td>
                                    <td><?= $doctor['email'] ?></td>
                                    <td><?= $doctor['phoneNumber'] ?></td>

                                    <td>
                                        <?php
                                        // Set badge class and text based on doctorStatus
                                        $statusBadgeClass = '';
                                        $statusText = '';
                                        switch ($doctor['clinic_status']) {
                                            case 'inactive':
                                                $statusBadgeClass = 'badge-danger';
                                                $statusText = 'Inactive';
                                                break;
                                            case 'active':
                                                $statusBadgeClass = 'badge-success';
                                                $statusText = 'Active';
                                                break;
                                            default:
                                                $statusBadgeClass = 'badge-secondary';
                                                $statusText = 'Unknown';
                                                break;
                                        }
                                        ?>
                                        <span class="badge <?= $statusBadgeClass ?>"><?= $statusText ?></span>
                                    </td>
                                    <td>
                                        <button class="btn btn-info btn-sm view-details-btn"
                                            data-toggle="modal"
                                            data-target="#doctorInfoModal"
                                            data-doctor-id="<?= $doctor['id'] ?>">
                                            <i class="fas fa-info-circle"></i>
                                        </button>
                                    </td>

                                    <td>
                                        <button class="btn btn-secondary btn-sm"
                                            onclick="showQrModal(
        '<?= addslashes($doctor['clinic_name']) ?>',
        '<?= addslashes($doctor['qr_code'] ?? '') ?>'
    )">
                                            <i class="fas fa-qrcode"></i>
                                        </button>

                                    </td>

                                    <?php if (isset($_SESSION["inv_usertype"]) && $_SESSION["inv_usertype"] == "admin"): ?>

                                        <td>
                                            <span class="username" style=""><?= $doctor['username'] ?></span>
                                            </button>
                                        </td>
                                        <td>
                                            <span class="password-hidden">********</span>
                                            <span class="password-visible" style="display:none;"><?= $doctor['password'] ?></span>
                                            <br> <button class="btn btn-sm btn-light toggle-password" data-id="${index}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                        <td>
                                            <div class="status-toggle">
                                                <?php if ($doctor['clinic_status'] == 'active'): ?>
                                                    <!-- Enable checkbox and check if status is active -->
                                                    <input type="checkbox" id="doctor_<?= $doctor['id'] ?>" class="check doctor-toggle" data-email="<?= $doctor['email'] ?>" data-name="<?= $doctor['clinic_name'] ?>" checked>
                                                    <label for="doctor_<?= $doctor['id'] ?>" class="checktoggle">checkbox</label>
                                                <?php else: ?>
                                                    <!-- Enable checkbox and uncheck if status is inactive -->
                                                    <input type="checkbox" id="doctor_<?= $doctor['id'] ?>" class="check doctor-toggle" data-email="<?= $doctor['email'] ?>" data-name="<?= $doctor['clinic_name'] ?>">
                                                    <label for="doctor_<?= $doctor['id'] ?>" class="checktoggle">checkbox</label>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <!-- Added the Login Report button -->
                                            <button class="btn btn-sm btn-primary login-report-btn" data-doctor-name="<?= $doctor['clinic_name'] ?>">
                                                <i class="fas fa-download"></i>
                                            </button>
                                            <a href="view_appointments.php?clinic=<?= $doctor['id'] ?>" class="btn btn-sm btn-success mt-1">
                                                <i class="fas fa-calendar-alt"></i>
                                            </a>
                                        </td>
                                    <?php endif; ?>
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
                    <h5 class="modal-title" id="doctorInfoModalLabel">Clinic Information</h5>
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
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="change-avatar">
                                                    <div class="profile-img">
                                                        <img id="profilePreview"
                                                            alt="Clinic Image" style="width: 120px; height: 120px; object-fit: cover;">
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="row">
                                                <!-- <div class="col-md-3" style="">
                                                    <label for="">Images</label>
                                                    <button type="button" class="btn btn-primary  w-100" onclick="imageModal()"><i class="fas fa-file-upload"></i></button>


                                                </div> -->

                                                <div class="col-sm-4" style="">
                                                    <label for="">Live Consult</label>
                                                    <div class="ml-2">
                                                        <input type="checkbox" name="liveConsult" id="liveConsult" data-toggle="toggle"
                                                            data-on="On" data-off="Off">
                                                    </div>
                                                </div>
                                                <div class="col-sm-5" style="">
                                                    <label for="">Location</label>
                                                    <div class="ml-2">
                                                        <input type="checkbox" name="location" id="location" checked
                                                            data-toggle="toggle" data-on="Urban" data-off="Rural">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 text-center">
                                            <div class="form-group">
                                                <div class="change-avatar">

                                                    <p class="text-muted" style="font-weight: bold;">Clinic ID - <span id="doctorCode"></span> </p>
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
                                                <input type="text" class="form-control" id="username" required placeholder="Enter username" oninput="validateUsername()">
                                                <div class="invalid-feedback">Username should not contain special characters.</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Email <span class="text-danger">*</span></label>
                                                <input type="email" id="email" class="form-control" required>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Phone Number <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control" required id="phone-number" maxlength="10" placeholder="Enter phone number" oninput="validatePhoneOrAadhaar()">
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
                                    <button type="button" id="addDocumentBtn" class="btn btn-info" onclick="addRow()">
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







                        </form>
                    </div>
                    <!-- Forward to Doctor Toggle -->

                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="qrModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="qrDoctorName">QR Code</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body text-center" id="qrModalBody">
                    <!-- QR image or message injected here -->
                </div>

                <div class="modal-footer justify-content-center">
                    <a id="qrDownloadBtn"
                        href="#"
                        class="btn btn-success"
                        download
                        style="display:none;">
                        <i class="fas fa-download"></i> Download QR
                    </a>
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
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
    <script src='src/jquery-customselect.js'></script>

    <link href='src/jquery-customselect.css' rel='stylesheet' />

    <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/themes/smoothness/jquery-ui.min.css"
        rel="stylesheet" type="text/css" />
    <!-- Lightbox CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
    <!-- Lightbox JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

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

        function showQrModal(doctorName, qrPath) {

            $('#qrDoctorName').text('QR Code - ' + doctorName);

            const body = $('#qrModalBody');
            const downloadBtn = $('#qrDownloadBtn');

            body.empty();
            downloadBtn.hide();

            if (typeof qrPath === 'string' && qrPath.length > 5) {

                const imgSrc = './inc/' + qrPath;

                body.append(`
            <img src="${imgSrc}"
                 alt="Doctor QR Code"
                 style="max-width:200px;margin-bottom:15px;">
        `);

                downloadBtn
                    .attr('href', imgSrc)
                    .attr('download', doctorName.replace(/\s+/g, '_') + '_QR.png')
                    .css('display', 'inline-block');

            } else {

                body.html(`
            <p class="text-danger font-weight-bold">
                QR code not found
            </p>
        `);
            }

            $('#qrModal').modal('show');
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
                            url: 'inc/clinicLoginUpdate.php',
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
    </script>


    <script>
        $(document).ready(function() {
            $('#boardingType').bootstrapToggle();
        });

        $(document).ready(function() {
            $('#location').bootstrapToggle();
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
                // const formData = new FormData();
                // formData.append('username', $('#username').val());
                // formData.append('email', $('input[type="email"]').val());
                // formData.append('firstName', $('#first-name').val());
                // formData.append('lastName', $('#last-name').val());
                // formData.append('phoneNumber', $('#phone-number').val());
                // formData.append('altPhoneNumber', $('#alt-phone-number').val());
                // formData.append('gender', $('select[name="gender"]').val());
                // formData.append('dob', $('input[type="date"]').val());
                // formData.append('regNumber', $('#aadhaar-number').val());
                // formData.append('bio', tinymce.get('bio').getContent());
                // formData.append('addressLine1', $('input[name="addressLine1"]').val());
                // formData.append('addressLine2', $('input[name="addressLine2"]').val());
                // formData.append('city', $('input[name="city"]').val());
                // formData.append('state', $('input[name="state"]').val());
                // formData.append('country', $('input[name="country"]').val());
                // formData.append('postalCode', $('input[name="postalCode"]').val());
                // formData.append('services', $('#services').val());
                // formData.append('specialist', $('#specialist').val());
                // formData.append('category', $('#category').val());
                // formData.append('education', JSON.stringify(getEducationData()));
                // formData.append('experience', JSON.stringify(getExperienceData()));
                // formData.append('clinicCode', $('#doctorCode').text());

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


                            },

                            // AJAX to updateDoctorProfile.php
                            // $.ajax({
                            //     url: 'inc/updateDoctorProfile.php',
                            //     type: 'POST',
                            //     data: formData,
                            //     processData: false,
                            //     contentType: false,
                            //     success: function(response) {
                            //         try {
                            //             const data = JSON.parse(response);
                            //             Swal.close();
                            //             if (data.status === 'success') {
                            //                 Swal.fire(
                            //                     'Edited!',
                            //                     'Doctor profile has been successfully updated.',
                            //                     'success'
                            //                 ).then(() => {
                            //                     location.reload();
                            //                 });
                            //             } else {
                            //                 Swal.fire(
                            //                     'Error',
                            //                     data.message || 'There was an error updating the profile. Please try again later.',
                            //                     'error'
                            //                 );
                            //             }
                            //         } catch (e) {
                            //             Swal.fire(
                            //                 'Error',
                            //                 'Invalid server response. Please try again later.',
                            //                 'error'
                            //             );
                            //         }
                            //     },
                            //     error: function() {
                            //         Swal.fire(
                            //             'Error',
                            //             'Unable to update the profile. Please try again later.',
                            //             'error'
                            //         );
                            //     },
                            // });
                        });
                        Swal.fire(
                            'Edited!',
                            'Doctor profile has been successfully updated.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    }
                });
            }


            // Function to gather education data

            // Function to enable or disable fields
            function toggleFields(enable) {
                const isReadOnly = !enable;
                $('#username').prop('readonly', isReadOnly);
                $('#email').prop('readonly', isReadOnly);

                $('#clinic-name').prop('readonly', isReadOnly);
                $('#phone-number').prop('readonly', isReadOnly);

                $('#alt-phone-number').prop('readonly', isReadOnly);


                tinymce.activeEditor.setMode(enable ? 'design' : 'readonly'); // Enable/disable TinyMCE editor
                $('input[name="addressLine1"]').prop('readonly', isReadOnly);
                $('input[name="addressLine2"]').prop('readonly', isReadOnly);
                $('input[name="city"]').prop('readonly', isReadOnly);
                $('input[name="state"]').prop('readonly', isReadOnly);
                $('input[name="country"]').prop('readonly', isReadOnly);
                $('input[name="postalCode"]').prop('readonly', isReadOnly);
                $('input[name="longitude"]').prop('readonly', isReadOnly);
                $('input[name="latitude"]').prop('readonly', isReadOnly);
                $('#services').tagsinput(enable ? 'enable' : 'disable'); // Enable/disable tagsinput for services
                $('#specialist').tagsinput(enable ? 'enable' : 'disable'); // Enable/disable tagsinput for specialist
                $('#category').prop('disabled', isReadOnly);


                $('#docContainer').find('input[type="text"], input[type="file"]').prop('disabled', isReadOnly);

                $('#other-doc-field').find('input[type="text"]').prop('disabled', isReadOnly);

                $('#addDocumentBtn').prop('disabled', isReadOnly);
                $('#docContainer').find('.btn-danger').prop('disabled', isReadOnly);


                // Handle dynamically added rows (education and experience)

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
                $('#clinic-name').val('');


                $('#alt-phone-number').val('');

                $('#last-name').val('');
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
                $('input[name="longitude"]').val('');
                $('input[name="latitude"]').val('');
                $('#services').tagsinput('removeAll'); // Clear the tagsinput for services
                $('#specialist').tagsinput('removeAll'); // Clear the tagsinput for specialist
                $('#category').val('');
                $('#docContainer').find('input[type="text"], input[type="file"]').val('');
                $('#docContainer').find('select').prop('selectedIndex', 0); // Reset select elements
                $("#imageTable tbody").empty(); // Removes all existing image rows

                // Clear the file input
                $("#imageInput").val('');
                // Send the doctor ID via Ajax to fetch detailed information
                $.ajax({
                    url: 'inc/fetchClinicDetails.php',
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
                            var userType = '<?php echo $_SESSION["inv_usertype"];  ?>'; // Fetch user type
                            var doctorStatus = doctorData.status;
                            if (userType === 'executive' && doctorStatus !== 'rejected') {
                                $('#edit-details-btn').prop('hidden', true);

                            } else {
                                $('#edit-details-btn').prop('disabled', false);
                            }
                            if (userType === 'executive' && doctorStatus == 'rejected') {
                                $('#resubmit-btn').show();

                            }
                            var doctorImg = doctorData.clinicImg;
                            var imageUrl = doctorImg && doctorImg.trim() !== "" ?
                                './inc/' + doctorImg :
                                'https://img.freepik.com/premium-vector/microbiologist-vector-character-illustration-flat-style_1033579-58239.jpg?ga=GA1.1.2046630838.1734788459&semt=ais_hybrid';

                            // Ensure the path is correct (Check if image is inside "images/")
                            if (!doctorImg.includes('images/')) {
                                imageUrl = './inc/' + doctorImg; // Adjust the path here if needed
                            }

                            // Update the profile image source
                            $('#profilePreview').attr('src', imageUrl);

                            // Map fields to the respective input fields
                            $('#doctorCode').text(doctorData.clinicCode || 'Not Available');
                            $('#username').val(doctorData.username || '');
                            $('#email').val(doctorData.email || '');
                            $('#clinic-name').val(doctorData.clinic_name || '');

                            $('#phone-number').val(doctorData.phoneNumber || '');
                            $('#alt-phone-number').val(doctorData.altphoneNumber || '');
                            if (doctorData.liveConsult === "on") {
                                $('#liveConsult').bootstrapToggle('on');
                            } else {
                                $('#liveConsult').bootstrapToggle('off');
                            }

                            // Set Location toggle
                            if (doctorData.location === "rural") {
                                $('#location').bootstrapToggle('off'); // Rural (off)
                            } else {
                                $('#location').bootstrapToggle('on'); // Urban (on)
                            }

                            var docContainer = $('#docContainer');
                            docContainer.empty(); // Clear previous rows

                            doctorData.documents.forEach(function(doc) {
                                var isDisabled = (doc.doc_type === "trade_license" || doc.doc_type === "registration_certificate") ? "disabled" : "";
                                var isOtherDoc = doc.doc_type === "others";
                                var trashButton = isDisabled ? "" : `<button type="button" disabled class="btn btn-danger" style="margin-top:32px;" onclick="removeRow(this)"><i class="fa fa-trash"></i></button>`;

                                var docHtml = `
    <div class="form-row w-100">
        <div class="col-md-4 mb-3">
            <label>Document Type</label><span style="color:red;">*</span>
            <select name="doctype[]" class="form-control" disabled>
                <option value="${doc.doc_type}" selected>${doc.doc_type.replace('_', ' ').toUpperCase()}</option>
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label>Document Number</label><span style="color:red;">*</span>
            <input type="text" class="form-control" name="docNo[]" value="${doc.doc_no}" placeholder="Doc No" ${isDisabled}>
        </div>
        <div class="col-md-3 mb-3">
            <label>Document</label><span style="color:red;">*</span>
              <a href="inc/${doc.doc_file}" target="_blank">View Document</a>
            <input type="file" class="form-control" name="doc[]" placeholder="Document" ${isDisabled}>
          
        </div>
        <div class="col-md-1">${trashButton}</div>
    </div>`;

                                // If the document is "others," include the extra input field
                                if (isOtherDoc) {
                                    docHtml += `
        <div class="form-row w-100 other-doc-field">
            <div class="col-md-3 mb-3">
                <label>Other Document</label>
                <input type="text" class="form-control" name="other_doc[]" value="${doc.other_doc}" placeholder="Specify Document">
            </div>
        </div>`;
                                }

                                docContainer.append(docHtml);
                            });


                            tinymce.get('bio').setContent(doctorData.bio || ''); // Set the bio content as HTML
                            $('input[name="addressLine1"]').val(doctorData.addressLine1 || '');
                            $('input[name="addressLine2"]').val(doctorData.addressLine2 || '');
                            $('input[name="city"]').val(doctorData.city || '');
                            $('input[name="state"]').val(doctorData.state || '');
                            $('input[name="country"]').val(doctorData.country || 'India');
                            $('input[name="postalCode"]').val(doctorData.postalCode || '');
                            $('input[name="longitude"]').val(doctorData.longitude || '');
                            $('input[name="latitude"]').val(doctorData.latitude || '');
                            var services = doctorData.services ? doctorData.services.split(',') : [];
                            services.forEach(function(service) {
                                $('#services').tagsinput('add', service.trim()); // Add each service tag
                            });

                            var specialists = doctorData.specialist ? doctorData.specialist.split(',') : [];
                            specialists.forEach(function(specialty) {
                                $('#specialist').tagsinput('add', specialty.trim()); // Add each tag
                            });

                            $('#category').val(doctorData.category || '');

                            // Auto-fill experience data

                            toggleFields(false);
                        }
                    },
                    error: function() {
                        alert('Error fetching doctor details!');
                    }
                });
            });

            $('.forward-toggle').change(function() {
                const $toggle = $(this);
                const isChecked = $toggle.is(':checked');
                const email = $toggle.data('email');
                const name = $toggle.data('name');
                const cc = $toggle.data('cliniccode');
                const username = $toggle.data('username');
                const id = $toggle.attr('id').split('_')[1]; // Extract the ID from the checkbox's id

                if (isChecked) {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: `Do you want to approve this application?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, forward it!',
                        cancelButtonText: 'No, cancel!',
                    }).then(result => {
                        if (result.isConfirmed) {
                            // Show loading Swal
                            Swal.fire({
                                title: 'Sending Confirmation',
                                text: 'Please wait while we process your request...',
                                icon: 'info',
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                willOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            // Send AJAX request
                            $.ajax({
                                url: 'inc/updateClinicStatus.php',
                                type: 'POST',
                                data: {
                                    email: email,
                                    name: name,
                                    id: id,
                                    clinicCode: cc,
                                    action: 'approve',
                                    username: username
                                },
                                dataType: 'json',
                                success: function(response) {
                                    Swal.close(); // Close loading Swal
                                    if (response.success) {

                                        $toggle.prop('checked', true); // Enable toggle

                                        // Update the doctor's status to 'forwarded' via another AJAX request
                                        Swal.fire({
                                            title: "Clinic Approved",
                                            text: "The clinic profile has been approved and a confirmation email has been sent.",
                                            icon: "success",
                                            confirmButtonText: "OK"
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                location.reload(); // Refresh the page after confirmation
                                            }
                                        });
                                    } else {
                                        Swal.fire(
                                            'Failed!',
                                            `Could not send email to ${name}.`,
                                            'error'
                                        );
                                        $toggle.prop('checked', false); // Disable toggle
                                    }
                                },
                                error: function() {
                                    Swal.close(); // Close loading Swal
                                    Swal.fire(
                                        'Error!',
                                        'An error occurred while sending the email.',
                                        'error'
                                    );
                                    $toggle.prop('checked', false); // Disable toggle
                                }
                            });
                        } else {
                            $toggle.prop('checked', false); // Revert toggle
                        }
                    });
                }
            });


        });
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
                        invalid - feedback
                        $('#profilePreview').attr('src', e.target.result);
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
        $(document).ready(function() {
            // Function to validate the form


            // Autocomplete functionality
            $('#services').autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "json/services.json", // Path to the JSON file
                        dataType: "json",
                        success: function(data) {
                            // Filter the results based on the search term
                            const filteredData = data.filter(service =>
                                service.service_name.toLowerCase().includes(request.term.toLowerCase())
                            );

                            // Map results to the format required by autocomplete
                            response(
                                filteredData.map(service => ({
                                    label: service.service_name,
                                    value: service.service_name,
                                    id: service.id,
                                    desc: service.service_desc,
                                    count: service.service_count,
                                }))
                            );
                        },
                        error: function() {
                            console.error("Failed to load services.json");
                        }
                    });
                },
                select: function(event, ui) {
                    // Add the selected item to tags input
                    $('#services').tagsinput('add', ui.item.label);
                    return false; // Prevent the default action
                },
            });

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
                    const imageInput = $('#imageInput')[0].files;
                    if (imageInput.length > 0) {
                        for (let i = 0; i < imageInput.length; i++) {
                            formData.append('additional_images[]', imageInput[i]);
                        }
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
                                icon: 'info',
                                showConfirmButton: false,
                                willClose: () => {
                                    // Send form data via AJAX to PHP backend
                                    $.ajax({
                                        url: 'inc/addClinicProfile.php',
                                        type: 'POST',
                                        data: formData,
                                        processData: false, // Make sure data is sent as FormData
                                        contentType: false, // Let the browser set the content type
                                        success: function(response) {
                                            try {
                                                // Parse the response JSON
                                                const data = JSON.parse(response);
                                                Swal.close();
                                                // Check if the response status is 'success'
                                                if (data.status === 'success') {
                                                    Swal.fire(
                                                        'Submitted!',
                                                        'Clinic profile has been submitted. Once approved by admin and verified by doctor, it will be live.',
                                                        'success'
                                                    ).then(() => {
                                                        // Reload the page after success
                                                        // location.reload();
                                                    });
                                                } else {
                                                    // If status is not success, show the error message from the response
                                                    Swal.fire(
                                                        'Error',
                                                        data.message || 'There was an error submitting the profile. Please try again later.',
                                                        'error'
                                                    );
                                                }
                                            } catch (e) {
                                                // In case of any error in JSON parsing
                                                Swal.fire(
                                                    'Error',
                                                    'There was an error processing the response. Please try again later.',
                                                    'error'
                                                );
                                            }
                                        },
                                        error: function(xhr, status, error) {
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




            // Function to gather education data
            // Function to gather education data with validation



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



        $(document).ready(function() {
            const imageTable = $('#imageTable tbody');
            const imageInput = $('#imageInput');
            const uploadButton = $('#uploadButton');

            imageInput.on('change', function(event) {
                const files = event.target.files;

                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        const imageUrl = e.target.result;
                        const newRow = `<tr>
      <td>${file.name}</td>
      <td><img src="${imageUrl}" alt="Uploaded Image" class="img-thumbnail"></td>
      <td><button class="btn btn-sm btn-danger remove-image">Remove</button></td>
    </tr>`;
                        imageTable.append(newRow); // Add new row without clearing others
                    };

                    reader.readAsDataURL(file);
                }
            });

            uploadButton.on('click', function() {
                // Handle upload logic here (e.g., send images to server using AJAX)
                console.log('Images uploaded (implementation required)');
            });

            imageTable.on('click', '.remove-image', function() {
                $(this).closest('tr').remove();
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