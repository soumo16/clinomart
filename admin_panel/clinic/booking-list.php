<?php
session_start();
include('./header.php');
include_once("./config.php");
include_once("./sessionValidation.php");
$clinic_id = $_SESSION["clinic_userid"] ?? null;
if (!$clinic_id) {
    die("Clinic not logged in.");
}

if (!isset($_GET['btoa'])) {
    die("Invalid request.");
}

// Decode btoa
list($schedule_id, $time_slot) = explode('|', base64_decode($_GET['btoa']));

// Sanitize inputs (basic)
$schedule_id = intval($schedule_id);
$time_slot = $conn->real_escape_string($time_slot);



// 1. Get doctor_id and schedule_date from doctor_scheduling
$scheduleQuery = "SELECT doctor_id, schedule_date FROM doctor_scheduling WHERE id = $schedule_id LIMIT 1";

$scheduleResult = $conn->query($scheduleQuery);

if ($scheduleResult->num_rows == 0) {
    die("Schedule not found.");
}

$scheduleRow = $scheduleResult->fetch_assoc();
$doctor_id = $scheduleRow['doctor_id'];
$schedule_date = $scheduleRow['schedule_date'];

// 2. Get doctor details filtered by clinic and status
$doctorQuery = "SELECT 
        d.id, 
        CONCAT('Dr. ', d.firstName, ' ', d.lastName) AS doctor_name, 
        UPPER(d.specialist) AS specialization, 
        c.clinic_name, 
        UPPER(c.specialist) AS clinic_specialization
    FROM doctors d
    JOIN clinic_mapping cm ON d.id = cm.doctor_id
    JOIN clinics c ON cm.clinic_id = c.id
    WHERE 
        cm.clinic_id = '$clinic_id' 
        AND d.status = 'approved' 
        AND cm.discontinuestatus != 'Y' 
        AND d.id = $doctor_id
    ORDER BY d.firstName ASC";
$doctorResult = $conn->query($doctorQuery);

if ($doctorResult->num_rows == 0) {
    die("Doctor not found or not mapped to this clinic.");
}

$doctor = $doctorResult->fetch_assoc();
$formattedDate = date('d M Y', strtotime($schedule_date));

// Query for regular bookings
$regularBookingQuery = "
    SELECT 
        b.booking_no,
        b.booking_date,
        b.booking_time,
        b.total_fee,
        b.paid_amount,
        b.due_amount,
        b.payment_method,
        p.fname,
        p.lname,
        p.email,
        p.phone,
        p.dob,
        p.blood_group,
        p.address,
        p.city,
        p.state,
        p.zipcode,
        'regular' as booking_type
    FROM booking_table b
    JOIN patients p ON b.patient_id = p.id
    WHERE b.schedule_id = $schedule_id 
      AND b.time_slot = '$time_slot' 
      AND b.status = 'success'
";

// Query for emergency bookings
$emergencyBookingQuery = "
    SELECT 
        e.booking_no,
        e.booking_date,
        e.booking_time,
        e.total_fee,
        e.paid_amount,
        e.due_amount,
        e.payment_method,
        p.fname,
        p.lname,
        p.email,
        p.phone,
        p.dob,
        p.blood_group,
        p.address,
        p.city,
        p.state,
        p.zipcode,
        'emergency' as booking_type
    FROM emergency_booking_table e
    JOIN patients p ON e.patient_id = p.id
    WHERE e.schedule_id = $schedule_id 
      AND e.time_slot = '$time_slot' 
      AND e.status = 'success'
";

// Combine both queries with UNION and order by booking_type (emergency first) and then time
$combinedQuery = "($emergencyBookingQuery) UNION ALL ($regularBookingQuery) ORDER BY booking_type DESC, booking_time ASC";
$bookingResult = $conn->query($combinedQuery);

$formattedTime = date('h:i A', strtotime($time_slot));
?>
<style>
    .appointment-report {
        max-width: 900px;
        margin: 0 auto;
        padding: 30px;
        font-family: 'Segoe UI', sans-serif;
        background: #fff;
        border: 1px solid #ddd;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    .patient-card {
        border-left: 4px solid #6c757d;
        position: relative;
        transition: all 0.3s ease;
    }

    .patient-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .emergency-patient {
        border-left: 4px solid #dc3545;
        background-color: #fff9f9;
    }

    .emergency-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background-color: #dc3545;
        color: white;
        padding: 3px 10px;
        border-radius: 3px;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .emergency-details {
        background-color: #fef2f2;
        padding: 8px;
        border-radius: 4px;
        border-left: 3px solid #dc3545;
    }

    .report-header {
        text-align: center;
        border-bottom: 2px solid #000;
        padding-bottom: 15px;
        margin-bottom: 30px;
    }

    .report-header img {
        width: 180px;
        margin-bottom: 10px;
    }

    .report-header h2 {
        margin: 10px 0;
        font-size: 24px;
        text-transform: uppercase;
    }

    .report-meta {
        margin-bottom: 30px;
    }

    .report-meta strong {
        display: inline-block;
        width: 180px;
        color: #333;
    }

    .patient-list {
        border-top: 1px solid #ccc;
    }

    .action-buttons {
        margin-top: 20px;
        text-align: right;
    }

    .action-buttons button {
        background: #0066cc;
        color: #fff;
        padding: 8px 18px;
        border: none;
        border-radius: 4px;
        margin-left: 10px;
        cursor: pointer;
    }

    .action-buttons button:hover {
        background: #004d99;
    }

    .remarks-button {
        background-color: #f39c12;
        color: white;
        padding: 8px 14px;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    .remarks-button:hover {
        background-color: #e67e22;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/themes/base/jquery-ui.css"
    type="text/css" media="all" />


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
                                <a href="/doctors"> <?= htmlspecialchars($doctor['doctor_name']) ?></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Patient List
                                
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="card">
            <div class="action-buttons">
                <button onclick="printReport()">Print</button>
                <button id="downloadPdf">Download PDF</button>
                <a href="appointment-remarks.php?btoa=<?= base64_encode($schedule_id . '|' . $time_slot) ?>"
                    class="remarks-button">Appointment Remarks</a>
                <button class="btn btn-danger" type="button"
                    onclick="openCancelModal(<?php echo $schedule_id; ?>)">Cancel</button>
            </div>
            <div class="card-body" id="printArea">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                    <div>
                        <h2 class="mb-1">Appointment Report</h2>
                        <p class="mb-0"><strong>Doctor:</strong> <?= $doctor['doctor_name'] ?></p>
                        <p class="mb-0"><strong>Specialization:</strong> <?= $doctor['specialization'] ?></p>
                        <p class="mb-0"><strong>Clinic:</strong> <?= $doctor['clinic_name'] ?> -
                            <?= $doctor['clinic_specialization'] ?>
                        </p>
                        <p class="mb-0"><strong>Date:</strong> <?= $formattedDate ?> | <strong>Time Slot:</strong>
                            <?= $formattedTime ?></p>
                    </div>
                    <div>
                        <img src="https://sftslnspanel.com/clinomart-logo.png" alt="Clinomart Logo"
                            style="max-height: 90px;">
                    </div>
                </div>

                <div class="patient-list">
                    <?php if ($bookingResult->num_rows > 0): ?>
                        <?php while ($row = $bookingResult->fetch_assoc()): ?>
                            <div
                                class="patient-card border rounded p-3 mb-3 shadow-sm <?= $row['booking_type'] === 'emergency' ? 'emergency-patient' : '' ?>">
                                <?php if ($row['booking_type'] === 'emergency'): ?>
                                    <span class="emergency-badge">EMERGENCY</span>
                                <?php endif; ?>
                                <h5 class="mb-1"><?= htmlspecialchars($row['fname'] . ' ' . $row['lname']) ?></h5>
                                <small class="text-muted"><?= $row['email'] ?> | <?= $row['phone'] ?></small>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <p><strong>DOB:</strong> <?= date('d M Y', strtotime($row['dob'])) ?></p>
                                        <p><strong>Blood Group:</strong> <?= $row['blood_group'] ?></p>
                                        <p><strong>Booking No:</strong> <?= $row['booking_no'] ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Booking Date:</strong> <?= date('d M Y', strtotime($row['booking_date'])) ?>
                                        </p>
                                        <p><strong>Address:</strong> <?= $row['address'] ?>, <?= $row['city'] ?>,
                                            <?= $row['state'] ?>         <?= $row['zipcode'] ?>
                                        </p>
                                    </div>
                                </div>
                                <?php if ($row['booking_type'] === 'emergency'): ?>
                                    <div class="emergency-details mt-2">
                                        <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> <strong>Emergency
                                                Case</strong></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted">No successful bookings found for this schedule.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>

    <div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Cancel Appointment</h5>
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                </div>
                <div class="modal-body">
                    <form id="itemForm">
                        <input type="text" class="form-control" id="cancelId" name="cancelId" placeholder="" hidden>

                        <div class="row">


                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label" for="validationCustom01">Reason for cancelation</label>
                                    <textarea name="reason" id="reason" rows="2" class="form-control"></textarea>
                                </div>
                            </div>

                        </div>
                    </form>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" type="button" onclick="cancelAppointment()" id="updateBtn">
                        <span id="updateSpinner" class="spinner-grow spinner-grow-sm d-none" role="status"
                            aria-hidden="true"></span>
                        <span id="updateText">Proceed</span>
                    </button>
                    <button type="button" onclick="closeModal()" class="btn btn-secondary">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <?php
    include('../footer.php');
    ?>


    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/hrwjbctjyqabcbkyjn5vpdxg5ssfacuass8i3pf1ussse12h/tinymce/5/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>

    <script src='src/jquery-customselect.js'></script>

    <link href='src/jquery-customselect.css' rel='stylesheet' />

    <link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/themes/smoothness/jquery-ui.min.css"
        rel="stylesheet" type="text/css" />
    <script src="https://rawgit.com/DoersGuild/jQuery.print/master/jQuery.print.js"></script>
    <script src="
https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js
"></script>
    <!-- jsPDF (Optional) for PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        document.getElementById('downloadPdf').addEventListener('click', () => {
            const {
                jsPDF
            } = window.jspdf;

            // Format today's date as dd-mm-yyyy
            const today = new Date();
            const dd = String(today.getDate()).padStart(2, '0');
            const mm = String(today.getMonth() + 1).padStart(2, '0'); // January is 0!
            const yyyy = today.getFullYear();
            const formattedDate = `${dd}-${mm}-${yyyy}`;

            html2canvas(document.querySelector("#printArea"), {
                scale: 2,
                useCORS: true,
                allowTaint: false
            }).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF('p', 'mm', 'a4');
                const imgProps = pdf.getImageProperties(imgData);
                const pdfWidth = pdf.internal.pageSize.getWidth();
                const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;
                pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
                pdf.save(`appointment-report-${formattedDate}.pdf`);
            });
        });

        function openCancelModal(id) {
            var selectedId = id;
            $("#cancelModal").modal('show');
            $("#cancelId").val(selectedId);
        }

        function closeModal() {
            $("#cancelModal").modal('hide');
        }


        function cancelAppointment() {
            var cancelId = $("#cancelId").val();
            var reason = $("#reason").val();
            $.ajax({
                url: "inc/cancelAppointment.php",
                type: 'POST',
                dataType: "json",
                data: {
                    cancelId: cancelId,
                    reason: reason
                },
                success: function (response) {
                    if (response.status === "success") {
                        $("#cancelModal").modal('hide');
                        toastr.success(response.message);
                        fetchActive();
                    } else {
                        toastr.error(response.message);

                    }
                },
                error: function (xhr, status, error) {
                    toastr.error(error);
                },
            });
        }

    </script>