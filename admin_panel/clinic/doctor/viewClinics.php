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
            <div class="row">
                <div class="col">
                    <h3 class="page-title">View Associated Clinics</h3>

                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="datatable table table-hover table-center mb-0">
                                <thead>
                                    <tr>
                                        <th scope="">Sl</th>
                                        <th scope="">Name</th>
                                        <th scope="">Code</th>

                                        <th scope="">Fees</th>
                                        <th scope="">Email</th>
                                        <th scope="">Address</th>
                                        <th scope="">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    $ik = 0;

                                    $query = "
                                        SELECT 
                                            d.*,
                                            c.id   AS clinic_id,
                                            c.clinicCode   AS clinicCode,
                                            cm.fees   AS fees,
                                            c.clinic_name
                                        FROM clinic_mapping cm
                                        INNER JOIN doctors d 
                                            ON d.id = cm.doctor_id
                                        INNER JOIN clinics c 
                                            ON c.id = cm.clinic_id
                                        ORDER BY d.id ASC
                                    ";

                                    $sqlquery = $conn->query($query);

                                    if ($sqlquery && $sqlquery->num_rows > 0) {
                                        while ($row = $sqlquery->fetch_assoc()) {
                                            $ik++;
                                    ?>
                                            <tr>
                                                <td class="center aligned">
                                                    <?= $ik; ?>
                                                </td>

                                                <td class="center aligned">
                                                    <?= htmlspecialchars($row['clinic_name']); ?>
                                                </td>

                                                <td class="center aligned">
                                                    <?= htmlspecialchars($row['clinicCode']); ?>
                                                </td>

                                                <td class="center aligned">
                                                    <?= htmlspecialchars($row['fees']); ?>
                                                </td>

                                                <td class="center aligned">
                                                    <?= htmlspecialchars($row['email']); ?>
                                                </td>

                                                <td class="center aligned">
                                                    <?= htmlspecialchars($row['addressLine1']); ?>
                                                </td>



                                                <td class="text-nowrap">

                                                    <a href="javascript:void(0);"
                                                        class="btn btn-sm bg-info-light mb-1"
                                                        onclick="viewClinicProfile(<?= (int)$row['clinic_id']; ?>)">
                                                        View Profile
                                                    </a>


                                                    <!-- View Schedule -->
                                                    <a href="javascript:void(0);"
                                                        class="btn btn-sm bg-primary-light mb-1"
                                                        onclick="viewDoctorSchedule(<?= (int)$row['id']; ?>, <?= (int)$row['clinic_id']; ?>)">
                                                        View Schedule
                                                    </a>

                                                    <a href="javascript:void(0);"
                                                        class="btn btn-sm bg-info-light mb-1 reportClinicBtn"
                                                        data-id="<?= (int)$row['clinic_id']; ?>"
                                                        data-name="<?= htmlspecialchars($row['clinic_name']); ?>">
                                                        Report Clinic
                                                    </a>






                                                </td>

                                            </tr>
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">
                                                No doctors mapped to this clinic
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>


                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="clinicProfileModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-hospital-alt mr-2"></i>Clinic Profile
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body p-4" id="clinicProfileContent">
                <div class="text-center text-muted">
                    Loading clinic details...
                </div>
            </div>

        </div>
    </div>
</div>


<div class="modal fade" id="doctorScheduleModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-calendar-alt mr-2"></i>Doctor Schedule
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body" id="doctorScheduleContent">
                <div class="text-center text-muted">
                    Loading schedule...
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="clinicReportModal" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-flag mr-2"></i>
                    Report Clinic:
                    <span id="reportClinicName" class="font-weight-bold"></span>
                </h5>

                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form id="clinicReportForm">
                <div class="modal-body">

                    <!-- Hidden fields -->
                    <input type="hidden" name="clinic_id" id="report_clinic_id">
                    <input type="hidden" name="doctor_id" value="<?= (int)$userId; ?>">

                    <!-- Title -->
                    <div class="form-group">
                        <label>Report Title <span class="text-danger">*</span></label>
                        <input type="text"
                            class="form-control"
                            name="title"
                            placeholder="Enter report title"
                            required>
                    </div>

                    <!-- Message -->
                    <div class="form-group">
                        <label>Reason / Message <span class="text-danger">*</span></label>
                        <textarea class="form-control"
                            name="message"
                            rows="4"
                            placeholder="Write your report here..."
                            required></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">
                        Submit Report
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Cancel
                    </button>
                </div>
            </form>


        </div>
    </div>
</div>




<?php
include('../footer.php');
?>

<script>
    function viewClinicProfile(clinicId) {
        $('#clinicProfileModal').modal('show');
        $('#clinicProfileContent').html(
            '<div class="text-center text-muted">Loading clinic details...</div>'
        );

        $.ajax({
            url: 'inc/fetch_clinic_profile.php',
            type: 'POST',
            data: {
                clinicId: clinicId
            },
            success: function(res) {
                $('#clinicProfileContent').html(res);
            },
            error: function() {
                $('#clinicProfileContent').html(
                    '<div class="alert alert-danger">Failed to load clinic details</div>'
                );
            }
        });
    }


    function viewDoctorSchedule(doctorId, clinicId) {

        $('#doctorScheduleModal').modal('show');
        $('#doctorScheduleContent').html(
            '<div class="text-center text-muted">Loading schedule...</div>'
        );

        $.ajax({
            url: 'inc/fetch_doctor_schedule.php',
            type: 'POST',
            data: {
                doctor_id: doctorId,
                clinic_id: clinicId
            },
            success: function(res) {
                $('#doctorScheduleContent').html(res);
            },
            error: function() {
                $('#doctorScheduleContent').html(
                    '<div class="alert alert-danger">Failed to load schedule</div>'
                );
            }
        });
    }

    $(document).on('click', '.reportClinicBtn', function() {
        reportClinicProfile(
            $(this).data('id'),
            $(this).data('name')
        );
    });


    function reportClinicProfile(clinicId, clinicName) {
        $('#report_clinic_id').val(clinicId);
        $('#reportClinicName').text(clinicName);
        $('#clinicReportForm')[0].reset();
        $('#clinicReportModal').modal('show');
    }



    $('#clinicReportForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: 'inc/save_clinic_report.php',
            type: 'POST',
            dataType: 'json',
            data: $(this).serialize(),
            success: function(r) {
                if (r.status) {
                    toastr.success(r.msg);
                    $('#clinicReportModal').modal('hide');
                } else {
                    toastr.error(r.msg || 'Failed to submit report');
                }
            },
            error: function() {
                toastr.error('Server error');
            }
        });
    });
</script>