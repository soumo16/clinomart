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
                            <table class="table text-center" id="dataTable">
                                <thead class="thead-blue">
                                    <tr>
                                        <th scope="">Sl</th>
                                        <th scope="">Name</th>
                                        <th scope="">Phone</th>
                                        <th scope="">Booking Id</th>
                                        <th scope="">Doctor</th>
                                        <th scope="">Booking Date</th>
                                        <th scope="">Slot</th>
                                        <th scope="">Issue</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $ik = 0;
                                    $query = "SELECT 
                                        booking.*, 
                                        doctor.name AS doctorName
                                    FROM 
                                        booking
                                    JOIN 
                                        doctor 
                                        ON booking.doctorId = doctor.id 
                                    WHERE 
                                        booking.status = 'emergency' 
                                    ORDER BY 
                                        booking.id DESC;";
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
                                                    <?php echo $row['firstName']; ?>
                                                </td>
                                                <td class="center aligned">
                                                    <?php echo $row['phone']; ?>
                                                </td>
                                                <td class="center aligned">
                                                    <?php echo $row['bookingId']; ?>
                                                </td>
                                                <td class="center aligned">
                                                    <?php echo $row['doctorName']; ?>
                                                </td>
                                                <td class="center aligned">
                                                    <?php echo $row['bookingDate']; ?>
                                                </td>
                                                <td class="center aligned">
                                                    <?php echo $row['bookingTime']; ?>
                                                </td>

                                                <td class="center aligned">
                                                    <?php echo $row['issue']; ?>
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

    <script type="text/javascript" charset="utf8"
        src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>