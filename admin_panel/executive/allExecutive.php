<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");

?>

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
                                <a href="/dashboard">
                                    <i class="fas fa-home"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="#">Executive</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">View Executives</li>
                        </ol>
                    </nav>

                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table text-center datatable">
                                <thead class="thead-blue text-center">
                                    <tr>
                                        <th>Sl</th>
                                        <th>Name</th>
                                            <th>Username</th>
                                        <th>Creation Date</th>

                                    
                                        <th>Mobile</th>
                                        <th>Password</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $ik = 0;
                                    $query = "SELECT * FROM executive_table ORDER BY id ASC";
                                    $sqlquery = $conn->query($query);
                                    if ($sqlquery->num_rows > 0) {
                                        while ($row = $sqlquery->fetch_assoc()) {
                                            $ik++;
                                            $formattedDate = date("d-m-Y", strtotime($row['creationDate']));
                                    ?>
                                            <tr>
                                                <td><?php echo $ik; ?></td>
                                                <td><?php echo $row['name']; ?></td>
                                                              <td><?php echo $row['username']; ?></td>
                                                <td><?php echo $formattedDate; ?></td>

                                  
                                                <td><?php echo $row['mobile']; ?></td>

                                                <td>
                                                    <span class="password-hidden">********</span>
                                                    <span class="password-visible" style="display:none;"><?php echo $row['password']; ?></span>
                                                    <br>
                                                    <button class="btn btn-sm btn-light toggle-password"><i class="fas fa-eye"></i></button>
                                                </td>

                                                <td>
                                                    <div class="status-toggle">
                                                        <input type="checkbox" id="exec_<?php echo $row['id']; ?>" class="check exec-toggle"
                                                            data-id="<?php echo $row['id']; ?>" <?php echo ($row['status'] == 'Active') ? 'checked' : ''; ?>>
                                                        <label for="exec_<?php echo $row['id']; ?>" class="checktoggle">checkbox</label>
                                                    </div>
                                                </td>

                                                <td>
                                                    <a href="editExecutive.php?executiveId=<?php echo $row['id']; ?>" class="btn btn-success btn-sm"> <i class="fas fa-edit"></i></a>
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



        <?php
        include('../footer.php');
        ?>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src='src/jquery-customselect.js'></script>

        <link href='src/jquery-customselect.css' rel='stylesheet' />

        <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/themes/smoothness/jquery-ui.min.css"
            rel="stylesheet" type="text/css" />

        <script>
            // Password toggle
            $(document).on("click", ".toggle-password", function() {
                const td = $(this).closest("td");
                td.find(".password-hidden,.password-visible").toggle();
            });

            // Status toggle ajax
            $(document).on("change", ".exec-toggle", function() {
                const id = $(this).data("id");
                const newStatus = $(this).is(":checked") ? "Active" : "Inactive";
                $.post("inc/updateExecutiveStatus.php", {
                    id: id,
                    status: newStatus
                });
            });

            $(document).ready(function() {
                $('#dataTable').DataTable();
            });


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