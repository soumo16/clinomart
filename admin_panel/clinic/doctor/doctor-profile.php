<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../header.php');
include_once("../config.php");
include_once("../sessionValidation.php");

/* =========================
   STEP 1: Get & Decode Doctor Code
========================= */
$encodedDoctorCode = $_GET['dl'] ?? '';
$doctorCode = base64_decode($encodedDoctorCode);

if (!$doctorCode) {
    die("Invalid doctor reference.");
}

/* =========================
   STEP 2: Fetch Doctor Details - UPDATED TO GET ALL FIELDS
========================= */
$doctorQuery = mysqli_query($conn, "
    SELECT 
        id, 
        firstName, 
        lastName, 
        doctorImg,
        phoneNumber,
        whatsappNumber,
        gender,
        dob,
        regNumber,
        specialist,
        category,
        education
    FROM doctors
    WHERE doctorCode = '$doctorCode'
    LIMIT 1
");

if (!$doctorQuery || mysqli_num_rows($doctorQuery) === 0) {
    die("Doctor not found.");
}

$doctor = mysqli_fetch_assoc($doctorQuery);
$doctorId = $doctor['id'];

/* =========================
   STEP 3: Fetch All Schedules with Clinic Info
========================= */
$schedules = [];

$scheduleQuery = mysqli_query($conn, "
    SELECT 
        ds.id AS schedule_id,
        ds.schedule_date,
        ds.time_slots,
        ds.clinic_id,

        c.clinic_name,
        c.addressLine1,
        c.phoneNumber as clinic_phone,
        c.latitude,
        c.longitude

    FROM doctor_scheduling ds
    INNER JOIN clinics c ON c.id = ds.clinic_id
    WHERE ds.doctor_id = '$doctorId'
    ORDER BY ds.schedule_date ASC
");

if ($scheduleQuery && mysqli_num_rows($scheduleQuery) > 0) {
    while ($row = mysqli_fetch_assoc($scheduleQuery)) {
        $schedules[] = $row;
    }
}

/* =========================
   STEP 4: Group Schedules by Clinic
========================= */
$clinicSchedules = [];

foreach ($schedules as $row) {
    $clinicId = $row['clinic_id'];
    $clinicSchedules[$clinicId][] = $row;
}

?>
<style>
    #dropdownMenu {
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 1000;
        display: none;
        float: left;
        min-width: 100%;
        padding: 0;
        margin: 0;
        font-size: 1rem;
        color: #212529;
        text-align: left;
        list-style: none;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0, 0, 0, 0.15);
        border-radius: 0.25rem;
    }

    /* Ensure the input group and span do not affect the dropdown menu */
    .input-group-prepend .input-group-text {
        display: flex;
        align-items: center;
    }

    .input-group {
        position: relative;
    }

    .form-control {
        width: 100%;
    }

    /* Show the dropdown menu */
    #dropdownMenu.show {
        display: block;
    }

    .doctor-name {
        font-size: 1.4rem;
        font-weight: 600;
        color: #2c3e50;
    }

    .clinic-info i {
        color: #0d6efd;
        margin-right: 6px;
    }

    .schedule-date {
        font-weight: 600;
        color: #495057;
        width: 160px;
    }

    .time-slot {
        display: inline-block;
        padding: 6px 10px;
        margin: 3px;
        border-radius: 20px;
        background-color: #e9f2ff;
        color: #0d6efd;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .time-slot:hover {
        background-color: #0d6efd;
        color: #fff;
        cursor: pointer;
        transition: 0.2s ease-in-out;
    }

    .card-header {
        background-color: #f8f9fa;
        font-weight: 600;
    }

    .doctor-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .doctor-photo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #0d6efd;
    }

    .doctor-name {
        font-size: 1.6rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 5px;
    }

    .doctor-title {
        font-size: 1rem;
        color: #6c757d;
        font-style: italic;
    }

    .doctor-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .detail-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        border-left: 4px solid #0d6efd;
    }

    .detail-card h5 {
        color: #2c3e50;
        margin-bottom: 15px;
        font-size: 1.1rem;
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 8px;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        padding-bottom: 8px;
        border-bottom: 1px dashed #dee2e6;
    }

    .detail-label {
        font-weight: 600;
        color: #495057;
        min-width: 140px;
    }

    .detail-value {
        color: #212529;
        text-align: right;
        flex: 1;
    }

    .gender-icon {
        font-size: 1.2rem;
    }

    .gender-male {
        color: #0d6efd;
    }

    .gender-female {
        color: #e83e8c;
    }

    .whatsapp-badge {
        background-color: #25D366;
        color: white;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        margin-left: 5px;
    }

    .education-item {
        margin-bottom: 5px;
        padding-left: 15px;
        position: relative;
    }

    .education-item:before {
        content: "•";
        position: absolute;
        left: 0;
        color: #0d6efd;
    }

    .clinic-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e9ecef;
    }

    .clinic-title i {
        color: #0d6efd;
        margin-right: 10px;
    }
</style>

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
                                <a href="#">Doctor</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Doctor Profiling</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <!-- Doctor Profile Card -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <!-- Doctor Header with Photo -->
                        <div class="doctor-header">
                            <?php
                            $doctorPhoto = !empty($doctor['doctorImg'])
                                ? "../../doctor/inc/" . $doctor['doctorImg']
                                : "../../doctor/inc/";
                            ?>

                            <img src="<?= $doctorPhoto; ?>" alt="Doctor Photo" class="doctor-photo">

                            <div>
                                <div class="doctor-name">
                                    Dr. <?= htmlspecialchars($doctor['firstName'] . ' ' . $doctor['lastName']); ?>
                                </div>

                                <?php if (!empty($doctor['specialist'])) : ?>
                                    <div class="doctor-title">
                                        <?= htmlspecialchars($doctor['specialist']); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($doctor['category'])) : ?>
                                    <div class="doctor-title">
                                        <?= htmlspecialchars($doctor['category']); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($doctor['regNumber'])) : ?>
                                    <div class="text-muted">
                                        Registration: <?= htmlspecialchars($doctor['regNumber']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Doctor Details Grid -->
                        <div class="doctor-details-grid">
                            <!-- Contact Information -->
                            <div class="detail-card">
                                <h5><i class="fas fa-address-card"></i> Contact Information</h5>

                                <?php if (!empty($doctor['phoneNumber'])) : ?>
                                    <div class="detail-item">
                                        <span class="detail-label">Phone Number:</span>
                                        <span class="detail-value">
                                            <a href="tel:<?= htmlspecialchars($doctor['phoneNumber']); ?>">
                                                <?= htmlspecialchars($doctor['phoneNumber']); ?>
                                            </a>
                                        </span>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($doctor['whatsappNumber'])) : ?>
                                    <div class="detail-item">
                                        <span class="detail-label">WhatsApp:</span>
                                        <span class="detail-value">
                                            <a href="https://wa.me/<?= htmlspecialchars($doctor['whatsappNumber']); ?>"
                                                target="_blank">
                                                <?= htmlspecialchars($doctor['whatsappNumber']); ?>
                                                <span class="whatsapp-badge">WhatsApp</span>
                                            </a>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Personal Information -->
                            <div class="detail-card">
                                <h5><i class="fas fa-user"></i> Personal Information</h5>

                                <?php if (!empty($doctor['gender'])) : ?>
                                    <div class="detail-item">
                                        <span class="detail-label">Gender:</span>
                                        <span class="detail-value">
                                            <?php
                                            $genderIcon = ($doctor['gender'] == 'Male') ? 'mars' : 'venus';
                                            $genderClass = ($doctor['gender'] == 'Male') ? 'gender-male' : 'gender-female';
                                            ?>
                                            <i class="fas fa-<?= $genderIcon; ?> gender-icon <?= $genderClass; ?>"></i>
                                            <?= htmlspecialchars($doctor['gender']); ?>
                                        </span>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($doctor['dob'])) : ?>
                                    <div class="detail-item">
                                        <span class="detail-label">Date of Birth:</span>
                                        <span class="detail-value">
                                            <?= date('d M Y', strtotime($doctor['dob'])); ?>
                                            (Age: <?= floor((time() - strtotime($doctor['dob'])) / 31556926); ?>)
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Professional Information -->
                            <div class="detail-card">
                                <h5><i class="fas fa-stethoscope"></i> Professional Information</h5>

                                <?php if (!empty($doctor['specialist'])) : ?>
                                    <div class="detail-item">
                                        <span class="detail-label">Specialization:</span>
                                        <span class="detail-value"><?= htmlspecialchars($doctor['specialist']); ?></span>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($doctor['category'])) : ?>
                                    <div class="detail-item">
                                        <span class="detail-label">Category:</span>
                                        <span class="detail-value"><?= htmlspecialchars($doctor['category']); ?></span>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($doctor['regNumber'])) : ?>
                                    <div class="detail-item">
                                        <span class="detail-label">Registration No:</span>
                                        <span class="detail-value"><?= htmlspecialchars($doctor['regNumber']); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Education Information -->
                            <?php if (!empty($doctor['education'])) : ?>
                                <?php
                                // Decode JSON education data
                                $educationData = json_decode($doctor['education'], true);

                                // Check if it's valid JSON and has data
                                if (is_array($educationData) && !empty($educationData)) :
                                ?>
                                    <div class="detail-card">
                                        <h5><i class="fas fa-graduation-cap"></i> Education</h5>

                                        <?php foreach ($educationData as $eduItem):
                                            if (!empty($eduItem['degree']) || !empty($eduItem['college']) || !empty($eduItem['year'])) :
                                        ?>
                                                <div class="education-item mb-3 p-2 border-bottom">
                                                    <?php if (!empty($eduItem['degree'])): ?>
                                                        <div class="fw-bold text-primary"><?= htmlspecialchars($eduItem['degree']); ?></div>
                                                    <?php endif; ?>

                                                    <?php if (!empty($eduItem['college'])): ?>
                                                        <div class="text-muted">
                                                            <i class="fas fa-university me-1"></i>
                                                            <?= htmlspecialchars($eduItem['college']); ?>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if (!empty($eduItem['year'])): ?>
                                                        <div class="text-muted small">
                                                            <i class="fas fa-calendar me-1"></i>
                                                            Year: <?= htmlspecialchars($eduItem['year']); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                        <?php
                                            endif;
                                        endforeach; ?>
                                    </div>
                                <?php
                                // Fallback for old format or invalid JSON
                                elseif (!empty(trim($doctor['education']))):
                                    // Try to display as plain text if JSON decode failed
                                ?>
                                    <div class="detail-card">
                                        <h5><i class="fas fa-graduation-cap"></i> Education</h5>
                                        <div class="education-item">
                                            <?= htmlspecialchars($doctor['education']); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Clinic Schedules Section -->
                <?php if (!empty($schedules)) : ?>
                    <?php
                    // Group schedules by clinic
                    $groupedSchedules = [];
                    foreach ($schedules as $row) {
                        $groupedSchedules[$row['clinic_id']][] = $row;
                    }
                    ?>

                    <h3 class="mb-4">Clinic Schedules</h3>

                    <?php foreach ($groupedSchedules as $clinicSchedules):
                        $clinic = $clinicSchedules[0];
                    ?>
                        <div class="card clinic-card mb-4 shadow-sm">
                            <div class="card-body">
                                <!-- Clinic Info -->
                                <div class="clinic-title">
                                    <i class="fas fa-hospital"></i>
                                    <?= htmlspecialchars($clinic['clinic_name']); ?>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <p class="mb-1">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <?= htmlspecialchars($clinic['addressLine1']); ?>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1">
                                            <i class="fas fa-phone"></i>
                                            <?= htmlspecialchars($clinic['clinic_phone']); ?>
                                        </p>
                                    </div>
                                </div>

                                <?php if (!empty($clinic['latitude']) && !empty($clinic['longitude'])) : ?>
                                    <a href="https://www.google.com/maps?q=<?= $clinic['latitude']; ?>,<?= $clinic['longitude']; ?>"
                                        target="_blank"
                                        class="btn btn-sm btn-outline-primary mb-3">
                                        <i class="fas fa-map"></i> View on Map
                                    </a>
                                <?php endif; ?>

                                <!-- Schedule Table -->
                                <table class="table table-sm align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Available Slots</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($clinicSchedules as $schedule):
                                            $slots = json_decode($schedule['time_slots'], true);
                                        ?>
                                            <tr>
                                                <td class="schedule-date">
                                                    <?= date('d M Y', strtotime($schedule['schedule_date'])); ?>
                                                </td>
                                                <td>
                                                    <?php if (is_array($slots)) : ?>
                                                        <?php foreach ($slots as $slot) : ?>
                                                            <span class="time-slot"><?= htmlspecialchars($slot); ?></span>
                                                        <?php endforeach; ?>
                                                    <?php else : ?>
                                                        <span class="text-muted">No slots</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endforeach; ?>

                <?php else : ?>
                    <div class="alert alert-warning text-center">
                        No clinic schedules available for this doctor.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
include('../footer.php');
?>