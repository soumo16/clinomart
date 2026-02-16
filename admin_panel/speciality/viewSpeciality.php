<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
    header("Location: ../dashboard.php");
    exit();
}
?>


<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css"
    rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />



<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">View Speciality</h3>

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


                                        <th scope="">Status</th>
                                        <th scope="">Actions</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $ik = 0;
                                    $query = "SELECT * FROM speciality ORDER BY id ASC";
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
                                                    <input type="checkbox" name="status" id="status" data-toggle="toggle"
                                                        data-on="Active" data-off="Inactive" <?php echo ($row['status'] == 'active') ? 'checked' : ''; ?>
                                                        onchange="confirmStatusChange(<?php echo $row['id']; ?>)">
                                                </td>
                                                <td>
                                                    <a href="editSpeciality.php?id=<?php echo $row['id']; ?>"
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
    include('../footer.php');
    ?>
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('#status').bootstrapToggle();
        });
    </script>