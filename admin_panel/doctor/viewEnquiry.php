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
                                View Enquiries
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
                            Read
                        </a>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content">

                    <!-- Pending Tab -->
                    <div class="tab-pane fade show active" id="pending" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover table-center mb-0" id="pendingDoctorTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>

                                        <th>Doctor Photo</th>
                                        <th>Doctor Name</th>
                                        <th>Message</th>

                                        <th>Status</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody id="pendingDoctorTableBody">
                                    <tr>
                                        <td colspan="7" class="">
                                            Loading pending enquiries...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Approved Tab -->
                    <div class="tab-pane fade" id="approved" role="tabpanel">
                        <div class="table-responsive">
                            <table class=" table table-hover table-center mb-0" id="approvedDoctorTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>

                                        <th>Doctor Photo</th>
                                        <th>Doctor Name</th>
                                        <th>Message</th>


                                        <th>Status</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody id="approvedDoctorTableBody">
                                    <tr>
                                        <td colspan="7" class="">
                                            Loading approved enquiries...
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
        function initDoctorTables() {
            // Re-init safely if already initialized
            if ($.fn.DataTable.isDataTable('#pendingDoctorTable')) {
                pendingTable.clear().destroy();
            }
            if ($.fn.DataTable.isDataTable('#approvedDoctorTable')) {
                approvedTable.clear().destroy();
            }

            pendingTable = $('#pendingDoctorTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                lengthChange: true,
                columnDefs: [{
                    orderable: false,
                    targets: [2, 6]
                }] // Disable sorting for Photo & Action column
            });

            approvedTable = $('#approvedDoctorTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                lengthChange: true,
                columnDefs: [{
                    orderable: false,
                    targets: [2, 6]
                }]
            });
        }

        function fetchDoctorEnquiries() {
            $.ajax({
                url: "inc/fetchDoctorEnquiries.php",
                type: "GET",
                dataType: "json",
                success: function(response) {

                    let newHtml = '';
                    let readHtml = '';
                    let n = 1,
                        r = 1;

                    if (response.success === true && response.data.length > 0) {

                        response.data.forEach(row => {

                            let actionBtn = '';

                            // 🔹 New enquiry → Mark as Read
                            if (row.status === 'new') {
                                actionBtn = `
                            <button class="btn btn-success btn-sm markReadEnquiry"
                                data-id="${row.enquiry_id}">
                                <i class="fa fa-check"></i> Mark Read
                            </button>
                        `;
                            }

                            // 🔹 Read enquiry → Close
                            if (row.status === 'read') {
                                actionBtn = `
                            <button class="btn btn-danger btn-sm closeEnquiry"
                                data-id="${row.enquiry_id}">
                                <i class="fa fa-times"></i> Close
                            </button>
                        `;
                            }

                            let rowHtml = `
                        <tr>
                            <td>__INDEX__</td>
                            <td>${row.enquiry_date}</td>
                            <td>
                                <img src="inc/${row.doctorImg}"
                                     width="45" height="45"
                                     class="rounded-circle"
                                     style="object-fit:cover">
                            </td>
                            <td class="text-start">${row.doctor_name}</td>
                            <td class="text-start">${row.message}</td>
                            <td>
                                <span class="badge bg-${row.status === 'new' ? 'warning' : 'success'}">
                                    ${row.status.toUpperCase()}
                                </span>
                            </td>
                            <td>${actionBtn}</td>
                        </tr>
                    `;

                            if (row.status === 'new') {
                                newHtml += rowHtml.replace('__INDEX__', n++);
                            }

                            if (row.status === 'read') {
                                readHtml += rowHtml.replace('__INDEX__', r++);
                            }
                        });

                    }

                    $('#pendingDoctorTableBody').html(
                        newHtml || `<tr><td colspan="7" class="text-center">No new enquiries</td></tr>`
                    );

                    $('#approvedDoctorTableBody').html(
                        readHtml || `<tr><td colspan="7" class="text-center">No read enquiries</td></tr>`
                    );

                    // Reinitialize tables after updating DOM
                    initDoctorTables();
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        }


        let pendingTable;
        let approvedTable;

        $(document).ready(function() {
            // Initialize once so search/length controls render even before AJAX completes
            initDoctorTables();
            fetchDoctorEnquiries();
        });


        $(document).on('click', '.markReadEnquiry', function() {

            let id = $(this).data('id');

            Swal.fire({
                title: 'Update Status?',
                text: 'Are you sure you want to update the status?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, approve',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#28a745'
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: 'inc/updateEnquiryStatus.php',
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            enquiry_id: id,
                            status: 'read'
                        },
                        success: function(response) {

                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Updated!',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                // Refresh tables
                                fetchDoctorEnquiries();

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
    </script>