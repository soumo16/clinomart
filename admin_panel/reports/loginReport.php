<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
if (isset($_SESSION["inv_usertype"]) && $_SESSION["inv_usertype"] != "admin") {
    header("Location: ../dashboard-executive.php");
    exit();
}

?>
<!-- <style>
    .fade:not(.show) {
    /* opacity: 1 !important; */
}
</style> -->
<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Login Report</h3>

                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <form action="" class="row">
                            <div class="row col-sm-8">
                                <div class="col-md-4">
                                    <label>Start date:</label>
                                    <div class="ui input">
                                        <input type="date" class="form-control" placeholder="From:" id="startDate">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label>End date:</label>
                                    <div class="ui input">
                                        <input type="date" class="form-control" placeholder="To:" id="endDate">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label>Select Type:</label>
                                    <select name="" id="type" class="form-control">
                                        <option value="" selected>Select Type</option>
                                        <option value="all">All</option>
                                        <option value="clinic">Clinic</option>
                                        <option value="doctor">Doctor</option>


                                    </select>
                                </div>
                                <div class="mx-3" style="margin-top:31px;">
                                    <button type="button" class="btn btn-info" onclick="fetchLoginData()">
                                        <i class="search icon"></i>Search
                                    </button>
                                </div>
                                <div class="" style="margin-top:31px;">
                                    <button type="button" class="btn btn-primary" id="exportButton"
                                        onclick="exportToCSV()" disabled>
                                        <i class="file pdf icon"></i>Generate
                                    </button>

                                </div>
                            </div>
                        </form>
                        <div class="table-responsive mt-3">
                            <table id="dataTable" class="table text-center table-hover table-center mb-0">
                                <!-- Data will be displayed here -->
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">

            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">

                    <div class="modal-body">
                        <div class="content">
                            <!-- Content from AJAX call will be loaded here -->
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger"
                            data-dismiss="modal" onclick="closeDetailsModal()">
                            Close
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <?php
        include('../footer.php');
        ?>
        <script>
            document.getElementById('startDate').valueAsDate = new Date();
            document.getElementById('endDate').valueAsDate = new Date();

            function fetchLoginData() {

                var fromDate = $("#startDate").val();
                var toDate = $("#endDate").val();
                var type = $("#type").val();

                $.ajax({
                    type: "POST",
                    url: "inc/fetchLogin.php",
                    data: {
                        fromDate: fromDate,
                        toDate: toDate,
                        type: type
                    },
                    dataType: "json", // 🔥 IMPORTANT
                    success: function(responseData) {

                        console.log(responseData); // debug – remove later

                        if (responseData.success) {
                            $("#dataTable").html(responseData.tableHtml);
                            $("#exportButton").removeAttr("disabled");
                        } else {
                            $("#dataTable").html("");
                            toastr.error("No data found");
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText); // debug
                        toastr.error("Error occurred while fetching data");
                    }
                });
            }





            function exportToCSV() {
                var table = document.getElementById('dataTable');
                var rows = table.querySelectorAll('tr');
                var csv = [];

                for (var i = 0; i < rows.length; i++) {
                    var row = [];
                    var cols = rows[i].querySelectorAll('td, th');

                    for (var j = 0; j < cols.length; j++) {
                        row.push(cols[j].innerText);
                    }

                    csv.push(row.join(','));
                }
                var currentDate = new Date().toISOString().slice(0, 10); // Get current date in YYYY-MM-DD format
                var filename = 'login_report_' + currentDate + '.csv';
                var csvContent = 'data:text/csv;charset=utf-8,' + csv.join('\n');
                var encodedUri = encodeURI(csvContent);
                var link = document.createElement('a');
                link.setAttribute('href', encodedUri);
                link.setAttribute('download', filename);
                document.body.appendChild(link);
                link.click();
            }
        </script>