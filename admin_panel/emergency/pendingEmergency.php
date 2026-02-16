<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");

?>


<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css"
    rel="stylesheet">


<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Pending Emergency</h3>

                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table" id="pendingTable">
                                <thead class="thead-blue">
                                    <tr>
                                        <th scope="">Sl</th>
                                        <th scope="">Name</th>
                                        <th scope="">Patient Id</th>
                                        <th scope="">Booking Date</th>
                                        <th scope="">Phone</th>
                                        <th scope="">Issue</th>
                                        <th scope="">Status</th>
                                        <th scope="">Action</th>



                                    </tr>
                                </thead>
                                <tbody class="">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php
    include('../footer.php');
    ?>

    <script type="text/javascript" charset="utf8"
        src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>

        function fetchActive() {
            $.ajax({
                type: "GET",
                url: "inc/getAllRequests.php",
                dataType: "json",
                success: function (response) {
                    if (response.status === "success" && response.data.length > 0) {

                        var programTable = $("#pendingTable tbody");
                        programTable.empty();
                        var slNo = 1;

                        $.each(response.data, function (index, docs) {

                             const formattedDate = new Date(docs.date).toLocaleDateString('en-GB');

                            let rowClass =
                                docs.status === "pending"
                                    ? "table-warning"     // yellow
                                    : "table-success";     // green

                            let actionBtn = '';

                            if (docs.status === "pending") {
                                actionBtn = `
                    <button class="btn btn-sm btn-primary checkBtn"
                        data-id="${docs.id}"
                        data-name="${docs.name}">
                        Mark Checked
                    </button>`;
                            } else {
                                actionBtn = `<span class="badge badge-success">Completed</span>`;
                            }

                            var row = `
            <tr class="${rowClass}">
                <td>${slNo++}</td>
                <td>${docs.name}</td>
                <td>${docs.patientId}</td>
               <td>${formattedDate}</td>
                <td>${docs.phone}</td>
                <td>${docs.issue}</td>
                <td>
                    ${docs.status === 'pending'
                                    ? '<span class="badge badge-warning">Pending</span>'
                                    : '<span class="badge badge-success">Checked</span>'}
                </td>
                <td>${actionBtn}</td>
            </tr>`;

                            programTable.append(row);
                        });

                        $('#pendingTable').DataTable();
                    }
                },

                error: function (xhr, status, error) {
                    console.error("An error occurred while fetching programs: " + error);
                }
            });
        }

        $(document).ready(function () {
            fetchActive();  // Fetch programs when the page is loaded
        });

        $(document).on("click", ".checkBtn", function () {
    var requestId = $(this).data('id');
    var name = $(this).data('name');

    Swal.fire({
        title: "Mark as Checked?",
        html: `Confirm emergency request for <b>${name}</b>?`,
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Yes, Checked",
        cancelButtonText: "Cancel",
    }).then((result) => {
        if (result.isConfirmed) {

            // Loader
            Swal.fire({
                title: "Updating...",
                text: "Please wait",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });

            $.ajax({
                type: "POST",
                url: "inc/updateEmergency.php",
                data: { id: requestId },
                dataType: "json",
                success: function (res) {
                    if (res.status === "success") {
                        Swal.fire({
                            icon: "success",
                            title: "Updated!",
                            text: "Request marked as checked.",
                            timer: 1500,
                            showConfirmButton: false,
                        });

                        // Refresh table
                        setTimeout(() => {
                            fetchActive();
                        }, 1200);

                    } else {
                        Swal.fire("Error!", res.message, "error");
                    }
                },
                error: function () {
                    Swal.fire("Oops!", "Something went wrong.", "error");
                },
            });
        }
    });
});

    </script>