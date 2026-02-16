<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
$usertype = $_SESSION["inv_usertype"];
$name = $_SESSION["inv_username"];

//var_dump($userId);
if (isset($_SESSION["inv_usertype"]) && $_SESSION["inv_usertype"] != "admin") {
    header("Location: ../dashboard-executive.php");
    exit();
}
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
                    <h3 class="page-title">Pending Doctor</h3>

                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table text-center" id="dataTable">
                                <thead class="thead-blue">
                                    <tr>
                                        <th scope="">Sl</th>
                                        <th scope="">Date</th>
                                        <th scope="">Name</th>
                                        <th scope="">Clinic</th>
                                        <th scope="">Mobile</th>
                                        <th scope="">View Image</th>
                                        <th scope="">Actions</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $ik = 0;
                                    // Modified query: joining only the 'onboardings' table
                                    $query = "SELECT 
                doctor.*,  doctor.name as doctorName,
                onboardings.name AS clinicName
              FROM 
                doctor
              JOIN 
                onboardings ON doctor.clinicId = onboardings.id 
              WHERE 
                doctor.status = 'pending'";

                                    $query .= " ORDER BY doctor.id ASC";
                                    $sqlquery = $conn->query($query);
                                    if ($sqlquery->num_rows > 0) {
                                        while ($row = $sqlquery->fetch_assoc()) {
                                            $ik = $ik + 1;
                                    ?>
                                            <tr>
                                                <td class="center aligned">
                                                    <?php echo $ik; ?> <!-- Serial Number -->
                                                </td>
                                                <td class="center aligned">
                                                    <?php echo $row['creationDate']; ?>
                                                </td>
                                                <td class="center aligned">
                                                    <?php echo $row['doctorName']; ?>
                                                </td>

                                                <td class="center aligned">
                                                    <?php echo $row['clinicName']; ?>
                                                </td>

                                                <td class="center aligned">
                                                    <?php echo $row['mobile']; ?>
                                                </td>

                                                <td>
                                                    <button type="button" onclick="viewImage(<?php echo $row['id']; ?>)"
                                                        class="btn btn-info">View</button>
                                                </td>

                                                <td>
                                                    <button type="button"
                                                        onclick="approveApplication(<?php echo $row['id']; ?>)"
                                                        class="btn btn-danger">Approve</button>
                                                </td>

                                            </tr>

                                    <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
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

    <?php
    include('../footer.php');
    ?>

    <script type="text/javascript" charset="utf8"
        src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });


        function viewImage(id) {
            $.ajax({
                type: "POST",
                url: "inc/fetchImage.php",
                data: {
                    id: id
                },
                success: function(response) {
                    //var res = JSON.parse(response);

                    $("#imageModal .content").html(response); // Ensure you're using res.data or the correct field
                    $("#imageModal").modal('show');



                },
                error: function() {
                    toastr.error('Error fetching invoice details:', error);
                }
            });
        }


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
    </script>