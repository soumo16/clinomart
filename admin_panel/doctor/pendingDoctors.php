<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
$usertype = $_SESSION["inv_usertype"];
$name = $_SESSION["inv_username"];

$executiveId = $_SESSION['inv_executiveId'] ?? null;
$userType = $_SESSION['userType'] ?? null;
$doctorCode = isset($_GET['doctorCode']) ? $_GET['doctorCode'] : null;

// Base WHERE clause to get pending or forwarded doctors
$whereClause = "WHERE (status = 'pending' OR status = 'forwarded' OR status = 'resubmitted')";

if ($userType === 'executive' && $executiveId) {
    // Modify query for executive users
    $query = "SELECT id, date_created, status, reason, doctorImg, CONCAT('Dr. ', firstName, ' ', lastName) AS doctorName, email, phoneNumber, regNumber, executiveId
              FROM doctors
              WHERE (status = 'pending' OR status = 'forwarded' OR status = 'resubmitted') AND executiveId = '$executiveId'";

    // If doctorCode is provided, filter the query further
    if ($doctorCode) {
        $query .= " AND doctorCode = '$doctorCode'";
    }

    $query .= " ORDER BY id DESC";
} else {
    // Default query for other user types
    $query = "SELECT id, date_created, status, reason, doctorImg, CONCAT('Dr. ', firstName, ' ', lastName) AS doctorName, email, phoneNumber, regNumber, qr_code
              FROM doctors
              WHERE status = 'pending' OR status = 'forwarded' OR status = 'resubmitted'";

    // If doctorCode is provided, filter the query
    if ($doctorCode) {
        $query .= " AND doctorCode = '$doctorCode'";
    }

    $query .= " ORDER BY id DESC";
}

$result = mysqli_query($conn, $query);

$doctors = [];
$longTermRows = [];
$currentDate = new DateTime();

while ($row = mysqli_fetch_assoc($result)) {
    $createdDate = new DateTime($row['date_created']);
    $interval = $createdDate->diff($currentDate)->days;

    if ($interval > 7) {
        $longTermRows[] = $row;
    } else {
        $doctors[] = $row;
    }
}
?>

<!-- Rest of your HTML/PHP code remains the same -->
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
                            <li class="breadcrumb-item active" aria-current="page">Pending Profiles</li>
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
                                <th>Reg Number </th>
                                <th>Profiled On</th>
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
                                                <img class="avatar-img rounded-circle" src="./inc/<?= $doctor['doctorImg'] ?>" alt="Doctor Image">
                                            </a>
                                            <a href="#"><?= $doctor['doctorName'] ?></a>
                                        </h2>
                                    </td>
                                    <td><?= $doctor['email'] ?></td>
                                    <td><?= $doctor['phoneNumber'] ?></td>
                                    <td><?= $doctor['regNumber'] ?></td>
                                    <td><?= $doctor['date_created'] ?></td>
                                    <td>
                                        <?php
                                        // Set badge class and text based on status
                                        $statusBadgeClass = '';
                                        $statusText = '';
                                        switch ($doctor['status']) {
                                            case 'pending':
                                                $statusBadgeClass = 'badge-warning text-dark';
                                                $statusText = 'Pending';
                                                break;

                                            case 'forwarded':
                                                $statusBadgeClass = 'badge-primary';
                                                $statusText = 'Forwarded';
                                                break;

                                            case 'resubmitted':
                                                $statusBadgeClass = 'badge-info'; // You can change color if needed
                                                $statusText = 'Resubmitted';
                                                break;

                                            default:
                                                // For all other statuses, show the status name with a default badge
                                                $statusBadgeClass = 'badge-secondary';
                                                $statusText = ucfirst($doctor['status']);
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
                                                    <input type="checkbox" id="status_<?= $doctor['id'] ?>" class="check forward-toggle" data-email="<?= $doctor['email'] ?>" data-name="<?= $doctor['doctorName'] ?>">
                                                    <label for="status_<?= $doctor['id'] ?>" class="checktoggle">checkbox</label>
                                                <?php else: ?>
                                                    <!-- Enable checkbox for other statuses -->
                                                    <input type="checkbox" id="status_<?= $doctor['id'] ?>" class="check forward-toggle" data-email="<?= $doctor['email'] ?>" data-name="<?= $doctor['doctorName'] ?>">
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
        <div class="accordion" id="pendingProfilesAccordion">
            <!-- Long Term Pending Profiles -->
            <div class="card">
                <div class="card-header" id="longTermHeading">
                    <h2 class="mb-0">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#longTermCollapse">
                            Long Term Pending Profiles (More than 7 days)
                        </button>
                    </h2>
                </div>
                <div id="longTermCollapse" class="collapse  " data-parent="#pendingProfilesAccordion">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="datatable table table-hover table-center mb-0">
                                <thead>
                                    <tr>
                                        <th>Full Name</th>
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th>Reg Number </th>
                                        <th>Profiled On</th>
                                        <th>Status</th>
                                        <th>Info</th>
                                        <th>QR Code</th>

                                        <?php if (isset($_SESSION["inv_usertype"]) && $_SESSION["inv_usertype"] == "admin"): ?>
                                            <th>Forward</th>

                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($longTermRows as $doctor): ?>
                                        <tr>
                                            <td>
                                                <h2 class="table-avatar">
                                                    <a href="#" class="avatar avatar-sm mr-2">
                                                        <img class="avatar-img rounded-circle" src="./inc/<?= $doctor['doctorImg'] ?>" alt="Doctor Image">
                                                    </a>
                                                    <a href="#"><?= $doctor['doctorName'] ?></a>
                                                </h2>
                                            </td>
                                            <td><?= $doctor['email'] ?></td>
                                            <td><?= $doctor['phoneNumber'] ?></td>
                                            <td><?= $doctor['regNumber'] ?></td>
                                            <td><?= $doctor['date_created'] ?></td>
                                            <td>
                                                <?php
                                                // Set badge class and text based on status
                                                $statusBadgeClass = '';
                                                $statusText = '';
                                                switch ($doctor['status']) {
                                                    case 'pending':
                                                        $statusBadgeClass = 'badge-warning text-dark';
                                                        $statusText = 'Pending';
                                                        break;
                                                    case 'forwarded':
                                                        $statusBadgeClass = 'badge-primary';
                                                        $statusText = 'Forwarded';
                                                        break;
                                                    default:
                                                        // For all other statuses, show the status name with a default badge
                                                        $statusBadgeClass = 'badge-secondary';
                                                        $statusText = ucfirst($doctor['status']);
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
        '<?= addslashes($doctor['doctorName']) ?>',
        '<?= addslashes($doctor['qr_code'] ?? '') ?>'
    )">
                                                    <i class="fas fa-qrcode"></i>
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
                                                            <input type="checkbox" id="status_<?= $doctor['id'] ?>" class="check forward-toggle" data-email="<?= $doctor['email'] ?>" data-name="<?= $doctor['doctorName'] ?>">
                                                            <label for="status_<?= $doctor['id'] ?>" class="checktoggle">checkbox</label>
                                                        <?php else: ?>
                                                            <!-- Enable checkbox for other statuses -->
                                                            <input type="checkbox" id="status_<?= $doctor['id'] ?>" class="check forward-toggle" data-email="<?= $doctor['email'] ?>" data-name="<?= $doctor['doctorName'] ?>">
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

            <!-- Recently Pending Profiles -->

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
                                                <label for="phone-number">WhatsApp Number <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control" id="whatsapp-number" maxlength="10" placeholder="Enter whatsapp number" oninput="validatePhoneOrAadhaar()">
                                                <div class="invalid-feedback">Whatsapp number should be exactly 10 digits.</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="gender">Gender</label>
                                                <select name="gender" class="form-control" id="gender">
                                                    <option>Male</option>
                                                    <option>Female</option>
                                                    <option>Others</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-0">
                                                <label for="dob">Date of Birth</label>
                                                <input type="date" class="form-control" id="dob">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="aadhaar-number">Reg Number <span class="text-danger">*</span></label>
                                                <input type="text" required class="form-control" id="aadhaar-number" maxlength="12" placeholder="Enter Reg Number " oninput="validatePhoneOrAadhaar()">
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

    <!-- QR Code Modal -->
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
                formData.append('whatsappNumber', $('#whatsapp-number').val());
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

                        // ✅ Show loading Swal before AJAX
                        Swal.fire({
                            title: 'Updating...',
                            text: 'Please wait while we update the doctor profile.',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading(); // built-in spinner
                            }
                        });

                        // ✅ Send AJAX now
                        $.ajax({
                            url: 'inc/updateDoctorProfile.php',
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                                Swal.close(); // hide loading swal first

                                try {
                                    const data = JSON.parse(response);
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
                                Swal.close();
                                Swal.fire(
                                    'Error',
                                    'Unable to update the profile. Please try again later.',
                                    'error'
                                );
                            }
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
                $('#whatsapp-number').prop('readonly', isReadOnly);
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
                $(".education-info").empty(); // Clear old education rows
                $(".experience-info").empty(); // Clear old experience rows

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
                            $('#whatsapp-number').val(doctorData.whatsappNumber || '');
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
                                        ).then((result) => {
                                            // Reload the page after user clicks OK
                                            location.reload();
                                        });
                                        $toggle.prop('checked', true); // Enable toggle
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