<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
$usertype = $_SESSION["inv_usertype"];
$name = $_SESSION["inv_username"];

$executiveId = $_SESSION['inv_executiveId'] ?? null;
$userType = $_SESSION['userType'] ?? null;

// Check if doctor_order column exists, if not add it
$checkColumn = "SHOW COLUMNS FROM doctors LIKE 'doctor_order'";
$columnResult = mysqli_query($conn, $checkColumn);
$hasOrderColumn = (mysqli_num_rows($columnResult) > 0);

if (!$hasOrderColumn) {
    $addColumn = "ALTER TABLE doctors ADD COLUMN doctor_order INT DEFAULT 999 AFTER id";
    if (mysqli_query($conn, $addColumn)) {
        // Initialize order values - all doctors start at 999 (other doctors)
        $initOrder = "UPDATE doctors SET doctor_order = 999 WHERE status = 'approved'";
        mysqli_query($conn, $initOrder);
    }
}

// Handle save order request
if (isset($_POST['save_order']) && $_POST['save_order'] == '1') {
    $orderedDoctors = json_decode($_POST['ordered_doctors'], true);

    if (is_array($orderedDoctors) && !empty($orderedDoctors)) {
        $counter = 1;
        foreach ($orderedDoctors as $doctorId) {
            $doctorId = intval($doctorId);
            $update = "UPDATE doctors SET doctor_order = $counter WHERE id = $doctorId";
            mysqli_query($conn, $update);
            $counter++;
        }

        // Set order to 999 for doctors not in the top 20 list
        $top20Ids = implode(',', array_map('intval', $orderedDoctors));
        if (!empty($top20Ids)) {
            $resetOthers = "UPDATE doctors SET doctor_order = 999 WHERE id NOT IN ($top20Ids) AND status = 'approved'";
            mysqli_query($conn, $resetOthers);
        }

        $successMessage = "Doctor order saved successfully!";
    }
}

if ($userType === 'executive' && $executiveId) {
    $query = "SELECT id, status, qr_code, doctorImg,doctorStatus,username,password, CONCAT('Dr. ', firstName, ' ', lastName) AS doctorName, email, phoneNumber, regNumber, executiveId, COALESCE(doctor_order, 999) as doctor_order
              FROM doctors
              WHERE executiveId = '$executiveId' AND status = 'approved'
              ORDER BY doctor_order ASC, id DESC";
} else {
    $query = "SELECT id, status, qr_code, doctorImg,doctorStatus,username,password, CONCAT('Dr. ', firstName, ' ', lastName) AS doctorName, email, phoneNumber, regNumber, COALESCE(doctor_order, 999) as doctor_order
              FROM doctors
              WHERE status = 'approved'
              ORDER BY doctor_order ASC, id DESC";
}

$result = mysqli_query($conn, $query);

$doctors = [];
while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = $row;
}

// Separate top 20 doctors (order < 999) from others
$top20Doctors = array_filter($doctors, function ($d) {
    return $d['doctor_order'] < 999;
});
$otherDoctors = array_filter($doctors, function ($d) {
    return $d['doctor_order'] >= 999;
});

// Sort top20 by order
usort($top20Doctors, function ($a, $b) {
    return $a['doctor_order'] - $b['doctor_order'];
});

?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/themes/base/jquery-ui.css" type="text/css" media="all" />

<style>
    .top20-section {
        background: #f8f9fa;
        border: 2px solid #007bff;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .top20-section h5 {
        color: #007bff;
        margin-bottom: 15px;
    }

    .other-section {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
    }

    .other-section h5 {
        color: #6c757d;
        margin-bottom: 15px;
    }

    .doctor-card {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 10px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        cursor: grab;
        transition: all 0.2s;
    }

    .doctor-card:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .doctor-card.dragging {
        opacity: 0.5;
        cursor: grabbing;
    }

    .doctor-card.ui-sortable-helper {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
    }

    .doctor-card .drag-handle {
        color: #adb5bd;
        margin-right: 10px;
        cursor: grab;
    }

    .doctor-card .doctor-info {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .doctor-card .doctor-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }

    .doctor-card .doctor-name {
        font-weight: 500;
        color: #333;
    }

    .doctor-card .checkbox-col {
        margin-left: 10px;
    }

    .top20-checkbox {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .btn-save-order {
        background: #28a745;
        color: #fff;
        border: none;
        padding: 10px 25px;
        border-radius: 5px;
        font-size: 14px;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-save-order:hover {
        background: #218838;
    }

    .top20-count {
        background: #007bff;
        color: #fff;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 12px;
        margin-left: 10px;
    }
</style>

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

        <?php if (isset($successMessage)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $successMessage ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form id="orderForm" method="POST">
                    <input type="hidden" name="save_order" value="1">
                    <input type="hidden" name="ordered_doctors" id="ordered_doctors" value="">

                    <!-- Top 20 Section -->
                    <div class="top20-section">
                        <h5>
                            <i class="fas fa-star"></i> Top 20 Doctors
                            <span class="top20-count" id="top20Count"><?= count($top20Doctors) ?>/20</span>
                        </h5>
                        <p class="text-muted small mb-3">Drag to reorder. Click checkbox to remove from Top 20.</p>
                        <div id="top20List" class="sortable-list">
                            <?php if (empty($top20Doctors)): ?>
                                <p class="text-muted text-center py-4">No doctors in Top 20. Select doctors from below to add them.</p>
                            <?php else: ?>
                                <?php foreach ($top20Doctors as $index => $doctor): ?>
                                    <div class="doctor-card" data-doctor-id="<?= $doctor['id'] ?>">
                                        <span class="drag-handle"><i class="fas fa-grip-vertical"></i></span>
                                        <div class="doctor-info">
                                            <img class="avatar-img rounded-circle doctor-avatar" src="./inc/<?= $doctor['doctorImg'] ?>" alt="Doctor Image">
                                            <span class="doctor-name"><?= $doctor['doctorName'] ?></span>
                                        </div>
                                        <div class="checkbox-col">
                                            <input type="checkbox" class="top20-checkbox" checked data-doctor-id="<?= $doctor['id'] ?>">
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="text-center mb-4">
                        <button type="button" class="btn-save-order" id="saveOrderBtn">
                            <i class="fas fa-save"></i> Save Order
                        </button>
                    </div>

                    <!-- Other Doctors Section -->
                    <div class="other-section">
                        <h5><i class="fas fa-list"></i> Other Doctors</h5>
                        <p class="text-muted small mb-3">Click checkbox to add to Top 20.</p>
                        <div id="otherList">
                            <input type="text"
                                id="doctorSearch"
                                class="form-control mb-3"
                                placeholder="🔍 Search doctor by name...">

                            <?php if (empty($otherDoctors)): ?>
                                <p class="text-muted text-center py-4">No other doctors available.</p>
                            <?php else: ?>
                                <?php foreach ($otherDoctors as $doctor): ?>
                                    <div class="doctor-card" data-doctor-id="<?= $doctor['id'] ?>">
                                        <span class="drag-handle" style="visibility: hidden;"><i class="fas fa-grip-vertical"></i></span>
                                        <div class="doctor-info">
                                            <img class="avatar-img rounded-circle doctor-avatar" src="./inc/<?= $doctor['doctorImg'] ?>" alt="Doctor Image">
                                            <span class="doctor-name"><?= $doctor['doctorName'] ?></span>
                                        </div>
                                        <div class="checkbox-col">
                                            <input type="checkbox" class="top20-checkbox" data-doctor-id="<?= $doctor['id'] ?>">
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Doctor Info Modal -->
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
                                                <input type="text" required class="form-control" id="aadhaar-number" placeholder="Enter Registration number" oninput="validatePhoneOrAadhaar()">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">About Doctor <span class="text-danger">*</span></h4>
                                    <div class="form-group mb-0">
                                        <textarea id="bio" name="bio" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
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
                            <div class="submit-section submit-btn-bottom">
                                <button type="button" class="btn btn-warning text-white submit-btn mb-3" id="edit-details-btn">
                                    <i class="fa fa-edit"></i> Edit Details
                                </button>
                                <button type="button" class="btn btn-warning text-white submit-btn mb-3" id="save-details-btn" style="display:none;">
                                    <i class="fa fa-save"></i> Save Details
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- QR Modal -->
    <div class="modal fade" id="qrModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="qrDoctorName">QR Code</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center" id="qrModalBody"></div>
                <div class="modal-footer justify-content-center">
                    <a id="qrDownloadBtn" href="#" class="btn btn-success" download style="display:none;">
                        <i class="fas fa-download"></i> Download QR
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include('../footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>

    <script>
        document.getElementById('doctorSearch').addEventListener('keyup', function() {
            let searchValue = this.value.toLowerCase();
            let doctors = document.querySelectorAll('#otherList .doctor-card');

            doctors.forEach(function(card) {
                let name = card.querySelector('.doctor-name').textContent.toLowerCase();
                card.style.display = name.includes(searchValue) ? 'flex' : 'none';
            });
        });
        $(document).ready(function() {
            // Initialize sortable for top 20 list
            $("#top20List").sortable({
                handle: '.drag-handle',
                placeholder: 'doctor-card',
                tolerance: 'pointer',
                update: function(event, ui) {
                    updateTop20Count();
                }
            });

            // Handle checkbox changes
            $(document).on('change', '.top20-checkbox', function() {
                var doctorId = $(this).data('doctor-id');
                var $card = $(this).closest('.doctor-card');

                if ($(this).is(':checked')) {
                    // Move to top 20
                    $card.detach();
                    $('#top20List').append($card);
                    $card.find('.drag-handle').html('<i class="fas fa-grip-vertical"></i>').css('visibility', 'visible');
                    $('#top20List').sortable('refresh');
                } else {
                    // Move to other doctors
                    $card.detach();
                    $('#otherList').append($card);
                    $card.find('.drag-handle').html('<i class="fas fa-grip-vertical"></i>').css('visibility', 'hidden');
                    $('#otherList').sortable('refresh');
                }

                updateTop20Count();
            });

            // Update top 20 count
            function updateTop20Count() {
                var count = $('#top20List .doctor-card').length;
                $('#top20Count').text(count + '/20');

                if (count > 20) {
                    $('#top20Count').css('background', '#dc3545');
                } else {
                    $('#top20Count').css('background', '#007bff');
                }
            }

            // Save order button
            $('#saveOrderBtn').click(function() {
                var top20Cards = $('#top20List .doctor-card');

                var orderedDoctors = [];

                // Get ordered IDs from top 20 ONLY (checked doctors)
                top20Cards.each(function() {
                    orderedDoctors.push($(this).data('doctor-id'));
                });

                $('#ordered_doctors').val(JSON.stringify(orderedDoctors));

                // Check if more than 20
                if (top20Cards.length > 20) {
                    Swal.fire({
                        title: 'Warning',
                        text: 'You have selected ' + top20Cards.length + ' doctors for Top 20. Only the first 20 will appear as top doctors. Continue?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, Save',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            submitForm();
                        }
                    });
                } else {
                    submitForm();
                }
            });

            function submitForm() {
                Swal.fire({
                    title: 'Saving...',
                    text: 'Please wait while we save the order.',
                    icon: 'info',
                    showConfirmButton: false,
                    allowOutsideClick: false
                });

                $.ajax({
                    url: '',
                    type: 'POST',
                    data: $('#orderForm').serialize(),
                    success: function(response) {
                        Swal.close();
                        Swal.fire(
                            'Success!',
                            'Doctor order has been saved successfully.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    },
                    error: function() {
                        Swal.close();
                        Swal.fire(
                            'Error!',
                            'An error occurred while saving the order.',
                            'error'
                        );
                    }
                });
            }

            // Initialize count on page load
            updateTop20Count();
        });
    </script>