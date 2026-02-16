<?php
session_start();
include('../header.php');
include_once("../config.php");
include_once("../sessionValidation.php");
$usertype = $_SESSION["clinic_usertype"];
$name = $_SESSION["clinic_username"];
if (isset($_SESSION["clinicId"])) {
    $userId = $_SESSION["clinicId"];
}
//var_dump($userId);


?>

<div class="page-wrapper">

    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Reports</h3>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <!-- Tabs -->
        <ul class="nav nav-tabs mb-4" id="reportTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="write-tab" data-toggle="tab" href="#writeReport"
                    role="tab">
                    <i class="fa fa-edit mr-1"></i> Write New Report
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="view-tab" data-toggle="tab" href="#viewReports"
                    role="tab">
                    <i class="fa fa-folder-open mr-1"></i> View Past Reports
                </a>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content">

            <!-- ✍ Write New Report -->
            <div class="tab-pane fade show active" id="writeReport" role="tabpanel">

                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Write New Report</h5>
                    </div>

                    <div class="card-body">
                        <!-- Replace with your actual form -->
                        <form id="reportForm">
                            <div class="form-group">
                                <label>Report Title</label>
                                <input type="text" class="form-control" placeholder="Enter report title">
                            </div>

                            <div class="form-group">
                                <label>Report Details</label>
                                <textarea class="form-control" rows="5"
                                    placeholder="Write report details..."></textarea>
                            </div>

                            <button type="button" class="btn btn-primary">
                                <i class="fa fa-save mr-1"></i> Save Report
                            </button>
                        </form>
                    </div>
                </div>

            </div>

            <!-- 📂 View Past Reports -->
            <div class="tab-pane fade" id="viewReports" role="tabpanel">

                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Past Reports</h5>
                    </div>

                    <div class="card-body">
                        <!-- Replace with dynamic table -->
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Clinic</th>
                                    <th>Title</th>
                                    <th>Message</th>

                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="clinicReportTableBody"></tbody>


                        </table>
                    </div>
                </div>

            </div>

        </div>
        <!-- /Tab Content -->

    </div>

</div>

<?php
include('../footer.php');
?>

<script>
    function fetchClinicReports() {
        $.ajax({
            url: "inc/fetchClinicReports.php",
            type: "GET",
            dataType: "json",
            success: function(response) {

                let tableHtml = '';
                let i = 1;

                if (response.status === 'success' && response.data.length > 0) {

                    response.data.forEach(row => {

                        tableHtml += `
                        <tr>
                            <td>${i++}</td>
                            <td class="text-start">${row.name}</td>
                            <td class="text-start">${row.title}</td>
                            <td class="text-start">${row.message}</td>

                            <td>${row.report_date}</td>
                            <td>
                               <span class="badge bg-${getReportStatusColor(row.status)} text-white">
    ${getReportStatusLabel(row.status)}
</span>

                            </td>
                        </tr>
                    `;
                    });

                } else {
                    tableHtml = `<tr><td colspan="5" class="text-center">No reports found</td></tr>`;
                }

                $('#clinicReportTableBody').html(tableHtml);
            }
        });
    }

    function getReportStatusColor(status) {
        switch (status) {
            case 'new':
                return 'danger';
            case 'reviewed':
                return 'warning';
            case 'resolved':
                return 'success';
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
        fetchClinicReports();
    });
</script>