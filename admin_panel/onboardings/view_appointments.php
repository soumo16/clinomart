<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
$usertype = $_SESSION["inv_usertype"];
$name = $_SESSION["inv_username"];

//var_dump($userId);
// if (isset($_SESSION["inv_usertype"]) && $_SESSION["inv_usertype"] != "admin") {
//     header("Location: ../dashboard-executive.php");
//     exit();
// }
$clinic_id = $_GET['clinic'];
$today = date('Y-m-d');

// Fetch all doctors associated with the clinic
$doctorQuery = "SELECT d.id, CONCAT('Dr. ', d.firstName, ' ', d.lastName) AS doctor_name 
                FROM doctors d
                JOIN clinic_mapping cm ON d.id = cm.doctor_id
                
                WHERE cm.clinic_id = '$clinic_id' AND d.status = 'approved' AND cm.discontinuestatus != 'Y'
                
                ORDER BY d.firstName ASC";

$doctorResult = $conn->query($doctorQuery);
$doctorResult2 = $conn->query($doctorQuery);

?>
<style>
    .doctor-card {
        border-radius: 10px;
        overflow: hidden;
    }

    .schedule-day-card {
        border-radius: 8px;
        transition: transform 0.3s ease;
    }

    .schedule-day-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .time-slot-group {
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 8px;
    }

    .text-white {
        color: white !important;
    }

    .slot-box {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 5px;
        font-weight: bold;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .slot-box.vip {
        background: linear-gradient(135deg, #28a745, #218838);
        border: 2px solid #ffc107;
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/themes/base/jquery-ui.css" type="text/css" media="all" />
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">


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
                                <a href="/doctors">Clinics</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Doctor Appointments</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- /Page Header -->


        <div class="row">
            <?php if ($doctorResult->num_rows > 0): ?>
                <div class="col-md-12">
                    <div class="accordion" id="doctorsAccordion">
                        <?php
                        $first = true; // <--- Track first item
                        while ($doctor = $doctorResult->fetch_assoc()): ?>
                            <?php

                            $doctor_id = $doctor['id'];
                            // Fetch doctor's schedules from today onwards
                            $scheduleQuery = "SELECT id AS schedule_id, schedule_date, time_slots, slots, vip_slots 
                  FROM doctor_scheduling 
                  WHERE doctor_id = '$doctor_id' AND clinic_id = '$clinic_id'
                  AND schedule_date >= '$today'
                  ORDER BY schedule_date ASC";

                            $scheduleResult = $conn->query($scheduleQuery);
                            $schedules = [];

                            while ($row = $scheduleResult->fetch_assoc()) {
                                $date = $row['schedule_date'];
                                $schedules[$date] = [
                                    'schedule_id' => $row['schedule_id'],
                                    'time_slots' => json_decode($row['time_slots'], true),
                                    'slots' => $row['slots'],
                                    'vip_slots' => $row['vip_slots'] ?? 2
                                ];
                            }
                            ?>

                            <div class="card doctor-accordion mb-3 shadow-sm">
                                <div class="card-header bg-primary text-white <?= $first ? '' : 'collapsed' ?>"
                                    id="heading<?= $doctor_id ?>"
                                    data-toggle="collapse"
                                    data-target="#collapse<?= $doctor_id ?>"
                                    aria-expanded="<?= $first ? 'true' : 'false' ?>"
                                    aria-controls="collapse<?= $doctor_id ?>">
                                    <h4 class="mb-0 d-flex justify-content-between align-items-center">
                                        <span class="text-white">
                                            <?= $doctor['doctor_name'] ?>
                                            <span class="badge badge-light ml-2"><?= count($schedules) ?> schedule(s)</span>
                                        </span>
                                        <i class="text-white fas fa-chevron-down"></i>
                                    </h4>
                                </div>

                                <div id="collapse<?= $doctor_id ?>"
                                    class="collapse <?= $first ? 'show' : '' ?>"
                                    aria-labelledby="heading<?= $doctor_id ?>"
                                    data-parent="#doctorsAccordion">
                                    <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
                                        <?php if (!empty($schedules)): ?>
                                            <div class="row">
                                                <?php foreach ($schedules as $date => $schedule): ?>
                                                    <div class="col-md-6 col-lg-6 mb-4">
                                                        <div class="card schedule-day-card h-100">
                                                            <div class="card-header <?= ($date == $today) ? 'bg-info' : 'bg-secondary' ?> text-white">
                                                                <h5 class="mb-0 text-white">
                                                                    <i class="fas fa-calendar-day"></i>
                                                                    <?= ($date == $today) ? 'Today' : date('l, d M Y', strtotime($date)) ?>
                                                                </h5>
                                                            </div>
                                                            <div class="card-body">
                                                                <?php if (!empty($schedule['time_slots'])): ?>
                                                                    <div class="time-slots-container">
                                                                        <?php foreach ($schedule['time_slots'] as $time_slot): ?>
                                                                            <div class="time-slot-group mb-3">
                                                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                    <?php
                                                                                    $timeSlot = $time_slot;
                                                                                    $scheduleDate = $date;
                                                                                    $scheduleId = $schedule['schedule_id'];
                                                                                    // Prepare base64 encoded btoa value: schedule_id|time_slot
                                                                                    $btoa_val = base64_encode($scheduleId . '|' . $timeSlot);
                                                                                    ?>

                                                                                    <a href="booking-list.php?btoa=<?= urlencode($btoa_val) ?>" target="_blank" class="btn btn-danger btn-sm  mt-1 ">
                                                                                        <i class="fas fa-calendar-check"></i> &nbsp; <?= date('h:i A', strtotime($time_slot)) ?> - Bookings
                                                                                    </a>
                                                                                    <small class="text-muted">
                                                                                        <?= $schedule['slots'] ?> regular slots
                                                                                    </small>
                                                                                </div>

                                                                                <!-- Regular Slots -->
                                                                                <div class="slot-boxes d-flex flex-wrap gap-2 mb-3">
                                                                                    <?php



                                                                                    // Get number of successful bookings for this time slot and schedule
                                                                                    $bookingCountQuery = "SELECT status, date_created FROM booking_table 
                WHERE doctor_id = '$doctor_id' 
                AND clinic_id = '$clinic_id' 
                AND schedule_date = '$scheduleDate' 
                AND time_slot = '$timeSlot' 
                AND schedule_id = '$scheduleId'
                ORDER BY date_created ASC";

                                                                                    $bookingResult = $conn->query($bookingCountQuery);

                                                                                    $bookedCount = 0;
                                                                                    $pendingCount = 0;

                                                                                    $now = new DateTime('now', new DateTimeZone('Asia/Kolkata'));

                                                                                    while ($booking = $bookingResult->fetch_assoc()) {
                                                                                        $status = $booking['status'];
                                                                                        $created = new DateTime($booking['date_created'], new DateTimeZone('Asia/Kolkata'));
                                                                                        $interval = $now->getTimestamp() - $created->getTimestamp();

                                                                                        if ($status == 'success') {
                                                                                            $bookedCount++;
                                                                                        } elseif ($status == 'pending' && $interval < 900) {
                                                                                            $pendingCount++;
                                                                                        }
                                                                                    }

                                                                                    $totalSlots = $schedule['slots'];

                                                                                    for ($i = 1; $i <= $totalSlots; $i++) {
                                                                                        if ($i <= $bookedCount) {
                                                                                            $slotColor = 'bg-primary';
                                                                                            $slotStatus = 'booked';
                                                                                        } elseif ($i <= $bookedCount + $pendingCount) {
                                                                                            $slotColor = 'bg-warning';
                                                                                            $slotStatus = 'on hold';
                                                                                        } else {
                                                                                            $slotColor = 'bg-success';
                                                                                            $slotStatus = 'available';
                                                                                        }
                                                                                    ?>
                                                                                        <div class="slot-box text-white mx-2 <?= $slotColor ?>"
                                                                                            title="Slot <?= $i ?> - <?= ucfirst($slotStatus) ?>"
                                                                                            data-slot-no="<?= $i ?>"
                                                                                            data-time-slot="<?= $timeSlot ?>"
                                                                                            data-vip="0"
                                                                                            data-schedule-id="<?= $scheduleId ?>"
                                                                                            data-schedule-date="<?= $scheduleDate ?>"
                                                                                            data-slot-status="<?= $slotStatus ?>">
                                                                                            <?= $i ?>
                                                                                        </div>

                                                                                    <?php } ?>
                                                                                </div>

                                                                                <!-- View Booking Button -->

                                                                                <!-- VIP Slots -->
                                                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                                                    <small class="text-muted">
                                                                                        <?= $schedule['vip_slots'] ?> Emergency slots
                                                                                    </small>
                                                                                </div>

                                                                                <div class="slot-boxes d-flex flex-wrap gap-2">


                                                                                    <?php
                                                                                    // Get VIP booking counts from emergency_booking_table
                                                                                    $vipBookingQuery = "SELECT status, date_created FROM emergency_booking_table 
    WHERE doctor_id = '$doctor_id' 
    AND clinic_id = '$clinic_id' 
    AND schedule_date = '$scheduleDate' 
    AND time_slot = '$timeSlot' 
    AND schedule_id = '$scheduleId'
    ORDER BY date_created ASC";

                                                                                    $vipResult = $conn->query($vipBookingQuery);

                                                                                    $vipBookedCount = 0;
                                                                                    $vipPendingCount = 0;

                                                                                    $now = new DateTime('now', new DateTimeZone('Asia/Kolkata'));

                                                                                    while ($vipBooking = $vipResult->fetch_assoc()) {
                                                                                        $vipStatus = $vipBooking['status'];
                                                                                        $vipCreated = new DateTime($vipBooking['date_created'], new DateTimeZone('Asia/Kolkata'));
                                                                                        $vipInterval = $now->getTimestamp() - $vipCreated->getTimestamp();

                                                                                        if ($vipStatus === 'success') {
                                                                                            $vipBookedCount++;
                                                                                        } elseif ($vipStatus === 'pending' && $vipInterval < 900) {
                                                                                            $vipPendingCount++;
                                                                                        }
                                                                                    }

                                                                                    $vipTotalSlots = $schedule['vip_slots'];

                                                                                    for ($i = 1; $i <= $vipTotalSlots; $i++) {
                                                                                        if ($i <= $vipBookedCount) {
                                                                                            $vipColor = 'bg-primary';
                                                                                            $vipStatus = 'booked';
                                                                                        } elseif ($i <= $vipBookedCount + $vipPendingCount) {
                                                                                            $vipColor = 'bg-warning';
                                                                                            $vipStatus = 'on hold';
                                                                                        } else {
                                                                                            $vipColor = 'bg-success';
                                                                                            $vipStatus = 'available';
                                                                                        }
                                                                                    ?>
                                                                                        <div class="slot-box mx-2 text-white <?= $vipColor ?>"
                                                                                            style="border: 2px solid gold;"
                                                                                            title="Emergency Slot E-<?= $i ?> - <?= ucfirst($vipStatus) ?>"
                                                                                            data-slot-no="E-<?= $i ?>"
                                                                                            data-time-slot="<?= $timeSlot ?>"
                                                                                            data-vip="1"
                                                                                            data-schedule-id="<?= $scheduleId ?>"
                                                                                            data-schedule-date="<?= $scheduleDate ?>"
                                                                                            data-slot-status="<?= $vipStatus ?>">
                                                                                            E-<?= $i ?>
                                                                                        </div>
                                                                                    <?php } ?>
                                                                                </div>

                                                                            </div>
                                                                        <?php endforeach; ?>
                                                                    </div>
                                                                <?php else: ?>
                                                                    <div class="alert alert-warning text-center py-2 mb-0">
                                                                        No time slots available
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="alert alert-info text-center">
                                                No upcoming schedules available for this doctor
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="col-md-12">
                    <div class="alert alert-danger text-center">
                        No doctors found associated with your clinic
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Appointment Booking Modal -->
    <div class="modal fade" id="appointmentModal" tabindex="-1" role="dialog" aria-labelledby="appointmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form id="appointmentForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Book Appointment</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label>Select Patient</label>
                            <select id="selectPatient" name="patient_id" class="form-control" style="width: 100%">
                                <option value="">-- Select Existing Patient --</option>
                                <?php
                                $query = "SELECT id, CONCAT(fname, ' ', lname, ' - ', phone, ' - ', city) AS text FROM patients ORDER BY fname ASC";
                                $result = $conn->query($query);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<option value="' . htmlspecialchars($row['id']) . '">' . htmlspecialchars($row['text']) . '</option>';
                                    }
                                }
                                ?>
                            </select>

                        </div>

                        <div class="form-group form-check">
                            <input type="checkbox" class="form-check-input" id="addNewPatientToggle">
                            <label class="form-check-label" for="addNewPatientToggle">Add New Patient</label>
                        </div>

                        <div id="newPatientFields" style="display: none;">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="fname" class="form-control" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="lname" class="form-control" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Phone <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Date of Birth</label>
                                    <input type="date" name="dob" class="form-control">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Blood Group</label>
                                    <input type="text" name="blood_group" class="form-control">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Address</label>
                                    <input type="text" name="address" class="form-control">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>City</label>
                                    <input type="text" name="city" class="form-control">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>State</label>
                                    <input type="text" name="state" class="form-control">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Zipcode</label>
                                    <input type="text" name="zipcode" class="form-control">
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="edit_patient" id="edit_patient">

                        <input type="hidden" name="time_slot" id="hiddenTimeSlot">
                        <input type="hidden" name="slot_no" id="hiddenSlotNo">
                        <input type="hidden" name="is_vip" id="hiddenIsVip">
                        <input type="hidden" name="schedule_id" id="hiddenScheduleId">
                        <input type="hidden" name="schedule_date" id="hiddenScheduleDate">

                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Book Appointment</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php
    include('../footer.php');
    ?>


    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/hrwjbctjyqabcbkyjn5vpdxg5ssfacuass8i3pf1ussse12h/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
    <script src='src/jquery-customselect.js'></script>

    <link href='src/jquery-customselect.css' rel='stylesheet' />

    <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/themes/smoothness/jquery-ui.min.css"
        rel="stylesheet" type="text/css" />

    <script>
        $(document).ready(function() {
            // Initialize select2
            $('#selectPatient').select2({

            });

            // Toggle new patient fields
            $('#addNewPatientToggle').on('change', function() {
                const isChecked = $(this).is(':checked');

                $('#newPatientFields').toggle(isChecked);
                $('#selectPatient').prop('disabled', isChecked);

                if (isChecked) {
                    // Clear form fields
                    $('#newPatientFields').find('input').val('');
                    $('#selectPatient').val('');
                    $('#edit_patient').val(''); // Optional, to be extra clear

                }
            });

            // Fetch patient data when a patient is selected
            $('#selectPatient').on('change', function() {
                const patientId = $(this).val();

                if (patientId) {
                    $.ajax({
                        url: 'inc/fetchPatients.php',
                        type: 'POST',
                        data: {
                            id: patientId
                        },
                        dataType: 'json',
                        success: function(data) {
                            if (data) {
                                $('input[name="fname"]').val(data.fname);
                                $('input[name="lname"]').val(data.lname);
                                $('input[name="email"]').val(data.email || '');
                                $('input[name="phone"]').val(data.phone);
                                $('input[name="dob"]').val(data.dob);
                                $('input[name="blood_group"]').val(data.blood_group || '');
                                $('input[name="address"]').val(data.address || '');
                                $('input[name="city"]').val(data.city || '');
                                $('input[name="state"]').val(data.state || '');
                                $('input[name="zipcode"]').val(data.zipcode || '');

                                $('#edit_patient').val(patientId); // Set hidden field
                                $('#newPatientFields').show();
                                $('#addNewPatientToggle').prop('checked', false); // Uncheck "Add New Patient" toggle
                            }
                        },
                        error: function() {
                            alert('Failed to fetch patient details.');
                        }
                    });
                } else {
                    $('#edit_patient').val(''); // Clear if none selected
                    $('#newPatientFields').hide();
                }
            });

            // When slot is clicked
            $('.slot-box').on('click', function() {
                const status = $(this).data('slot-status');

                if (status !== 'available') {
                    return; // Do nothing if not available
                }

                // Extract data attributes
                const timeSlot = $(this).data('time-slot');
                const slotNo = $(this).data('slot-no');
                const isVip = $(this).data('vip');
                const scheduleId = $(this).data('schedule-id');
                const scheduleDate = $(this).data('schedule-date');

                // Set hidden inputs
                $('#hiddenTimeSlot').val(timeSlot);
                $('#hiddenSlotNo').val(slotNo);
                $('#hiddenIsVip').val(isVip);
                $('#hiddenScheduleId').val(scheduleId);
                $('#hiddenScheduleDate').val(scheduleDate);

                // Show modal
                $('#appointmentModal').modal('show');
            });


            // Handle appointment form submission (AJAX)
            $('#appointmentForm').on('submit', function(e) {
                e.preventDefault();

                // Validate required fields in #newPatientFields only if visible (Add New Patient checked)
                if ($('#newPatientFields').is(':visible')) {
                    let valid = true;

                    $('#newPatientFields input[required]').each(function() {
                        if (!$(this).val().trim()) {
                            valid = false;
                            $(this).addClass('is-invalid');
                        } else {
                            $(this).removeClass('is-invalid');
                        }
                    });

                    if (!valid) {
                        Swal.fire("Error", "Please fill all required fields marked with *.", "error");
                        return; // stop submission
                    }
                }

                // Proceed to AJAX submit
                $.ajax({
                    url: 'inc/addPatientBooking.php',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        let res = {};
                        try {
                            res = JSON.parse(response);
                        } catch {
                            Swal.fire("Error", "Unexpected server response.", "error");
                            return;
                        }

                        if (res.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Booking Confirmed!',
                                html: `
                        <p><strong>Booking Number:</strong> ${res.booking_no}</p>
                        <p><strong>Patient ID:</strong> ${res.patient_id}</p>
                        <p>Your appointment has been successfully booked.<br>
                        Booking details will be sent to the patient shortly.</p>
                    `,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload(); // Reload the page after closing the popup
                            });
                        } else {
                            Swal.fire("Error", res.message || "Could not book appointment.", "error");
                        }
                    },
                    error: function() {
                        Swal.fire("Error", "Could not book appointment", "error");
                    }
                });
            });


        });
    </script>