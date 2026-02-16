<?php
session_start();
include ('../header.php');
include_once ("../config/config.php");
include_once ("../sessionValidation.php");
$usertype = $_SESSION["inv_usertype"];
$name = $_SESSION["inv_username"];
if (isset($_SESSION["inv_clinicId"])) {
    $userId = $_SESSION["inv_clinicId"];
}
//var_dump($userId);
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
                    <h3 class="page-title">View Slot</h3>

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
                                <thead class="thead-blue text-center" id="dataTable">
                                    <tr>
                                        <th scope="">Sl</th>
                                        <th scope="">Name</th>
                                        <th scope="">Quantity</th>
                                        <th scope="">Duration</th>
                                        <th scope="">Status</th>
                                        <th scope="">Actions</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $ik = 0;
                                    $query = "SELECT * FROM slot ORDER BY id ASC";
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
                                                    <?php echo $row['name']; ?>
                                                </td>

                                                <td class="center aligned">
                                                    <?php echo $row['quantity']; ?>
                                                </td>

                                                <td class="center aligned">
                                                    <?php echo $row['duration']; ?> Days
                                                </td>

                                               

                                                <td class="center aligned">
                                                    <input type="checkbox" name="status" id="status" data-toggle="toggle"
                                                        data-on="Active" data-off="Inactive" <?php echo ($row['status'] == 'active') ? 'checked' : ''; ?>
                                                        onchange="confirmStatusChange(<?php echo $row['id']; ?>)">
                                                </td>
                                                <td>
                                                    <a href="editSlot.php?slotId=<?php echo $row['id']; ?>"
                                                        class="btn btn-success">Edit</a>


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


    <?php
    include ('../footer.php');
    ?>

    <script type="text/javascript" charset="utf8"
        src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>


    <script>

        $(document).ready(function () {
            $('#status').bootstrapToggle();
        });

        $(document).ready(function () {
            $('#dataTable').DataTable();
        });

        function confirmStatusChange(id) {
            // Get the checkbox element
            var checkbox = document.getElementById('status');

            // Save the current state of the checkbox
            var isChecked = checkbox.checked;

            // Ask for confirmation
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to change the status?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    // User confirmed, proceed with the AJAX request
                    $.ajax({
                        url: 'inc/changeStatus.php',
                        type: 'POST',
                        data: { id: id, status: isChecked ? 'active' : 'inactive' },
                        success: function (response) {
                            // Handle the response from the server
                            var jsonData = JSON.parse(response);
                            if (jsonData.status = 'success') {
                                Swal.fire(
                                    'Updated!',
                                    'The status has been updated.',
                                    'success'
                                );
                            } else {
                                toastr.error(jsonData.message);
                            }

                        },
                        error: function () {
                            // Handle any errors
                            Swal.fire(
                                'Error!',
                                'There was an error updating the status.',
                                'error'
                            );
                            // Revert the checkbox state
                            checkbox.checked = !isChecked;
                        }
                    });
                } else {
                    // User cancelled, revert the checkbox state
                    checkbox.checked = !isChecked;
                }
            });
        }


        function deleteDoctor(doctorId) {
            Swal.fire({
                title: 'Are you sure?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Make an AJAX request to delete the doctor
                    $.ajax({
                        url: 'inc/delete.php', // URL to your PHP script that handles deletion
                        type: 'POST',
                        data: { id: doctorId },
                        success: function (response) {
                            if (response.status === 'success') {
                                Swal.fire(
                                    'Deleted!',
                                    'Slot has been deleted.',
                                    'success'
                                ).then(() => {
                                    // Optionally, refresh the page or remove the doctor's row from the table
                                    location.reload();
                                });
                            } else {
                                Swal.fire(
                                    'Error!',
                                    'Failed to delete slot.',
                                    'error'
                                );
                            }
                        },
                        error: function () {
                            Swal.fire(
                                'Error!',
                                'Error deleting doctor.',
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
            var blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8' });

            // Create a download link and trigger a click to download the CSV file
            var link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'exported_data.csv';
            link.click();
        }

    </script>