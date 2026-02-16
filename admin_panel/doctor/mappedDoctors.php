<?php
session_start();
include_once("../config/config.php");
include_once("../sessionValidation.php");

// Redirect if user is not admin
if (!isset($_SESSION['inv_usertype']) || $_SESSION['inv_usertype'] !== 'admin') {
    header("Location: ../dashboard-executive.php");
    exit();
}

// Now include header AFTER validation
include('../header.php');

$usertype = $_SESSION["inv_usertype"];
$name     = $_SESSION["inv_username"];

$executiveId = $_SESSION['inv_executiveId'] ?? null;
$userType    = $_SESSION['userType'] ?? null;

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
                                <a href="/dashboard"><i class="fas fa-home"></i></a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="/doctors">Doctors</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Mapped Profiles
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="card">
            <div class="card-body">

                <!-- Tabs -->
                <ul class="nav nav-tabs mb-3" id="doctorTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="pending-tab" data-toggle="tab"
                            href="#pending" role="tab">
                            Pending
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="approved-tab" data-toggle="tab"
                            href="#approved" role="tab">
                            Active
                        </a>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content">

                    <!-- Pending Tab -->
                    <div class="tab-pane fade show active" id="pending" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover table-center mb-0" id="">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Doctor Photo</th>
                                        <th>Doctor Name</th>
                                        <th>Clinic Name</th>
                                        <th>Fees</th>

                                        <th>Status</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody id="pendingDoctorTableBody">
                                    <tr>
                                        <td colspan="5" class="">
                                            Loading pending doctors...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Approved Tab -->
                    <div class="tab-pane fade" id="approved" role="tabpanel">
                        <div class="table-responsive">
                            <table class=" table table-hover table-center mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Doctor Photo</th>
                                        <th>Doctor Name</th>
                                        <th>Clinic Name</th>
                                        <th>Fees</th>
                                        <th>Status</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody id="approvedDoctorTableBody">
                                    <tr>
                                        <td colspan="5" class="">
                                            Loading approved doctors...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
                <!-- /Tab Content -->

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
        function fetchMappedDoctors() {
            $.ajax({
                url: "inc/fetchMappedDoctors.php",
                type: "GET",
                dataType: "json",
                success: function(response) {

                    let pendingHtml = '';
                    let approvedHtml = '';
                    let p = 1,
                        a = 1;

                    if (response.status === 'success') {

                        response.data.forEach(row => {

                            let actionBtn = '';

                            // 🔹 Pending → Approve
                            if (row.status === 'pending') {
                                actionBtn = `
                            <button class="btn btn-success btn-sm approveDoctor"
                                    data-id="${row.id}">
                                <i class="fa fa-check"></i> Approve
                            </button>
                        `;
                            }

                            // 🔹 Active doctors
                            if (row.status === 'active') {

                                // If discontinued → Revert
                                if (row.discontinuestatus === 'Y') {
                                    actionBtn = `
                                <button class="btn btn-warning btn-sm revertDoctor"
                                        data-id="${row.id}">
                                    <i class="fa fa-undo"></i> Revert
                                </button>
                            `;
                                }
                                // Else → Discontinue
                                else {
                                    actionBtn = `
                                <button class="btn btn-danger btn-sm discontinueDoctor"
                                        data-id="${row.id}">
                                    <i class="fa fa-ban"></i> Discontinue
                                </button>
                            `;
                                }

                                // Remove button (always allowed for active)
                                actionBtn += `
                            <button class="btn btn-outline-danger btn-sm ms-1 removeDoctor"
                                    data-id="${row.id}">
                                <i class="fa fa-trash"></i> Remove
                            </button>
                        `;
                            }

                            let rowHtml = `
                        <tr>
                            <td>__INDEX__</td>
                            <td>
                                <img src="inc/${row.doctor_photo}"
                                     width="55" height="55"
                                     class="rounded-circle"
                                     style="object-fit:cover">
                            </td>
                            <td class="text-start">${row.doctor_name}</td>
                            <td class="text-start">${row.clinic_name}</td>
                            <td class="text-start">${row.fees ?? '-'}</td>
                            <td>
                                <span class="badge bg-${getStatusColor(row.status)} text-white">
                                    ${getStatusLabel(row.status)}
                                </span>
                            </td>
                            <td>${actionBtn}</td>
                        </tr>
                    `;

                            if (row.status === 'pending') {
                                pendingHtml += rowHtml.replace('__INDEX__', p++);
                            }

                            if (row.status === 'active') {
                                approvedHtml += rowHtml.replace('__INDEX__', a++);
                            }

                        });
                    }

                    $('#pendingDoctorTableBody').html(
                        pendingHtml || `<tr><td colspan="7" class="text-center">No pending doctors</td></tr>`
                    );

                    $('#approvedDoctorTableBody').html(
                        approvedHtml || `<tr><td colspan="7" class="text-center">No approved doctors</td></tr>`
                    );
                }
            });
        }


        function getStatusColor(status) {
            switch (status) {
                case 'approved':
                    return 'success';
                case 'pending':
                    return 'warning';
                case 'rejected':
                    return 'danger';
                case 'forwarded':
                    return 'info';
                case 'resubmitted':
                    return 'secondary';
                default:
                    return 'dark';
            }
        }

        $(document).ready(function() {
            fetchMappedDoctors();
        });

        function getStatusLabel(status) {
            switch (status) {
                case 'pending':
                    return 'Pending'; // as requested
                default:
                    return status.charAt(0).toUpperCase() + status.slice(1);
            }
        }

        $(document).on('click', '.approveDoctor', function() {

            let mappingId = $(this).data('id');

            Swal.fire({
                title: 'Approve Doctor?',
                text: 'Are you sure you want to approve this doctor for the clinic?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, approve',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#28a745'
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: 'inc/updateMapStatus.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            id: mappingId,
                            status: 'active'
                        },
                        success: function(response) {

                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Approved',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                // Refresh tables
                                fetchMappedDoctors();

                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Something went wrong. Please try again.'
                            });
                        }
                    });

                }
            });
        });

        $(document).on('click', '.removeDoctor', function() {

            let mappingId = $(this).data('id');

            Swal.fire({
                title: 'Remove Doctor?',
                text: 'This will permanently remove the doctor from this clinic.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, remove',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#dc3545'
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: 'inc/deleteMapping.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            id: mappingId
                        },
                        success: function(response) {

                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Removed',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                // Refresh tables
                                fetchMappedDoctors();

                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Unable to remove doctor. Please try again.'
                            });
                        }
                    });

                }
            });
        });

        $(document).on('click', '.discontinueDoctor', function() {

            let mappingId = $(this).data('id');

            Swal.fire({
                title: 'Discontinue Doctor',
                html: `
            <div class="text-start">
                <label class="form-label">Discontinue Type</label>
                <select id="discontinuetype" class="form-control mb-2">
                    <option value="">Select type</option>
                    <option value="Temporary">Temporary</option>
                    <option value="Permanently">Permanent</option>
                </select>

                <label class="form-label">Remarks</label>
                <textarea id="discontinueremarks"
                          class="form-control"
                          placeholder="Enter remarks"
                          rows="3"></textarea>
            </div>
        `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, discontinue',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#dc3545',
                preConfirm: () => {
                    const type = document.getElementById('discontinuetype').value;
                    const remarks = document.getElementById('discontinueremarks').value.trim();

                    if (!type) {
                        Swal.showValidationMessage('Please select discontinue type');
                        return false;
                    }

                    if (!remarks) {
                        Swal.showValidationMessage('Remarks are required');
                        return false;
                    }

                    return {
                        type,
                        remarks
                    };
                }
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: 'inc/discontinueDoctor.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            id: mappingId,
                            discontinuetype: result.value.type,
                            discontinueremarks: result.value.remarks
                        },
                        success: function(response) {

                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Discontinued',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                fetchMappedDoctors();

                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Something went wrong. Please try again.'
                            });
                        }
                    });

                }
            });
        });

        $(document).on('click', '.revertDoctor', function() {

            let mappingId = $(this).data('id');

            Swal.fire({
                title: 'Revert Doctor?',
                text: 'Are you sure you want to re-activate this doctor for the clinic?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, revert',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#f0ad4e'
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: 'inc/revertDoctor.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            id: mappingId
                        },
                        success: function(response) {

                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Reverted',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                // Refresh both tabs
                                fetchMappedDoctors();

                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Server Error',
                                text: 'Unable to revert doctor. Please try again.'
                            });
                        }
                    });

                }
            });
        });
    </script>