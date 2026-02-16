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

$doctorCode = isset($_GET['clinicCode']) ? $_GET['clinicCode'] : null;

if ($userType === 'executive' && $executiveId) {
    // Modify query for executive users
    $query = "SELECT id, status, reason, clinicImg, clinic_name, email, phoneNumber,  executiveId,clinicCode
              FROM clinics
              WHERE executive_id = '$executiveId'";

    // If doctorCode is provided, filter the query further
    if ($doctorCode) {
        $query .= " AND clinicCode = '$doctorCode'";
    }

    $query .= " ORDER BY id DESC";
} else {
    // Default query for other user types
    $query = "SELECT id, status, reason, clinicImg, clinic_name, email, phoneNumber,clinicCode
              FROM clinics";

    // If doctorCode is provided, filter the query
    if ($doctorCode) {
        $query .= " WHERE clinicCode = '$doctorCode'";
    }

    $query .= " ORDER BY id DESC";
}

$result = mysqli_query($conn, $query);

$doctors = [];
while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = $row;
}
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
                                <a href="#">Clinics</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Clinic Profiles</li>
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
                                <th>Clinic</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Code</th>
                                <th>Status</th>
                                <th>Info</th>
                                <?php if (isset($_SESSION["inv_usertype"]) && $_SESSION["inv_usertype"] == "admin"): ?>
                                    <th>Forward</th>

                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($doctors as $doctor): ?>
                                <tr>
                                    <td>
                                        <h2 class="table-avatar">
                                            <a href="#" class="avatar avatar-sm mr-2">
                                                <img class="avatar-img rounded-circle" src="./inc/<?= $doctor['clinicImg'] ?>" alt="Doctor Image">
                                            </a>
                                            <a href="#"><?= $doctor['clinic_name'] ?></a>
                                        </h2>
                                    </td>
                                    <td><?= $doctor['email'] ?></td>
                                    <td><?= $doctor['phoneNumber'] ?></td>
                                    <td><?= $doctor['clinicCode'] ?></td>
                                    <td>
                                        <?php
                                        // Set badge class and text based on status
                                        $statusBadgeClass = '';
                                        $statusText = '';
                                        switch ($doctor['status']) {
                                            case 'rejected':
                                                $statusBadgeClass = 'badge-danger';
                                                $statusText = 'Rejected';
                                                break;
                                            case 'pending':
                                                $statusBadgeClass = 'badge-warning text-dark';
                                                $statusText = 'Pending';
                                                break;
                                            case 'approved':
                                                $statusBadgeClass = 'badge-success';
                                                $statusText = 'Approved';
                                                break;
                                            case 'resubmitted':
                                                $statusBadgeClass = 'badge-info';
                                                $statusText = 'Resubmitted';
                                                break;
                                            case 'forwarded': // New case for forwarded status
                                                $statusBadgeClass = 'badge-primary'; // Set a primary badge for forwarded
                                                $statusText = 'Forwarded';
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
                                    <?php if (isset($_SESSION["inv_usertype"]) && $_SESSION["inv_usertype"] == "admin"): ?>
                                        <td>
                                            <div class="status-toggle">
                                                <?php if ($doctor['status'] == 'approved'): ?>
                                                    <!-- Disable checkbox if status is approved and check it -->
                                                    <input type="checkbox" id="status_<?= $doctor['id'] ?>" class="check forward-toggle" data-email="<?= $doctor['email'] ?>" data-name="<?= $doctor['doctorName'] ?>" checked disabled>
                                                    <label for="status_<?= $doctor['id'] ?>" class="checktoggle">checkbox</label>
                                                <?php elseif ($doctor['status'] == 'rejected'): ?>
                                                    <!-- Show NA and rejection icon if status is rejected -->

                                                    <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#rejectionModal_<?= $doctor['id'] ?>">Reason</button>

                                                    <!-- Modal for rejection reason -->
                                                    <div class="modal fade" id="rejectionModal_<?= $doctor['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="rejectionModalLabel_<?= $doctor['id'] ?>" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="rejectionModalLabel_<?= $doctor['id'] ?>">Rejection Reason</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <!-- Static rejection reason -->
                                                                    Reason: <strong><?= $doctor['reason'] ?></strong>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                <?php elseif ($doctor['status'] == 'forwarded'): ?>
                                                    <!-- Enable checkbox and allow toggle for forwarded status -->
                                                    <input type="checkbox" id="status_<?= $doctor['id'] ?>" class="check forward-toggle" data-email="<?= $doctor['email'] ?>" data-name="<?= $doctor['clinic_name'] ?>">
                                                    <label for="status_<?= $doctor['id'] ?>" class="checktoggle">checkbox</label>
                                                <?php else: ?>
                                                    <!-- Enable checkbox for other statuses -->
                                                    <input type="checkbox" id="status_<?= $doctor['id'] ?>" class="check forward-toggle" data-email="<?= $doctor['email'] ?>" data-name="<?= $doctor['clinic_name'] ?>">
                                                    <label for="status_<?= $doctor['id'] ?>" class="checktoggle">checkbox</label>
                                                <?php endif; ?>
                                            </div>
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
                                                <input type="text" class="form-control" id="username" required placeholder="Enter username" oninput="validateUsername()">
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
        // function viewImage(id) {
        //     $.ajax({
        //         type: "POST",
        //         url: "inc/fetchImage.php",
        //         data: {
        //             id: id
        //         },
        //         success: function(response) {
        //             //var res = JSON.parse(response);

        //             $("#imageModal .content").html(response); // Ensure you're using res.data or the correct field
        //             $("#imageModal").modal('show');



        //         },
        //         error: function() {
        //             toastr.error('Error fetching invoice details:', error);
        //         }
        //     });
        // }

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

                            // Auto-fill experience data

                            // toggleFields(false);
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
                const id = $toggle.attr('id').split('_')[1]; // Extract the ID from the checkbox's id

                if (isChecked) {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: `Do you want to forward this application and send a verification email to ${name}?`,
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
                                url: 'inc/sendFakeVerification.php',
                                type: 'POST',
                                data: {
                                    email: email,
                                    name: name,
                                    id: id // Pass the ID along with the email and name
                                },
                                dataType: 'json',
                                success: function(response) {
                                    Swal.close(); // Close loading Swal
                                    if (response.success) {
                                        Swal.fire(
                                            'Forwarded!',
                                            `Verification email sent to ${name}.`,
                                            'success'
                                        );
                                        $toggle.prop('checked', true); // Enable toggle

                                        // Update the doctor's status to 'forwarded' via another AJAX request
                                        $.ajax({
                                            url: 'updateDoctorStatus.php',
                                            type: 'POST',
                                            data: {
                                                id: id,
                                                status: 'forwarded'
                                            },
                                            success: function() {
                                                console.log('Doctor status updated to forwarded.');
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