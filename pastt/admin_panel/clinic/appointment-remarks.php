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
list($schedule_id, $time_slot) = explode('|', base64_decode($_GET['btoa']));
$schedule_id = intval($schedule_id);
$time_slot = $conn->real_escape_string($time_slot);

// Get schedule data
$scheduleResult = $conn->query("SELECT doctor_id, schedule_date FROM doctor_scheduling WHERE id = $schedule_id LIMIT 1");
if ($scheduleResult->num_rows == 0) die("Schedule not found.");
$scheduleRow = $scheduleResult->fetch_assoc();

$doctor_id = $scheduleRow['doctor_id'];
$schedule_date = $scheduleRow['schedule_date'];
$formattedDate = date('d M Y', strtotime($schedule_date));
$formattedTime = date('h:i A', strtotime($time_slot));

// Get doctor info
$doctorQuery = "
    SELECT CONCAT('Dr. ', d.firstName, ' ', d.lastName) AS doctor_name, UPPER(d.specialist) AS specialization
    FROM doctors d
    JOIN clinic_mapping cm ON d.id = cm.doctor_id
    WHERE cm.clinic_id = '$clinic_id' AND d.status = 'approved' AND cm.discontinuestatus != 'Y' AND d.id = $doctor_id
";
$doctorResult = $conn->query($doctorQuery);
if ($doctorResult->num_rows == 0) die("Doctor not found.");
$doctor = $doctorResult->fetch_assoc();
// Regular bookings query with priority 1
$regularBookingQuery = "
    SELECT 
        b.id, b.booking_no, b.booking_date,
        p.fname, p.lname, p.phone, p.email,
        p.dob, p.blood_group, p.address, p.city, p.state, p.zipcode,
        'regular' AS booking_type,
        1 AS priority
    FROM booking_table b
    JOIN patients p ON b.patient_id = p.id
    WHERE b.schedule_id = $schedule_id
      AND b.time_slot = '$time_slot'
      AND b.status = 'success'
";

// Emergency bookings query with priority 0
$emergencyBookingQuery = "
    SELECT 
        e.id, e.booking_no, e.booking_date,
        p.fname, p.lname, p.phone, p.email,
        p.dob, p.blood_group, p.address, p.city, p.state, p.zipcode,
        'emergency' AS booking_type,
        0 AS priority
    FROM emergency_booking_table e
    JOIN patients p ON e.patient_id = p.id
    WHERE e.schedule_id = $schedule_id
      AND e.time_slot = '$time_slot'
      AND e.status = 'success'
";

// Combine both with UNION ALL and order by priority (emergency first), then booking_date
$combinedQuery = "($emergencyBookingQuery) UNION ALL ($regularBookingQuery) ORDER BY priority ASC, booking_date ASC";

$bookingResult = $conn->query($combinedQuery);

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

    .report-header p {
        font-size: 16px;
        color: #555;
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

    .patient-card {
        border-bottom: 1px solid #eee;
        padding: 15px 0;
    }

    .patient-card h3 {
        margin-bottom: 10px;
        color: #333;
    }

    .patient-card p {
        margin: 4px 0;
        color: #555;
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
                                <a href="/doctors"> <?= htmlspecialchars($doctor['doctor_name']) ?></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Appointment Remarks</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <label for="bulk-status">Change Status for Selected:</label>
                    <select id="bulk-status" class="form-control form-select-sm w-auto d-inline-block mx-2">
                        <option value="">-- Select Status --</option>
                        <option value="Present On Time">Present On Time</option>
                        <option value="Present Delay">Present Delay</option>
                        <option value="Absent">Absent</option>
                        <!-- <option value="Cancelled">Cancelled</option>
            <option value="Rescheduled">Rescheduled</option> -->
                    </select>
                    <button class="btn btn-primary btn-sm" onclick="updateBulkStatus()">Update</button>
                </div>
            </div>

           <div class="table-responsive">
    <table class="datatable table table-hover table-center mb-0">
        <thead>
            <tr>
                <th><input type="checkbox" id="select-all"></th>
                <th>Booking No</th>
                <th>Patient</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Blood Group</th>
                <th>Status</th>
                <th class="d-none">Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $remarks = [];
            $remarksQuery = $conn->query("SELECT booking_id, status FROM booking_remarks_clinic");
            while ($r = $remarksQuery->fetch_assoc()) {
                $remarks[$r['booking_id']] = $r['status'];
            }
            ?>
            <?php if ($bookingResult->num_rows > 0): ?>
                <?php while ($row = $bookingResult->fetch_assoc()): ?>
                    <?php
                    $booking_id = $row['id'];
                    $status = $remarks[$booking_id] ?? 'N/A';
                    $statusColor = match ($status) {
                        'Present On Time' => 'success',
                        'Present Delay' => 'warning',
                        'Absent' => 'danger',
                        default => 'info'
                    };
                    ?>
                    <tr class="<?= $row['booking_type'] === 'emergency' ? 'table' : '' ?>">
                        <td><input type="checkbox" class="booking-checkbox" value="<?= $booking_id ?>"></td>
                        <td>
                              
                            <?= htmlspecialchars($row['booking_no']) ?>
                         
                        </td>
                        <td> <?php if ($row['booking_type'] === 'emergency'): ?>
                                <span class="badge bg-danger text-white ms-2">EMERGENCY</span>
                            <?php endif; ?><br>
                            <?= htmlspecialchars($row['fname'] . ' ' . $row['lname']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['blood_group']) ?></td>
                        <td><span class="text-white p-2 border-radius-2 tbadge bg-<?= $statusColor ?>"><?= $status ?></span></td>
                        <td class="d-none"><button class="edit-btn" onclick="editRemarks(<?= $booking_id ?>)">✏️ Edit</button></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" class="text-center">No bookings found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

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
        document.getElementById('select-all').addEventListener('change', function() {
            const isChecked = this.checked;
            document.querySelectorAll('.booking-checkbox').forEach(cb => cb.checked = isChecked);
        });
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

        function updateBulkStatus() {
            const selectedStatus = $('#bulk-status').val();
            const selectedBookings = $('.booking-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            if (!selectedStatus) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Select a status',
                    text: 'Please choose a status from the dropdown.'
                });
                return;
            }

            if (selectedBookings.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No Bookings Selected',
                    text: 'Please select at least one booking.'
                });
                return;
            }

            Swal.fire({
                title: 'Are you sure?',
                text: `Update ${selectedBookings.length} booking(s) with status: "${selectedStatus}"?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, update',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('inc/updateRemarks.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                status: selectedStatus,
                                booking_ids: selectedBookings
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Updated!',
                                    text: 'Booking status has been updated.'
                                }).then(() => location.reload());
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Failed to update booking status.'
                                });
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong while updating.'
                            });
                        });
                }
            });
        }
    </script>