<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
$usertype = $_SESSION["inv_usertype"];
$name = $_SESSION["inv_username"];

$executiveId = $_SESSION['inv_executiveId'] ?? null;
$userType = $_SESSION['userType'] ?? null;

// Check if clinic_order column exists, if not add it
$checkColumn = "SHOW COLUMNS FROM clinics LIKE 'clinic_order'";
$columnResult = mysqli_query($conn, $checkColumn);
$hasOrderColumn = (mysqli_num_rows($columnResult) > 0);

if (!$hasOrderColumn) {
    $addColumn = "ALTER TABLE clinics ADD COLUMN clinic_order INT DEFAULT 999 AFTER id";
    if (mysqli_query($conn, $addColumn)) {
        // Initialize order values - all clinics start at 999 (other clinics)
        $initOrder = "UPDATE clinics SET clinic_order = 999 WHERE status = 'approved'";
        mysqli_query($conn, $initOrder);
    }
}

// Handle save order request
if (isset($_POST['save_order']) && $_POST['save_order'] == '1') {
    $orderedClinics = json_decode($_POST['ordered_clinics'], true);

    if (is_array($orderedClinics) && !empty($orderedClinics)) {
        $counter = 1;
        foreach ($orderedClinics as $clinicId) {
            $clinicId = intval($clinicId);
            $update = "UPDATE clinics SET clinic_order = $counter WHERE id = $clinicId";
            mysqli_query($conn, $update);
            $counter++;
        }

        // Set order to 999 for clinics not in the top 20 list
        $top20Ids = implode(',', array_map('intval', $orderedClinics));
        if (!empty($top20Ids)) {
            $resetOthers = "UPDATE clinics SET clinic_order = 999 WHERE id NOT IN ($top20Ids) AND status = 'approved'";
            mysqli_query($conn, $resetOthers);
        }

        $successMessage = "Clinic order saved successfully!";
    }
}

if ($userType === 'executive' && $executiveId) {
    $query = "SELECT id, status, clinicImg,clinic_status,username,password, qr_code, clinic_name, email, phoneNumber, additional_images, executive_id, COALESCE(clinic_order, 999) as clinic_order
              FROM clinics
              WHERE executive_id = '$executiveId' AND status = 'approved'
              ORDER BY clinic_order ASC, id DESC";
} else {
    $query = "SELECT id, status, clinicImg,clinic_status,username,password, clinic_name, email, qr_code, phoneNumber, additional_images, COALESCE(clinic_order, 999) as clinic_order
              FROM clinics
              WHERE status = 'approved'
              ORDER BY clinic_order ASC, id DESC";
}

$result = mysqli_query($conn, $query);

$clinics = [];
while ($row = mysqli_fetch_assoc($result)) {
    $clinics[] = $row;
}

// Separate top 20 clinics (order < 999) from others
$top20Clinics = array_filter($clinics, function ($d) {
    return $d['clinic_order'] < 999;
});
$otherClinics = array_filter($clinics, function ($d) {
    return $d['clinic_order'] >= 999;
});

// Sort top20 by order
usort($top20Clinics, function ($a, $b) {
    return $a['clinic_order'] - $b['clinic_order'];
});

?>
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

    .clinic-card {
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

    .clinic-card:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .clinic-card.dragging {
        opacity: 0.5;
        cursor: grabbing;
    }

    .clinic-card .drag-handle {
        color: #adb5bd;
        margin-right: 10px;
        cursor: grab;
    }

    .clinic-card .clinic-info {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .clinic-card .clinic-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }

    .clinic-card .clinic-name {
        font-weight: 500;
        color: #333;
    }

    .clinic-card .checkbox-col {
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
                                <a href="/doctors">Clinics</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Live Clinics</li>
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
                    <input type="hidden" name="ordered_clinics" id="ordered_clinics" value="">

                    <!-- Top 20 Section -->
                    <div class="top20-section">
                        <h5>
                            <i class="fas fa-star"></i> Top 20 Clinics
                            <span class="top20-count" id="top20Count"><?= count($top20Clinics) ?>/20</span>
                        </h5>
                        <p class="text-muted small mb-3">Drag to reorder. Click checkbox to remove from Top 20.</p>
                        <div id="top20List" class="sortable-list">
                            <?php if (empty($top20Clinics)): ?>
                                <p class="text-muted text-center py-4">No clinics in Top 20. Select clinics from below to add them.</p>
                            <?php else: ?>
                                <?php foreach ($top20Clinics as $index => $clinic): ?>
                                    <div class="clinic-card" data-clinic-id="<?= $clinic['id'] ?>">
                                        <span class="drag-handle"><i class="fas fa-grip-vertical"></i></span>
                                        <div class="clinic-info">
                                            <img class="avatar-img rounded-circle clinic-avatar" src="./inc/<?= $clinic['clinicImg'] ?>" alt="Clinic Image">
                                            <span class="clinic-name"><?= htmlspecialchars($clinic['clinic_name']) ?></span>
                                        </div>
                                        <div class="checkbox-col">
                                            <input type="checkbox" class="top20-checkbox" checked data-clinic-id="<?= $clinic['id'] ?>">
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

                    <!-- Other Clinics Section -->
                    <div class="other-section">
                        <h5><i class="fas fa-list"></i> Other Clinics</h5>
                        <p class="text-muted small mb-3">Click checkbox to add to Top 20.</p>
                        <div id="otherList">
                            <?php if (empty($otherClinics)): ?>
                                <p class="text-muted text-center py-4">No other clinics available.</p>
                            <?php else: ?>
                                <?php foreach ($otherClinics as $clinic): ?>
                                    <div class="clinic-card" data-clinic-id="<?= $clinic['id'] ?>">
                                        <span class="drag-handle" style="visibility: hidden;"><i class="fas fa-grip-vertical"></i></span>
                                        <div class="clinic-info">
                                            <img class="avatar-img rounded-circle clinic-avatar" src="./inc/<?= $clinic['clinicImg'] ?>" alt="Clinic Image">
                                            <span class="clinic-name"><?= htmlspecialchars($clinic['clinic_name']) ?></span>
                                        </div>
                                        <div class="checkbox-col">
                                            <input type="checkbox" class="top20-checkbox" data-clinic-id="<?= $clinic['id'] ?>">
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

    <!-- Existing modals and footer -->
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
                            <!-- ... existing form content ... -->
                        </form>
                    </div>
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
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize sortable for top 20 list
            $("#top20List").sortable({
                handle: '.drag-handle',
                placeholder: 'clinic-card',
                tolerance: 'pointer',
                update: function(event, ui) {
                    updateTop20Count();
                }
            });

            // Handle checkbox changes
            $(document).on('change', '.top20-checkbox', function() {
                var clinicId = $(this).data('clinic-id');
                var $card = $(this).closest('.clinic-card');

                if ($(this).is(':checked')) {
                    // Move to top 20
                    $card.detach();
                    $('#top20List').append($card);
                    $card.find('.drag-handle').html('<i class="fas fa-grip-vertical"></i>').css('visibility', 'visible');
                    $('#top20List').sortable('refresh');
                } else {
                    // Move to other clinics
                    $card.detach();
                    $('#otherList').append($card);
                    $card.find('.drag-handle').html('<i class="fas fa-grip-vertical"></i>').css('visibility', 'hidden');
                    $('#otherList').sortable('refresh');
                }

                updateTop20Count();
            });

            // Update top 20 count
            function updateTop20Count() {
                var count = $('#top20List .clinic-card').length;
                $('#top20Count').text(count + '/20');

                if (count > 20) {
                    $('#top20Count').css('background', '#dc3545');
                } else {
                    $('#top20Count').css('background', '#007bff');
                }
            }

            // Save order button
            $('#saveOrderBtn').click(function() {
                var top20Cards = $('#top20List .clinic-card');

                var orderedClinics = [];

                // Get ordered IDs from top 20 ONLY (checked clinics)
                top20Cards.each(function() {
                    orderedClinics.push($(this).data('clinic-id'));
                });

                $('#ordered_clinics').val(JSON.stringify(orderedClinics));

                // Check if more than 20
                if (top20Cards.length > 20) {
                    Swal.fire({
                        title: 'Warning',
                        text: 'You have selected ' + top20Cards.length + ' clinics for Top 20. Only the first 20 will appear as top clinics. Continue?',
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
                            'Clinic order has been saved successfully.',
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