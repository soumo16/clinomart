<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
$access = $_SESSION["inv_useraccess"];
?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">View Executives</h3>

                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="datatable table table-hover table-center mb-0 text-center" id="dataTable">
                                <thead>
                                    <tr>
                                        <th scope="">Sl</th>
                                        <th scope="">Name</th>
                                        <th scope="">Creation Date</th>
                                        <th scope="">Address</th>
                                        <th scope="">Email</th>
                                        <th scope="">Mobile</th>
                                        <th scope="">Status</th>
                                        <th scope="">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $ik = 0;
                                    $query = "SELECT * FROM executive_table WHERE status = 'Active' ORDER BY id ASC";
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
                                                    <?php echo $row['joiningDate']; ?>
                                                </td>
                                                <td class="center aligned">
                                                    <?php echo $row['address']; ?>
                                                </td>
                                                <td class="center aligned">
                                                    <?php echo $row['email']; ?>
                                                </td>
                                                <td class="center aligned">
                                                    <?php echo $row['mobile']; ?>
                                                </td>

                                                <td class="center aligned">
                                                    <?php echo $row['status']; ?>
                                                </td>
                                                <td>
                                                    <button type="button"
                                                        onclick="approveApplication(<?php echo $row['id']; ?>)"
                                                        class="btn btn-danger d-none">Approve</button>
                                                    <button type="button" class="btn btn-sm btn-primary btn-edit"
                                                        data-id="<?php echo $row['id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                                        data-date="<?php echo htmlspecialchars($row['creationDate']); ?>"
                                                        data-address="<?php echo htmlspecialchars($row['address']); ?>"
                                                        data-email="<?php echo htmlspecialchars($row['email']); ?>"
                                                        data-mobile="<?php echo htmlspecialchars($row['mobile']); ?>"
                                                        data-status="<?php echo htmlspecialchars($row['status']); ?>">
                                                        <i class="fa fa-edit"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-danger btn-delete"
                                                        onclick="deleteExecutive(<?php echo $row['id']; ?>)">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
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
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Executive</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="execId">
                        <div class="mb-3">
                            <label for="execName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="execName" required>
                        </div>
                        <div class="mb-3">
                            <label for="execDate" class="form-label">Creation Date</label>
                            <input type="date" class="form-control" id="execDate" required>
                        </div>
                        <div class="mb-3">
                            <label for="execAddress" class="form-label">Address</label>
                            <input type="text" class="form-control" id="execAddress" required>
                        </div>
                        <div class="mb-3">
                            <label for="execEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="execEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="execMobile" class="form-label">Mobile</label>
                            <input type="text" class="form-control" id="execMobile" required>
                        </div>
                        <div class="mb-3">
                            <label for="execStatus" class="form-label">Status</label>
                            <select class="form-control" id="execStatus" required>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="saveChangesBtn" class="btn btn-primary">Save Changes</button>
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
            // Open modal and populate fields with data
            $('.btn-edit').on('click', function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                const date = $(this).data('date');
                const address = $(this).data('address');
                const email = $(this).data('email');
                const mobile = $(this).data('mobile');
                const status = $(this).data('status');

                $('#execId').val(id);
                $('#execName').val(name);
                $('#execDate').val(date);
                $('#execAddress').val(address);
                $('#execEmail').val(email);
                $('#execMobile').val(mobile);
                $('#execStatus').val(status);

                $('#editModal').modal('show');
            });

            // Save changes with validation
            $('#saveChangesBtn').on('click', function() {
                const id = $('#execId').val();
                const name = $('#execName').val();
                const date = $('#execDate').val();
                const address = $('#execAddress').val();
                const email = $('#execEmail').val();
                const mobile = $('#execMobile').val();
                const status = $('#execStatus').val();

                // Validation
                if (!name || !date || !address || !email || !mobile || !status) {
                    Swal.fire('Error', 'All fields are required!', 'error');
                    return;
                }

                // Send AJAX request to update the data
                $.ajax({
                    url: 'inc/updateExecutive.php',
                    method: 'POST',
                    data: {
                        id: id,
                        name: name,
                        date: date,
                        address: address,
                        email: email,
                        mobile: mobile,
                        status: status
                    },
                    success: function(response) {
                        const res = JSON.parse(response);
                        if (res.status === 'success') {
                            Swal.fire('Success', 'Executive updated successfully!', 'success')
                                .then(() => location.reload());
                        } else {
                            Swal.fire('Error', res.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Unable to update executive.', 'error');
                    }
                });
            });
        });

        $(document).ready(function() {
            $('#dataTable').DataTable();
        });

        function approveApplication(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to approve this application?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, approve it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "inc/approval.php",
                        data: {
                            id: id
                        },
                        success: function(response) {
                            var res = JSON.parse(response);
                            if (res.status === "success") {
                                Swal.fire(
                                    'Approved!',
                                    'The application has been approved.',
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

        function deleteExecutive(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'inc/deleteExecutive.php',
                        method: 'POST',
                        data: {
                            id: id
                        },
                        success: function(response) {
                            const res = JSON.parse(response);
                            if (res.status === 'success') {
                                Swal.fire('Deleted!', 'Executive has been deleted.', 'success')
                                    .then(() => location.reload());
                            } else {
                                Swal.fire('Error', res.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'Unable to delete executive.', 'error');
                        }
                    });
                }
            });
        }
    </script>