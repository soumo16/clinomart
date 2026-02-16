<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../config/config.php';
header('Content-Type: text/html; charset=UTF-8');

date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');
$currentTs   = time();

/* ===============================
   VALIDATE INPUT
================================ */
if (!isset($_POST['clinicCode'])) {
    echo "<tr><td colspan='5'>Invalid request</td></tr>";
    exit;
}

$clinicCode = base64_decode($_POST['clinicCode']);
if (!$clinicCode) {
    echo "<tr><td colspan='5'>Invalid clinic</td></tr>";
    exit;
}

/* ===============================
   FETCH CLINIC ID
================================ */
$clinicCodeEsc = mysqli_real_escape_string($conn, $clinicCode);

$clinicRes = mysqli_query(
    $conn,
    "SELECT id FROM clinics WHERE clinicCode = '$clinicCodeEsc' LIMIT 1"
);

if (!$clinicRes || mysqli_num_rows($clinicRes) === 0) {
    echo "<tr><td colspan='5'>Clinic not found</td></tr>";
    exit;
}

$clinicRow = mysqli_fetch_assoc($clinicRes);
$clinic_id = (int)$clinicRow['id'];

/* ===============================
   FETCH DOCTORS + SCHEDULE
================================ */
$sql = "
SELECT 
    d.id AS doctor_id,
    d.firstName,
    d.lastName,
    d.category,
    d.specialist,
    d.doctorImg,
    d.doctorCode,
    d.whatsappNumber,
    d.liveConsult,
    cm.fees,
    GROUP_CONCAT(ds.schedule_date SEPARATOR '|') AS schedule_dates,
    GROUP_CONCAT(ds.time_slots SEPARATOR '|') AS time_slots
FROM doctors d
INNER JOIN clinic_mapping cm 
    ON cm.doctor_id = d.id AND cm.clinic_id = $clinic_id
LEFT JOIN doctor_scheduling ds
    ON ds.doctor_id = d.id AND ds.clinic_id = $clinic_id
GROUP BY d.id
ORDER BY d.firstName ASC
";

$res = mysqli_query($conn, $sql);

if (!$res || mysqli_num_rows($res) === 0) {
    echo "<tr><td colspan='5'>No doctors found</td></tr>";
    exit;
}

/* ===============================
   BUILD TABLE ROWS
================================ */
while ($row = mysqli_fetch_assoc($res)) {

    $doctorName = "Dr. {$row['firstName']} {$row['lastName']}";
    $doctorProfileLink = "doctor-profile.php?dl=" . base64_encode($row['doctorCode']);
    $img = $row['doctorImg'] ?: 'default-doctor.png';

    $fees = $row['fees']
        ? "₹ {$row['fees']}"
        : "<span class='text-danger'>Not set</span>";

    /* ===============================
       FINAL LIVE CHECK
    ================================ */
    $isLive = false;

    if (strtolower(trim($row['liveConsult'])) === 'on') {

        // Check today's schedule
        $schSql = "
            SELECT time_slots
            FROM doctor_scheduling
            WHERE doctor_id = {$row['doctor_id']}
              AND clinic_id = $clinic_id
              AND schedule_date = '$currentDate'
        ";

        $schRes = mysqli_query($conn, $schSql);

        if ($schRes && mysqli_num_rows($schRes) > 0) {
            while ($sch = mysqli_fetch_assoc($schRes)) {

                $times = json_decode($sch['time_slots'], true);
                if (!is_array($times)) continue;

                foreach ($times as $t) {
                    $slotStart = strtotime("$currentDate $t");
                    $slotEnd   = $slotStart + 3600; // +1 hour buffer

                    if ($currentTs >= $slotStart && $currentTs <= $slotEnd) {
                        $isLive = true;
                        break 2;
                    }
                }
            }
        }
    }

    /* ===============================
       SCHEDULE DATA (VIEW MODAL)
    ================================ */
    $dateSlots = [];

    if (!empty($row['schedule_dates']) && !empty($row['time_slots'])) {

        $dates = explode('|', $row['schedule_dates']);
        $slots = explode('|', $row['time_slots']);

        foreach ($dates as $i => $date) {
            if (!isset($slots[$i])) continue;

            $formattedDate = date("d-m-Y", strtotime($date));
            $decoded = json_decode($slots[$i], true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $dateSlots[$formattedDate] = $decoded;
            }
        }
    }

    /* ===============================
       OUTPUT ROW
    ================================ */
    echo "
<tr>
    <td>
        <h2 class='table-avatar'>
            <a href='$doctorProfileLink' class='avatar avatar-sm mr-2'>
                <img class='avatar-img rounded-circle'
                     src='./admin_panel/doctor/inc/$img' alt='Doctor'>
            </a>
            <a href='$doctorProfileLink'>
                $doctorName
                " . ($isLive ? "<span class='live-text-badge ml-1'>LIVE</span>" : "") . "
                <span class='text-muted small d-block'>{$row['specialist']}</span>
            </a>
        </h2>
    </td>

    <td>{$row['category']}</td>
    <td>$fees</td>

    <td>
        <button 
            class='btn btn-sm btn-outline-info view-schedule-btn'
            data-doctor='{$row['doctor_id']}'
            data-name='" . htmlspecialchars($doctorName, ENT_QUOTES) . "'
            data-schedule='" . htmlspecialchars(json_encode($dateSlots), ENT_QUOTES) . "'>
            <i class='far fa-clock mr-1'></i> View Schedule
        </button>
    </td>

    <td>
        <button class='btn btn-sm bg-primary-light book-btn'
            data-doctor='{$row['doctor_id']}'
            data-name='" . htmlspecialchars($doctorName, ENT_QUOTES) . "'>
            <i class='fas fa-calendar-check mr-1'></i> Book
        </button>
    </td>
</tr>";
}
