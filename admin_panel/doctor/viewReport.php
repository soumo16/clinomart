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
                                Clinic Reports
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
                <ul class="nav nav-tabs mb-3" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#pendingTab">
                            Pending
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#reviewedTab">
                            Reviewed
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#resolvedTab">
                            Resolved
                        </a>
                    </li>
                </ul>


                <!-- Tab Content -->
                <div class="tab-content">

                    <!-- Pending -->
                    <div class="tab-pane fade show active" id="pendingTab">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Doctor</th>
                                    <th>Clinic</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="pendingDoctorTableBody"></tbody>
                        </table>
                    </div>

                    <!-- Reviewed -->
                    <div class="tab-pane fade" id="reviewedTab">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Doctor</th>
                                    <th>Clinic</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="reviewedDoctorTableBody"></tbody>
                        </table>
                    </div>

                    <!-- Resolved -->
                    <div class="tab-pane fade" id="resolvedTab">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Doctor</th>
                                    <th>Clinic</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="resolvedDoctorTableBody"></tbody>
                        </table>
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
        function fetchDoctorReports() {
            $.ajax({
                url: "inc/fetchDoctorReports.php",
                type: "GET",
                dataType: "json",
                success: function(response) {

                    let pendingHtml = '',
                        reviewedHtml = '',
                        resolvedHtml = '';
                    let p = 1,
                        r = 1,
                        rs = 1;

                    if (response.success === true && response.data.length > 0) {

                        response.data.forEach(row => {

                            let actionBtn = '';

                            // 🔹 Pending → Dropdown (Reviewed / Resolved)
                            if (row.status === 'new') {
                                actionBtn = `
                            <button class="btn btn-sm btn-warning updateStatus"
                                data-id="${row.enquiry_id}">
                                Update Status
                            </button>
                        `;
                            }

                            // 🔹 Reviewed → Resolve
                            if (row.status === 'reviewed') {
                                actionBtn = `
                            <button class="btn btn-sm btn-success resolveEnquiry"
                                data-id="${row.enquiry_id}">
                                Resolve
                            </button>
                        `;
                            }

                            // 🔹 Resolved → No action
                            if (row.status === 'resolved') {
                                actionBtn = `<span class="text-muted">—</span>`;
                            }

                            let rowHtml = `
                        <tr>
                            <td>__INDEX__</td>
                            <td>${row.report_date}</td>
                            <td>${row.doctor_name}</td>
                            <td>${row.clinic_name}</td>
                            <td>${row.message}</td>
                            <td>
                                <span class="badge bg-${getReportStatusColor(row.status)}">
                                    ${getReportStatusLabel(row.status)}
                                </span>
                            </td>
                            <td>${actionBtn}</td>
                        </tr>
                    `;

                            if (row.status === 'new') {
                                pendingHtml += rowHtml.replace('__INDEX__', p++);
                            }

                            if (row.status === 'reviewed') {
                                reviewedHtml += rowHtml.replace('__INDEX__', r++);
                            }

                            if (row.status === 'resolved') {
                                resolvedHtml += rowHtml.replace('__INDEX__', rs++);
                            }
                        });

                    }

                    $('#pendingDoctorTableBody').html(
                        pendingHtml || `<tr><td colspan="7" class="text-center">No pending reports</td></tr>`
                    );

                    $('#reviewedDoctorTableBody').html(
                        reviewedHtml || `<tr><td colspan="7" class="text-center">No reviewed reports</td></tr>`
                    );

                    $('#resolvedDoctorTableBody').html(
                        resolvedHtml || `<tr><td colspan="7" class="text-center">No resolved reports</td></tr>`
                    );
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        }

        function getReportStatusColor(status) {
            switch (status) {
                case 'new':
                    return 'danger'; // Pending (Red)
                case 'reviewed':
                    return 'warning'; // Reviewed (Yellow)
                case 'resolved':
                    return 'success'; // Resolved (Green)
                default:
                    return 'secondary';
            }
        }


        function getReportStatusLabel(status) {
            switch (status) {
                case 'new':
                    return 'PENDING';
                case 'reviewed':
                    return 'REVIEWED';
                case 'resolved':
                    return 'RESOLVED';
                default:
                    return status.toUpperCase();
            }
        }



        $(document).ready(function() {
            fetchDoctorReports();
        });

        $(document).on('click', '.updateStatus', function() {
            let id = $(this).data('id');

            Swal.fire({
                title: 'Update Status',
                input: 'select',
                inputOptions: {
                    reviewed: 'Reviewed',
                    resolved: 'Resolved'
                },
                inputPlaceholder: 'Select status',
                showCancelButton: true,
                confirmButtonText: 'Update',
            }).then((result) => {

                if (result.isConfirmed && result.value) {

                    $.post('inc/updateReportStatus.php', {
                        report_id: id,
                        status: result.value
                    }, function(res) {

                        if (res.success) {
                            Swal.fire('Updated!', res.message, 'success');
                            fetchDoctorReports();
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }

                    }, 'json');
                }
            });
        });

        $(document).on('click', '.resolveEnquiry', function() {
            let id = $(this).data('id');

            Swal.fire({
                title: 'Resolve Report?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, resolve'
            }).then((result) => {

                if (result.isConfirmed) {
                    $.post('inc/updateReportStatus.php', {
                        report_id: id,
                        status: 'resolved'
                    }, function(res) {

                        if (res.success) {
                            Swal.fire('Resolved!', res.message, 'success');
                            fetchDoctorReports();
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }

                    }, 'json');
                }
            });
        });
    </script>