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
                    <h3 class="page-title">View Enquiries</h3>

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
                                        <th scope="">Date</th>
                                        <th scope="">Name</th>
                                        <th scope="">Email</th>
                                        <th scope="">Message</th>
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

    <!-- Respond Modal -->
    <div class="modal fade" id="respondModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Send Response</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <form id="respondForm">
                        <input type="hidden" id="msg_id">
                        <input type="hidden" id="msg_name">
                        <input type="hidden" id="msg_email">

                        <div class="form-group">
                            <label>Reply Message</label>
                            <textarea class="form-control" id="replyText" rows="4" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Send Email</button>
                    </form>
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
                url: "inc/getAllEnquiries.php",
                dataType: "json",
                success: function(response) {
                    if (response.status === "success" && response.data.length > 0) {

                        var programTable = $("#pendingTable tbody");
                        programTable.empty();
                        var slNo = 1;

                        $.each(response.data, function(index, docs) {

                            const formattedDate = new Date(docs.date).toLocaleDateString('en-GB');

                            let rowClass =
                                docs.status === "pending" ?
                                "table-warning" // yellow
                                :
                                "table-success"; // green

                            let actionBtn = '';

                            if (docs.status === "pending") {
                                actionBtn = `
                    <button class="btn btn-sm btn-primary checkBtn"
                        data-id="${docs.id}"
                        data-name="${docs.name}"
                         data-email="${docs.email}">
                        Respond
                    </button>`;
                            } else {
                                actionBtn = `<span class="badge badge-success">Completed</span>`;
                            }

                            var row = `
            <tr class="${rowClass}">
                <td>${slNo++}</td>
                <td>${formattedDate}</td>
                <td>${docs.name}</td>
                <td>${docs.email}</td>
                <td>${docs.message}</td>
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

                error: function(xhr, status, error) {
                    console.error("An error occurred while fetching programs: " + error);
                }
            });
        }

        $(document).ready(function() {
            fetchActive(); // Fetch programs when the page is loaded
        });

        $(document).on("click", ".checkBtn", function() {
            let id = $(this).data("id");
            let name = $(this).data("name");
            let email = $(this).data("email");

            $("#msg_id").val(id);
            $("#msg_name").val(name);
            $("#msg_email").val(email);

            $('#respondModal').modal('show');
        });

        $("#respondForm").on("submit", function(e) {
            e.preventDefault();

            $.ajax({
                url: "inc/sendReply.php",
                type: "POST",
                dataType: "json",
                data: {
                    id: $("#msg_id").val(),
                    name: $("#msg_name").val(),
                    email: $("#msg_email").val(),
                    reply: $("#replyText").val()
                },
                beforeSend: function() {
                    Swal.fire({
                        title: 'Sending reply...',
                        text: 'Please wait while the email is being sent',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(res) {
                    Swal.close();

                    if (res.status === "success") {
                        Swal.fire({
                            icon: 'success',
                            title: 'Reply Sent!',
                            text: 'The response has been sent successfully.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            $('#respondModal').modal('hide');
                            $("#replyText").val("");
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed',
                            text: res.message || 'Unable to send reply'
                        });
                    }
                },
                error: function() {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong. Please try again.'
                    });
                }
            });

        });
    </script>