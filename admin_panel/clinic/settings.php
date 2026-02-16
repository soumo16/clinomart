<?php
error_reporting(E_ALL);
session_start();

include_once("../config/config.php");
include_once("sessionValidation.php");

/* ===================== AUTH CHECK ===================== */
if (
    !isset($_SESSION["clinic_usertype"]) ||
    !in_array($_SESSION["clinic_usertype"], ['doctor', 'clinic'])
) {
    header("Location: ../login.php");
    exit;
}

$usertype = $_SESSION["clinic_usertype"];
$userId   = null;

/* ===================== USER ID ===================== */
if ($usertype === 'doctor') {
    $userId = $_SESSION['clinic_userid'] ?? null;
} elseif ($usertype === 'clinic') {
    $userId = $_SESSION['clinic_userid'] ?? null;
}

if (!$userId) {
    echo "Invalid session";
    exit;
}

/* ===================== FETCH PROFILE ===================== */
if ($usertype === 'doctor') {
    $sql = "SELECT * FROM doctors WHERE id = '$userId' LIMIT 1";
} else {
    $sql = "SELECT * FROM clinics WHERE id = '$userId' LIMIT 1";
}

$res  = mysqli_query($conn, $sql);
$row  = mysqli_fetch_assoc($res);

if (!$row) {
    echo "Profile not found";
    exit;
}

/* ===================== CHECK FOR PENDING REQUESTS ===================== */
$pendingRequest = null;
$pendingData = [];
if ($usertype === 'doctor') {
    $checkSql = "SELECT * FROM profile_requests WHERE doctor_id = '$userId' AND status = 'pending' ORDER BY id DESC LIMIT 1";
} else {
    $checkSql = "SELECT * FROM profile_requests WHERE clinic_id = '$userId' AND status = 'pending' ORDER BY id DESC LIMIT 1";
}
$checkRes = mysqli_query($conn, $checkSql);
if ($checkRes && mysqli_num_rows($checkRes) > 0) {
    $pendingRequest = mysqli_fetch_assoc($checkRes);

    // Decode JSON fields for pending request
    if (!empty($pendingRequest['education'])) {
        $pendingRequest['education'] = json_decode($pendingRequest['education'], true) ?: [];
    }
    if (!empty($pendingRequest['experience'])) {
        $pendingRequest['experience'] = json_decode($pendingRequest['experience'], true) ?: [];
    }
    if (!empty($pendingRequest['additional_images'])) {
        $pendingRequest['additional_images'] = json_decode($pendingRequest['additional_images'], true) ?: [];
    }

    // Format date in IST
    $timestamp = $pendingRequest['created_at'] ?? $pendingRequest['timestamp'] ?? time();
    if (is_numeric($timestamp)) {
        $pendingRequest['formatted_date'] = date('F j, Y, g:i a', $timestamp);
    } else {
        $pendingRequest['formatted_date'] = date('F j, Y, g:i a', strtotime($timestamp));
    }
}

$additionalImages = [];

if (!empty($row['additional_images'])) {
    $additionalImages = json_decode($row['additional_images'], true);
    if (!is_array($additionalImages)) {
        $additionalImages = [];
    }
}

$educationData = [];
if (!empty($row['education'])) {
    $educationData = json_decode($row['education'], true);
    if (!is_array($educationData)) {
        $educationData = [];
    }
}

$experienceData = [];
if (!empty($row['experience'])) {
    $experienceData = json_decode($row['experience'], true);
    if (!is_array($experienceData)) {
        $experienceData = [];
    }
}


include('header.php');

?>
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">

<div class="page-wrapper">
    <div class="content container-fluid">

        <!-- ===================== HEADER ===================== -->
        <div class="page-header">
            <h3 class="page-title">Profile Settings</h3>
        </div>

        <!-- ===================== PENDING REQUEST ALERT ===================== -->
        <?php if ($pendingRequest): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <h5 class="alert-heading"><i class="fas fa-clock"></i> Pending Profile Changes</h5>
                <p>You have profile changes pending admin approval. Your changes will be applied once approved.</p>
                <p><strong>Request Date:</strong> <?= $pendingRequest['formatted_date']; ?></p>

                <!-- Show summary of changes -->
                <div class="mt-3">
                    <h6><strong>Pending Changes:</strong></h6>
                    <ul class="mb-0">
                        <?php if ($usertype === 'doctor'): ?>
                            <?php if ($row['firstName'] !== $pendingRequest['firstName']): ?>
                                <li><strong>First Name:</strong> <?= htmlspecialchars($row['firstName']); ?> → <?= htmlspecialchars($pendingRequest['firstName']); ?></li>
                            <?php endif; ?>
                            <?php if ($row['lastName'] !== $pendingRequest['lastName']): ?>
                                <li><strong>Last Name:</strong> <?= htmlspecialchars($row['lastName']); ?> → <?= htmlspecialchars($pendingRequest['lastName']); ?></li>
                            <?php endif; ?>
                            <?php if ($row['email'] !== $pendingRequest['email']): ?>
                                <li><strong>Email:</strong> <?= htmlspecialchars($row['email']); ?> → <?= htmlspecialchars($pendingRequest['email']); ?></li>
                            <?php endif; ?>
                            <?php if ($row['gender'] !== $pendingRequest['gender']): ?>
                                <li><strong>Gender:</strong> <?= htmlspecialchars($row['gender']); ?> → <?= htmlspecialchars($pendingRequest['gender']); ?></li>
                            <?php endif; ?>
                            <?php if ($row['regNumber'] !== $pendingRequest['regNumber']): ?>
                                <li><strong>Registration No:</strong> <?= htmlspecialchars($row['regNumber']); ?> → <?= htmlspecialchars($pendingRequest['regNumber']); ?></li>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php if ($row['clinic_name'] !== $pendingRequest['clinic_name']): ?>
                                <li><strong>Clinic Name:</strong> <?= htmlspecialchars($row['clinic_name']); ?> → <?= htmlspecialchars($pendingRequest['clinic_name']); ?></li>
                            <?php endif; ?>
                            <?php if ($row['email'] !== $pendingRequest['email']): ?>
                                <li><strong>Email:</strong> <?= htmlspecialchars($row['email']); ?> → <?= htmlspecialchars($pendingRequest['email']); ?></li>
                            <?php endif; ?>
                            <?php if ($row['phoneNumber'] !== $pendingRequest['phoneNumber']): ?>
                                <li><strong>Phone:</strong> <?= htmlspecialchars($row['phoneNumber']); ?> → <?= htmlspecialchars($pendingRequest['phoneNumber']); ?></li>
                            <?php endif; ?>
                            <?php if ($row['altphoneNumber'] !== $pendingRequest['altphoneNumber']): ?>
                                <li><strong>Alt Phone:</strong> <?= htmlspecialchars($row['altphoneNumber']); ?> → <?= htmlspecialchars($pendingRequest['altphoneNumber']); ?></li>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if ($row['bio'] !== $pendingRequest['bio']): ?>
                            <li><strong>Bio:</strong> Updated (pending review)</li>
                        <?php endif; ?>

                        <?php if ($row['services'] !== $pendingRequest['services']): ?>
                            <li><strong>Services:</strong> Updated</li>
                        <?php endif; ?>

                        <?php if ($row['specialist'] !== $pendingRequest['specialist']): ?>
                            <li><strong>Specialist/Speciality:</strong> Updated</li>
                        <?php endif; ?>

                        <?php if (
                            $row['addressLine1'] !== $pendingRequest['addressLine1'] ||
                            $row['addressLine2'] !== $pendingRequest['addressLine2'] ||
                            $row['city'] !== $pendingRequest['city'] ||
                            $row['state'] !== $pendingRequest['state'] ||
                            $row['country'] !== $pendingRequest['country'] ||
                            $row['postalCode'] !== $pendingRequest['postalCode']
                        ): ?>
                            <li><strong>Address:</strong> Updated</li>
                        <?php endif; ?>

                        <?php if ($usertype === 'doctor'): ?>
                            <?php if (!empty($pendingRequest['education'])): ?>
                                <?php
                                $currentEdu = json_decode($row['education'] ?? '[]', true) ?: [];
                                $pendingEdu = $pendingRequest['education'];
                                if (json_encode($currentEdu) !== json_encode($pendingEdu)): ?>
                                    <li><strong>Education:</strong> Updated</li>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if (!empty($pendingRequest['experience'])): ?>
                                <?php
                                $currentExp = json_decode($row['experience'] ?? '[]', true) ?: [];
                                $pendingExp = $pendingRequest['experience'];
                                if (json_encode($currentExp) !== json_encode($pendingExp)): ?>
                                    <li><strong>Experience:</strong> Updated</li>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php if (!empty($pendingRequest['additional_images'])): ?>
                                <?php
                                $currentImages = json_decode($row['additional_images'] ?? '[]', true) ?: [];
                                $pendingImages = $pendingRequest['additional_images'];
                                if (json_encode($currentImages) !== json_encode($pendingImages)): ?>
                                    <li><strong>Additional Images:</strong> <?= count($pendingImages); ?> image(s) pending</li>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if (($usertype === 'doctor' && $row['doctorImg'] !== $pendingRequest['doctorImg']) ||
                            ($usertype === 'clinic' && $row['clinicImg'] !== $pendingRequest['clinicImg'])
                        ): ?>
                            <li><strong>Profile Image:</strong> Updated</li>
                        <?php endif; ?>
                    </ul>
                </div>

                <hr>
                <p class="mb-0">You cannot make new changes until this request is approved or rejected.</p>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <!-- ===================== PROFILE CARD ===================== -->
        <div class="card mb-4">
            <div class="card-body d-flex align-items-center justify-content-between">

                <form id="profileForm" enctype="multipart/form-data">

                    <!-- LEFT SIDE: IMAGE + CLINIC CODE -->
                    <div class="d-flex align-items-center gap-3">

                        <!-- IMAGE -->
                        <?php
                        if ($usertype === 'doctor') {
                            $imgPath  = '../doctor/inc/';
                            $imgFile  = $row['doctorImg'];
                            $imgField = 'doctorImg';
                            $pendingImg = $pendingRequest['doctorImg'] ?? null;
                        } else {
                            $imgPath  = '../onboardings/inc/';
                            $imgFile  = $row['clinicImg'];
                            $imgField = 'clinicImg';
                            $pendingImg = $pendingRequest['clinicImg'] ?? null;
                        }
                        ?>

                        <!-- PROFILE IMAGE PREVIEW -->
                        <div class="position-relative">
                            <img
                                id="profilePreview"
                                src="<?= $imgPath . htmlspecialchars($pendingImg ?? $imgFile, ENT_QUOTES, 'UTF-8'); ?>"
                                style="width:100px;height:100px;border-radius:50%;object-fit:cover;margin-right:10px;cursor:pointer;"
                                onclick="document.getElementById('profileImageInput').click();">
                            <?php if ($pendingRequest && $pendingImg && $imgFile !== $pendingImg): ?>
                                <span class="badge badge-warning position-absolute" style="top: -5px; right: -5px;">
                                    Pending
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- FILE INPUT (OPTIONAL NEW IMAGE) -->
                        <input
                            type="file"
                            name="<?= $imgField; ?>"
                            id="profileImageInput"
                            accept="image/*"
                            hidden
                            <?= $pendingRequest ? 'disabled' : ''; ?>>

                        <!-- ✅ HIDDEN FALLBACK (FOR BOTH CLINIC & DOCTOR) -->
                        <input
                            type="hidden"
                            name="existing_profile_image"
                            value="<?= htmlspecialchars($imgFile, ENT_QUOTES, 'UTF-8'); ?>">


                        <!-- CLINIC CODE -->
                        <?php if (!empty($row['clinicCode']) || !empty($row['doctorCode'])): ?>
                            <div>
                                <small class="text-muted d-block">
                                    <?= !empty($row['clinicCode']) ? 'Clinic Code' : 'Doctor Code'; ?>
                                </small>

                                <span class="badge bg-primary fs-6 px-3 py-2">
                                    <?= htmlspecialchars(
                                        !empty($row['clinicCode']) ? $row['clinicCode'] : $row['doctorCode'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>
                                </span>
                            </div>
                        <?php endif; ?>

                    </div>

                    <!-- RIGHT SIDE: TOGGLES -->
                    <!-- RIGHT SIDE: TOGGLES -->
                    <div class="d-flex gap-4">
                        <div>
                            <label class="d-block mb-1">Live Consult</label>
                            <input
                                type="checkbox"
                                name="liveConsult"
                                id="liveConsult"
                                data-toggle="toggle"
                                data-on="On"
                                data-off="Off"
                                <?= (!empty($row['liveConsult']) && $row['liveConsult'] == 'on') ? 'checked' : ''; ?>
                                <?= $pendingRequest ? 'disabled' : ''; ?>>

                            <!-- Hidden input to ensure value is always sent -->
                            <input type="hidden" name="liveConsult_value" id="liveConsultValue"
                                value="<?= (!empty($row['liveConsult']) && ($row['liveConsult'] == 'on' || $row['liveConsult'] == 1)) ? 'on' : 'off'; ?>">
                        </div>

                        <?php if ($usertype === 'clinic'): ?>
                            <div>
                                <label class="d-block mb-1">Location</label>
                                <input
                                    type="checkbox"
                                    name="location"
                                    id="location"
                                    data-toggle="toggle"
                                    data-on="Urban"
                                    data-off="Rural"
                                    <?= (!empty($row['location']) && strtolower($row['location']) === 'urban') ? 'checked' : ''; ?>
                                    <?= $pendingRequest ? 'disabled' : ''; ?>>

                                <!-- Hidden input for location value -->
                                <input type="hidden" name="location_value" id="locationValue"
                                    value="<?= (!empty($row['location'])) ? htmlspecialchars($row['location']) : 'Rural'; ?>">
                            </div>
                        <?php endif; ?>
                    </div>
            </div>
        </div>

        <!-- ===================== TABS ===================== -->
        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#details">Profile</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#password">Password</a>
            </li>
        </ul>

        <div class="tab-content">

            <!-- ===================== PROFILE TAB ===================== -->
            <div class="tab-pane fade show active" id="details">
                <div class="card">
                    <div class="card-body">

                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        <input type="hidden" name="usertype" value="<?= $usertype; ?>">

                        <?php if ($usertype === 'doctor'): ?>

                            <!-- BASIC INFO -->
                            <div class="row">
                                <div class="col-md-6">
                                    <label>First Name</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="firstName"
                                            value="<?= htmlspecialchars($pendingRequest['firstName'] ?? $row['firstName']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['firstName']) && $row['firstName'] !== $pendingRequest['firstName']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['firstName']) && $row['firstName'] !== $pendingRequest['firstName']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['firstName']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label>Last Name</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="lastName"
                                            value="<?= htmlspecialchars($pendingRequest['lastName'] ?? $row['lastName']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['lastName']) && $row['lastName'] !== $pendingRequest['lastName']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['lastName']) && $row['lastName'] !== $pendingRequest['lastName']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['lastName']); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Email</label>
                                    <div class="input-group">
                                        <input type="email" class="form-control" name="email"
                                            value="<?= htmlspecialchars($pendingRequest['email'] ?? $row['email']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['email']) && $row['email'] !== $pendingRequest['email']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['email']) && $row['email'] !== $pendingRequest['email']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['email']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-3">
                                    <label>Phone</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="phoneNumber"
                                            value="<?= htmlspecialchars($pendingRequest['phoneNumber'] ?? $row['phoneNumber']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['phoneNumber']) && $row['phoneNumber'] !== $pendingRequest['phoneNumber']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['phoneNumber']) && $row['phoneNumber'] !== $pendingRequest['phoneNumber']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['phoneNumber']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-3">
                                    <label>WhatsApp Number</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="whatsappNumber"
                                            value="<?= htmlspecialchars($pendingRequest['whatsappNumber'] ?? $row['whatsappNumber']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>

                                        <?php if ($pendingRequest && isset($pendingRequest['whatsappNumber']) && $row['whatsappNumber'] !== $pendingRequest['whatsappNumber']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($pendingRequest && isset($pendingRequest['whatsappNumber']) && $row['whatsappNumber'] !== $pendingRequest['whatsappNumber']): ?>
                                        <small class="text-muted">
                                            Current: <?= htmlspecialchars($row['whatsappNumber']); ?>
                                        </small>
                                    <?php endif; ?>
                                </div>

                            </div>

                            <!-- PROFESSIONAL INFO -->
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Gender</label>
                                    <div class="input-group">
                                        <select class="form-control" name="gender" <?= $pendingRequest ? 'disabled' : ''; ?>>
                                            <?php
                                            $currentGender = $pendingRequest['gender'] ?? $row['gender'];
                                            $genders = ['Male', 'Female', 'Other'];
                                            foreach ($genders as $gender): ?>
                                                <option value="<?= $gender; ?>" <?= $currentGender === $gender ? 'selected' : ''; ?>>
                                                    <?= $gender; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <?php if ($pendingRequest && isset($pendingRequest['gender']) && $row['gender'] !== $pendingRequest['gender']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['gender']) && $row['gender'] !== $pendingRequest['gender']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['gender']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label>Registration No</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="regNumber"
                                            value="<?= htmlspecialchars($pendingRequest['regNumber'] ?? $row['regNumber']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['regNumber']) && $row['regNumber'] !== $pendingRequest['regNumber']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['regNumber']) && $row['regNumber'] !== $pendingRequest['regNumber']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['regNumber']); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Date of Birth</label>
                                    <div class="input-group">
                                        <input type="date" class="form-control" name="dob"
                                            value="<?= htmlspecialchars($pendingRequest['dob'] ?? $row['dob'] ?? ''); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['dob']) && $row['dob'] !== $pendingRequest['dob']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['dob']) && $row['dob'] !== $pendingRequest['dob']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['dob'] ?? ''); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label>Category</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="category"
                                            value="<?= htmlspecialchars($pendingRequest['category'] ?? $row['category'] ?? ''); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['category']) && $row['category'] !== $pendingRequest['category']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['category']) && $row['category'] !== $pendingRequest['category']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['category'] ?? ''); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- EDUCATION - Show pending changes -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <label class="fw-bold mb-3">Education</label>

                                    <?php if ($pendingRequest && !empty($pendingRequest['education'])): ?>
                                        <?php
                                        $currentEdu = json_decode($row['education'] ?? '[]', true) ?: [];
                                        $pendingEdu = $pendingRequest['education'];
                                        if (json_encode($currentEdu) !== json_encode($pendingEdu)): ?>
                                            <div class="alert alert-info mb-3">
                                                <strong><i class="fas fa-clock"></i> Pending Education Changes:</strong>
                                                <ul class="mb-0 mt-2">
                                                    <?php foreach ($pendingEdu as $edu): ?>
                                                        <li>
                                                            <?= htmlspecialchars($edu['degree'] ?? ''); ?> -
                                                            <?= htmlspecialchars($edu['college'] ?? ''); ?> -
                                                            <?= htmlspecialchars($edu['year'] ?? ''); ?>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                    <table class="table table-bordered" id="educationTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Degree</th>
                                                <th>College</th>
                                                <th>Year</th>
                                                <?php if (!$pendingRequest): ?>
                                                    <th width="80">Action</th>
                                                <?php endif; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $displayEducation = $pendingRequest['education'] ?? $educationData;
                                            foreach ($displayEducation as $edu): ?>
                                                <tr>
                                                    <td><input type="text" class="form-control edu-degree" value="<?= htmlspecialchars($edu['degree']); ?>" <?= $pendingRequest ? 'readonly' : ''; ?>></td>
                                                    <td><input type="text" class="form-control edu-college" value="<?= htmlspecialchars($edu['college']); ?>" <?= $pendingRequest ? 'readonly' : ''; ?>></td>
                                                    <td><input type="text" class="form-control edu-year" value="<?= htmlspecialchars($edu['year']); ?>" <?= $pendingRequest ? 'readonly' : ''; ?>></td>
                                                    <?php if (!$pendingRequest): ?>
                                                        <td>
                                                            <button type="button" class="btn btn-sm btn-danger" onclick="removeEducationRow(this)">✕</button>
                                                        </td>
                                                    <?php endif; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>

                                    <?php if (!$pendingRequest): ?>
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addEducationRow()">
                                            + Add Education
                                        </button>
                                    <?php endif; ?>

                                    <!-- JSON OUTPUT -->
                                    <input type="hidden" name="education" id="educationJson">
                                </div>
                            </div>

                            <!-- EXPERIENCE - Show pending changes -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <label class="fw-bold mb-3">Experience</label>

                                    <?php if ($pendingRequest && !empty($pendingRequest['experience'])): ?>
                                        <?php
                                        $currentExp = json_decode($row['experience'] ?? '[]', true) ?: [];
                                        $pendingExp = $pendingRequest['experience'];
                                        if (json_encode($currentExp) !== json_encode($pendingExp)): ?>
                                            <div class="alert alert-info mb-3">
                                                <strong><i class="fas fa-clock"></i> Pending Experience Changes:</strong>
                                                <ul class="mb-0 mt-2">
                                                    <?php foreach ($pendingExp as $exp): ?>
                                                        <li>
                                                            <?= htmlspecialchars($exp['hospital'] ?? ''); ?> -
                                                            <?= htmlspecialchars($exp['designation'] ?? ''); ?>
                                                            (<?= htmlspecialchars($exp['from'] ?? ''); ?> to <?= htmlspecialchars($exp['to'] ?? ''); ?>)
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="experienceTable">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Hospital / Clinic</th>
                                                    <th>Designation</th>
                                                    <th>From</th>
                                                    <th>To</th>
                                                    <?php if (!$pendingRequest): ?>
                                                        <th width="80">Action</th>
                                                    <?php endif; ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $displayExperience = $pendingRequest['experience'] ?? $experienceData;
                                                if (!empty($displayExperience)):
                                                    foreach ($displayExperience as $exp): ?>
                                                        <tr>
                                                            <td>
                                                                <input type="text" class="form-control exp-hospital"
                                                                    value="<?= htmlspecialchars($exp['hospital'] ?? ''); ?>"
                                                                    <?= $pendingRequest ? 'readonly' : ''; ?>>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control exp-designation"
                                                                    value="<?= htmlspecialchars($exp['designation'] ?? ''); ?>"
                                                                    <?= $pendingRequest ? 'readonly' : ''; ?>>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control exp-from"
                                                                    value="<?= htmlspecialchars($exp['from'] ?? ''); ?>"
                                                                    <?= $pendingRequest ? 'readonly' : ''; ?>>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control exp-to"
                                                                    value="<?= htmlspecialchars($exp['to'] ?? ''); ?>"
                                                                    <?= $pendingRequest ? 'readonly' : ''; ?>>
                                                            </td>
                                                            <?php if (!$pendingRequest): ?>
                                                                <td class="text-center">
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-danger"
                                                                        onclick="removeExperienceRow(this)">
                                                                        ✕
                                                                    </button>
                                                                </td>
                                                            <?php endif; ?>
                                                        </tr>
                                                <?php endforeach;
                                                endif; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <?php if (!$pendingRequest): ?>
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            onclick="addExperienceRow()">
                                            + Add Experience
                                        </button>
                                    <?php endif; ?>

                                    <!-- JSON OUTPUT -->
                                    <input type="hidden" name="experience" id="experienceJson">
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Services</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="services"
                                            value="<?= htmlspecialchars($pendingRequest['services'] ?? $row['services'] ?? ''); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['services']) && $row['services'] !== $pendingRequest['services']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['services']) && $row['services'] !== $pendingRequest['services']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['services'] ?? ''); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label>Specialist</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="specialist"
                                            value="<?= htmlspecialchars($pendingRequest['specialist'] ?? $row['specialist'] ?? ''); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['specialist']) && $row['specialist'] !== $pendingRequest['specialist']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['specialist']) && $row['specialist'] !== $pendingRequest['specialist']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['specialist'] ?? ''); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- ADDRESS INFO -->
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Address Line 1</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="addressLine1"
                                            value="<?= htmlspecialchars($pendingRequest['addressLine1'] ?? $row['addressLine1'] ?? ''); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['addressLine1']) && $row['addressLine1'] !== $pendingRequest['addressLine1']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['addressLine1']) && $row['addressLine1'] !== $pendingRequest['addressLine1']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['addressLine1'] ?? ''); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label>Address Line 2</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="addressLine2"
                                            value="<?= htmlspecialchars($pendingRequest['addressLine2'] ?? $row['addressLine2'] ?? ''); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['addressLine2']) && $row['addressLine2'] !== $pendingRequest['addressLine2']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['addressLine2']) && $row['addressLine2'] !== $pendingRequest['addressLine2']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['addressLine2'] ?? ''); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <label>City</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="city"
                                            value="<?= htmlspecialchars($pendingRequest['city'] ?? $row['city'] ?? ''); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['city']) && $row['city'] !== $pendingRequest['city']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['city']) && $row['city'] !== $pendingRequest['city']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['city'] ?? ''); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <label>State</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="state"
                                            value="<?= htmlspecialchars($pendingRequest['state'] ?? $row['state'] ?? ''); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['state']) && $row['state'] !== $pendingRequest['state']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['state']) && $row['state'] !== $pendingRequest['state']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['state'] ?? ''); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <label>Country</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="country"
                                            value="<?= htmlspecialchars($pendingRequest['country'] ?? $row['country'] ?? ''); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['country']) && $row['country'] !== $pendingRequest['country']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['country']) && $row['country'] !== $pendingRequest['country']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['country'] ?? ''); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <label>Postal Code</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="postalCode"
                                            value="<?= htmlspecialchars($pendingRequest['postalCode'] ?? $row['postalCode'] ?? ''); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['postalCode']) && $row['postalCode'] !== $pendingRequest['postalCode']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['postalCode']) && $row['postalCode'] !== $pendingRequest['postalCode']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['postalCode'] ?? ''); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                        <?php else: ?>
                            <!-- CLINIC FIELDS -->
                            <div class="row">
                                <div class="col-md-6">
                                    <label>Clinic Name</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="clinic_name"
                                            value="<?= htmlspecialchars($pendingRequest['clinic_name'] ?? $row['clinic_name']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['clinic_name']) && $row['clinic_name'] !== $pendingRequest['clinic_name']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['clinic_name']) && $row['clinic_name'] !== $pendingRequest['clinic_name']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['clinic_name']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label>Email</label>
                                    <div class="input-group">
                                        <input type="email" class="form-control" name="email"
                                            value="<?= htmlspecialchars($pendingRequest['email'] ?? $row['email']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['email']) && $row['email'] !== $pendingRequest['email']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['email']) && $row['email'] !== $pendingRequest['email']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['email']); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Phone</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="phoneNumber"
                                            value="<?= htmlspecialchars($pendingRequest['phoneNumber'] ?? $row['phoneNumber']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['phoneNumber']) && $row['phoneNumber'] !== $pendingRequest['phoneNumber']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['phoneNumber']) && $row['phoneNumber'] !== $pendingRequest['phoneNumber']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['phoneNumber']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label>Alt Phone</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="altphoneNumber"
                                            value="<?= htmlspecialchars($pendingRequest['altphoneNumber'] ?? $row['altphoneNumber']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['altphoneNumber']) && $row['altphoneNumber'] !== $pendingRequest['altphoneNumber']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['altphoneNumber']) && $row['altphoneNumber'] !== $pendingRequest['altphoneNumber']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['altphoneNumber']); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Address Line 1</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="addressLine1"
                                            value="<?= htmlspecialchars($pendingRequest['addressLine1'] ?? $row['addressLine1']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['addressLine1']) && $row['addressLine1'] !== $pendingRequest['addressLine1']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['addressLine1']) && $row['addressLine1'] !== $pendingRequest['addressLine1']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['addressLine1']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label>Address Line 2</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="addressLine2"
                                            value="<?= htmlspecialchars($pendingRequest['addressLine2'] ?? $row['addressLine2']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['addressLine2']) && $row['addressLine2'] !== $pendingRequest['addressLine2']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['addressLine2']) && $row['addressLine2'] !== $pendingRequest['addressLine2']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['addressLine2']); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <label>State</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="state"
                                            value="<?= htmlspecialchars($pendingRequest['state'] ?? $row['state']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['state']) && $row['state'] !== $pendingRequest['state']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['state']) && $row['state'] !== $pendingRequest['state']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['state']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-2">
                                    <label>Country</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="country"
                                            value="<?= htmlspecialchars($pendingRequest['country'] ?? $row['country']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['country']) && $row['country'] !== $pendingRequest['country']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['country']) && $row['country'] !== $pendingRequest['country']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['country']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-2">
                                    <label>Postal</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="postalCode"
                                            value="<?= htmlspecialchars($pendingRequest['postalCode'] ?? $row['postalCode']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['postalCode']) && $row['postalCode'] !== $pendingRequest['postalCode']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['postalCode']) && $row['postalCode'] !== $pendingRequest['postalCode']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['postalCode']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <label>City</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="city"
                                            value="<?= htmlspecialchars($pendingRequest['city'] ?? $row['city']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['city']) && $row['city'] !== $pendingRequest['city']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['city']) && $row['city'] !== $pendingRequest['city']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['city']); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Longitude</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="longitude"
                                            value="<?= htmlspecialchars($pendingRequest['longitude'] ?? $row['longitude']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['longitude']) && $row['longitude'] !== $pendingRequest['longitude']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['longitude']) && $row['longitude'] !== $pendingRequest['longitude']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['longitude']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label>Latitude</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="latitude"
                                            value="<?= htmlspecialchars($pendingRequest['latitude'] ?? $row['latitude']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['latitude']) && $row['latitude'] !== $pendingRequest['latitude']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['latitude']) && $row['latitude'] !== $pendingRequest['latitude']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['latitude']); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label>Services</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="services"
                                            value="<?= htmlspecialchars($pendingRequest['services'] ?? $row['services']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['services']) && $row['services'] !== $pendingRequest['services']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['services']) && $row['services'] !== $pendingRequest['services']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['services']); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label>Speciality</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="specialist"
                                            value="<?= htmlspecialchars($pendingRequest['specialist'] ?? $row['specialist']); ?>"
                                            <?= $pendingRequest ? 'readonly' : ''; ?>>
                                        <?php if ($pendingRequest && isset($pendingRequest['specialist']) && $row['specialist'] !== $pendingRequest['specialist']): ?>
                                            <div class="input-group-append">
                                                <span class="input-group-text badge-warning" title="Pending change">
                                                    <i class="fas fa-clock"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($pendingRequest && isset($pendingRequest['specialist']) && $row['specialist'] !== $pendingRequest['specialist']): ?>
                                        <small class="text-muted">Current: <?= htmlspecialchars($row['specialist']); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                        <?php endif; ?>

                        <!-- BIO with pending indicator -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <label>Bio</label>
                                <?php if ($pendingRequest && isset($pendingRequest['bio']) && $row['bio'] !== $pendingRequest['bio']): ?>
                                    <div class="alert alert-info mb-2">
                                        <strong><i class="fas fa-clock"></i> Pending Bio Changes:</strong>
                                        <div class="mt-1">New bio is pending review</div>
                                    </div>
                                <?php endif; ?>
                                <textarea
                                    name="bio"
                                    id="bio"
                                    rows="6"
                                    class="form-control"
                                    <?= $pendingRequest ? 'readonly' : ''; ?>><?= htmlspecialchars($pendingRequest['bio'] ?? $row['bio'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>
                        </div>

                        <?php if ($usertype === 'clinic'): ?>
                            <div class="row mt-4">
                                <div class="col-md-12">

                                    <label class="fw-bold mb-3">Images</label>

                                    <!-- ✅ EXISTING IMAGES JSON -->
                                    <input
                                        type="hidden"
                                        name="existing_additional_images"
                                        id="existingAdditionalImages"
                                        value='<?= htmlspecialchars(json_encode($additionalImages), ENT_QUOTES, "UTF-8"); ?>'>

                                    <!-- ✅ DELETED IMAGES JSON -->
                                    <input
                                        type="hidden"
                                        name="deleted_images"
                                        id="deletedImages"
                                        value='[]'>

                                    <!-- ✅ REPLACED IMAGES MAPPING -->
                                    <input
                                        type="hidden"
                                        name="replaced_images"
                                        id="replacedImages"
                                        value='{}'>

                                    <?php if (!empty($additionalImages) || ($pendingRequest && !empty($pendingRequest['additional_images']))): ?>
                                        <?php
                                        $displayImages = $pendingRequest['additional_images'] ?? $additionalImages;
                                        if (!empty($displayImages)): ?>
                                            <div class="d-flex flex-wrap" style="gap:16px;">
                                                <?php foreach ($displayImages as $img): ?>
                                                    <div class="text-center mb-3 position-relative">
                                                        <img
                                                            src="../onboardings/inc/<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>"
                                                            class="mb-2"
                                                            style="width:120px;height:120px;object-fit:cover;border-radius:10px;border:1px solid #ddd;">

                                                        <?php if ($pendingRequest && !in_array($img, $additionalImages)): ?>
                                                            <span class="badge badge-warning position-absolute" style="top: -5px; right: -5px;">
                                                                New
                                                            </span>
                                                        <?php endif; ?>

                                                        <div class="d-flex justify-content-center">
                                                            <?php if (!$pendingRequest): ?>
                                                                <input
                                                                    type="file"
                                                                    class="replace-image-input"
                                                                    data-image="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>"
                                                                    accept="image/*"
                                                                    hidden>
                                                                <button
                                                                    type="button"
                                                                    class="btn btn-sm btn-outline-danger mr-2"
                                                                    onclick="deleteImage('<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>')">
                                                                    Delete
                                                                </button>

                                                                <button
                                                                    type="button"
                                                                    class="btn btn-sm btn-outline-primary"
                                                                    onclick="triggerReplace(this)">
                                                                    Replace
                                                                </button>
                                                            <?php endif; ?>
                                                        </div>

                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <p class="text-muted">No additional images uploaded</p>
                                    <?php endif; ?>

                                    <!-- ✅ ONLY FILE INPUT HAS name -->
                                    <?php if (!$pendingRequest): ?>
                                        <div class="mt-4">
                                            <label class="mb-1">Upload More Images</label>
                                            <input
                                                type="file"
                                                name="additional_images[]"
                                                id="additional_images_input"
                                                class="form-control"
                                                multiple
                                                accept="image/*">
                                            <small class="text-muted">Images will be sent for admin approval</small>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($pendingRequest): ?>
                            <div class="alert alert-info mt-4">
                                <i class="fas fa-info-circle"></i> Your profile changes are pending admin approval. You cannot make new changes until this request is processed.
                            </div>
                        <?php else: ?>
                            <button type="submit" class="btn btn-primary mt-4" id="saveChangesBtn">Save Changes</button>
                        <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ===================== PASSWORD TAB ===================== -->
            <div class="tab-pane fade" id="password">
                <div class="card">
                    <div class="card-body">

                        <form id="passwordForm">
                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                            <input type="hidden" name="usertype" value="<?= $usertype; ?>">

                            <div class="form-group">
                                <label>New Password</label>
                                <input type="password" class="form-control" name="newPassword">
                            </div>

                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" class="form-control" name="confirmPassword">
                            </div>

                            <button type="submit" class="btn btn-warning">Change Password</button>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
</div>

<?php
include('./footer.php');
?>
<script src="https://cdn.tiny.cloud/1/hrwjbctjyqabcbkyjn5vpdxg5ssfacuass8i3pf1ussse12h/tinymce/5/tinymce.min.js"
    referrerpolicy="origin"></script>
<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize toggles only if not pending
        <?php if (!$pendingRequest): ?>
            $('#liveConsult').bootstrapToggle({
                on: 'On',
                off: 'Off',
                onstyle: 'success',
                offstyle: 'secondary'
            }).change(function() {
                // Ensure value is set when changed
                $(this).val(this.checked ? 'on' : 'off');
            });

            <?php if ($usertype === 'clinic'): ?>
                $('#location').bootstrapToggle({
                    on: 'Urban',
                    off: 'Rural',
                    onstyle: 'info',
                    offstyle: 'warning'
                }).change(function() {
                    // Set proper values for urban/rural
                    $(this).val(this.checked ? 'Urban' : 'Rural');
                });
            <?php endif; ?>

            // Initialize TinyMCE after a short delay to ensure DOM is ready
            setTimeout(function() {
                tinymce.init({
                    selector: '#bio',
                    height: 300,
                    menubar: false,
                    plugins: 'lists link code',
                    toolbar: 'undo redo | bold italic | bullist numlist | link | code',
                    forced_root_block: 'p',
                    remove_empty_elements: true,
                    cleanup: true,
                    valid_elements: 'p,strong,ul,ol,li,br',
                    setup: function(editor) {
                        // Optional: Add change event to detect modifications
                        editor.on('change', function() {
                            editor.save();
                        });
                    }
                });
            }, 100); // 100ms delay to ensure DOM is ready
        <?php else: ?>
            // If pending, make textarea readonly
            $('#bio').prop('readonly', true);
        <?php endif; ?>

        // Check for pending requests periodically
        checkPendingRequests();
        setInterval(checkPendingRequests, 30000); // Check every 30 seconds
    });

    // Function to check for pending requests via AJAX
    function checkPendingRequests() {
        $.ajax({
            url: 'inc/check_pending_request.php',
            type: 'POST',
            data: {
                userId: <?= $userId; ?>,
                usertype: '<?= $usertype; ?>'
            },
            success: function(response) {
                try {
                    var result = JSON.parse(response);
                    if (result.hasPending) {
                        // Update alert with pending changes details
                        updatePendingAlert(result);
                    } else {
                        // Enable form if no pending request
                        enableForm();
                        $('#pendingAlert').remove();
                    }
                } catch (e) {
                    console.error('Error parsing response:', e);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error checking pending requests:', error);
            }
        });
    }

    function updatePendingAlert(data) {
        // If alert doesn't exist, create it
        if (!$('#pendingAlert').length) {
            var alertHtml = `
                <div class="alert alert-warning alert-dismissible fade show" id="pendingAlert" role="alert">
                    <h5 class="alert-heading"><i class="fas fa-clock"></i> Pending Profile Changes</h5>
                    <p>You have profile changes pending admin approval. Your changes will be applied once approved.</p>
                    <p><strong>Request Date:</strong> ${data.requestDate}</p>
                    <div class="mt-3">
                        <h6><strong>Pending Changes:</strong></h6>
                        <ul class="mb-0" id="pendingChangesList"></ul>
                    </div>
                    <hr>
                    <p class="mb-0">You cannot make new changes until this request is approved or rejected.</p>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            `;
            $('.page-header').after(alertHtml);
        }

        // Update pending changes list
        if (data.pendingChanges && data.pendingChanges.length > 0) {
            var listHtml = '';
            data.pendingChanges.forEach(function(change) {
                listHtml += `<li>${change}</li>`;
            });
            $('#pendingChangesList').html(listHtml);
        }

        // Disable form
        disableForm();
    }

    function disableForm() {
        // Disable all form inputs
        $('#profileForm input, #profileForm select, #profileForm textarea, #profileForm button').not('[type="hidden"]').prop('disabled', true);
        $('#saveChangesBtn').prop('disabled', true).html('<i class="fas fa-clock"></i> Changes Pending Approval');

        // Disable TinyMCE editor if initialized
        if (tinymce.get('bio')) {
            tinymce.get('bio').setMode('readonly');
        }
    }

    function enableForm() {
        // Enable all form inputs
        $('#profileForm input, #profileForm select, #profileForm textarea, #profileForm button').not('[type="hidden"]').prop('disabled', false);
        $('#saveChangesBtn').prop('disabled', false).html('Save Changes');

        // Enable TinyMCE editor if initialized
        if (tinymce.get('bio')) {
            tinymce.get('bio').setMode('design');
        }
    }

    /* ===================== EDUCATION ===================== */
    function addEducationRow() {
        <?php if (!$pendingRequest): ?>
            $('#educationTable tbody').append(`
            <tr>
                <td><input type="text" class="form-control edu-degree" placeholder="e.g. MD"></td>
                <td><input type="text" class="form-control edu-college" placeholder="College / University"></td>
                <td><input type="text" class="form-control edu-year" placeholder="e.g. 2015"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger"
                            onclick="removeEducationRow(this)">✕</button>
                </td>
            </tr>
        `);
        <?php endif; ?>
    }

    function removeEducationRow(btn) {
        <?php if (!$pendingRequest): ?>
            $(btn).closest('tr').remove();
        <?php endif; ?>
    }

    /* ===================== EXPERIENCE ===================== */
    function addExperienceRow() {
        <?php if (!$pendingRequest): ?>
            $('#experienceTable tbody').append(`
            <tr>
                <td><input type="text" class="form-control exp-hospital"></td>
                <td><input type="text" class="form-control exp-designation"></td>
                <td><input type="text" class="form-control exp-from" placeholder="e.g. May 2023"></td>
                <td><input type="text" class="form-control exp-to" placeholder="e.g. Present"></td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger"
                            onclick="removeExperienceRow(this)">✕</button>
                </td>
            </tr>
        `);
        <?php endif; ?>
    }

    function removeExperienceRow(btn) {
        <?php if (!$pendingRequest): ?>
            $(btn).closest('tr').remove();
        <?php endif; ?>
    }

    /* ===================== DELETE IMAGE ===================== */
    function deleteImage(imageName) {
        if (!confirm('Are you sure you want to delete this image?')) {
            return false;
        }

        // Add to deleted images list
        let deletedImages = JSON.parse($('#deletedImages').val() || '[]');
        if (!deletedImages.includes(imageName)) {
            deletedImages.push(imageName);
            $('#deletedImages').val(JSON.stringify(deletedImages));
        }

        // Remove from existing images
        let existingImages = JSON.parse($('#existingAdditionalImages').val() || '[]');
        existingImages = existingImages.filter(img => img !== imageName);
        $('#existingAdditionalImages').val(JSON.stringify(existingImages));

        // Hide the image container (find parent and hide)
        $(event.target).closest('.position-relative').find('img').hide();
        $(event.target).closest('.d-flex').find('button').hide();

        toastr.success('Image marked for deletion');

        return false;
    }

    /* ===================== TRIGGER REPLACE ===================== */
    function triggerReplace(btn) {
        // Find the hidden file input for this image
        const fileInput = $(btn).closest('.d-flex').find('.replace-image-input');
        if (fileInput.length) {
            fileInput.click();
        }
        return false;
    }

    /* ===================== REPLACE IMAGE ===================== */
    $(document).on('change', '.replace-image-input', function(e) {
        const file = e.target.files[0];
        const oldImageName = $(this).data('image');

        if (!file) {
            return;
        }

        // Validate file type
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            toastr.error('Please select a valid image file (JPEG, PNG, GIF)');
            $(this).val('');
            return;
        }

        // Validate file size (max 5MB)
        if (file.size > 5 * 1024 * 1024) {
            toastr.error('Image size should be less than 5MB');
            $(this).val('');
            return;
        }

        // Preview the new image
        const reader = new FileReader();
        reader.onload = function(e) {
            // Update the image preview
            $(e.target).closest('.position-relative').find('img').attr('src', e.target.result);
            $(e.target).closest('.position-relative').find('img').show();
        };
        reader.readAsDataURL(file);

        // Store the replacement mapping
        let replacedImages = JSON.parse($('#replacedImages').val() || '{}');
        replacedImages[oldImageName] = {
            name: file.name,
            size: file.size,
            type: file.type
        };
        $('#replacedImages').val(JSON.stringify(replacedImages));

        // Add to deleted images list (old image will be replaced)
        let deletedImages = JSON.parse($('#deletedImages').val() || '[]');
        if (!deletedImages.includes(oldImageName)) {
            deletedImages.push(oldImageName);
            $('#deletedImages').val(JSON.stringify(deletedImages));
        }

        // Update existing images (replace old with new)
        let existingImages = JSON.parse($('#existingAdditionalImages').val() || '[]');
        existingImages = existingImages.map(img => img === oldImageName ? oldImageName + '_pending' : img);
        $('#existingAdditionalImages').val(JSON.stringify(existingImages));

        toastr.success('Image selected for replacement');

        return false;
    });

    // Image preview functionality
    document.getElementById('profileImageInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profilePreview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    $('#profileForm').on('submit', function(e) {
        e.preventDefault();

        <?php if ($pendingRequest): ?>
            toastr.error('You have pending changes. Please wait for admin approval.');
            return false;
        <?php endif; ?>

        /* ===================== UPDATE TOGGLE VALUES BEFORE SUBMIT ===================== */
        // Get liveConsult value from toggle
        const liveConsultValue = $('#liveConsult').prop('checked') ? 'on' : 'off';
        $('#liveConsultValue').val(liveConsultValue);

        // Get location value from toggle (if clinic)
        <?php if ($usertype === 'clinic'): ?>
            const locationValue = $('#location').prop('checked') ? 'Urban' : 'Rural';
            $('#locationValue').val(locationValue);
        <?php endif; ?>

        /* ===================== EDUCATION ===================== */
        let education = [];
        $('#educationTable tbody tr').each(function() {
            let degree = $(this).find('.edu-degree').val();
            let college = $(this).find('.edu-college').val();
            let year = $(this).find('.edu-year').val();

            if (degree || college || year) {
                education.push({
                    degree: degree,
                    college: college,
                    year: year
                });
            }
        });
        $('#educationJson').val(JSON.stringify(education));

        /* ===================== EXPERIENCE ===================== */
        let experience = [];
        $('#experienceTable tbody tr').each(function() {
            let hospital = $(this).find('.exp-hospital').val();
            let designation = $(this).find('.exp-designation').val();
            let from = $(this).find('.exp-from').val();
            let to = $(this).find('.exp-to').val();

            if (hospital || designation || from || to) {
                experience.push({
                    hospital: hospital,
                    from: from,
                    to: to,
                    designation: designation
                });
            }
        });
        $('#experienceJson').val(JSON.stringify(experience));

        /* ===================== CREATE FORMDATA ===================== */
        let formData = new FormData(this);

        // Manually add the toggle values to formData
        formData.set('liveConsult', liveConsultValue);
        <?php if ($usertype === 'clinic'): ?>
            formData.set('location', locationValue);
        <?php endif; ?>

        formData.append('action', 'save_profile_request');

        /* ===================== DISABLE SUBMIT BUTTON ===================== */
        $('#saveChangesBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Submitting...');

        /* ===================== DEBUG: Log FormData (optional) ===================== */
        // Uncomment to debug what's being sent
        /*
        for (let pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }
        */

        /* ===================== AJAX ===================== */
        $.ajax({
            url: 'inc/profile_request.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                try {
                    let r = JSON.parse(res);
                    if (r.status) {
                        toastr.success('Changes submitted for admin approval');
                        // Refresh page after delay
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        toastr.error(r.msg || 'Something went wrong');
                        $('#saveChangesBtn').prop('disabled', false).html('Save Changes');
                    }
                } catch (e) {
                    toastr.error('Error parsing response');
                    $('#saveChangesBtn').prop('disabled', false).html('Save Changes');
                }
            },
            error: function() {
                toastr.error('Network error. Please try again.');
                $('#saveChangesBtn').prop('disabled', false).html('Save Changes');
            }
        });
    });

    $('#passwordForm').on('submit', function(e) {
        e.preventDefault();

        const newPassword = $('input[name="newPassword"]').val().trim();
        const confirmPassword = $('input[name="confirmPassword"]').val().trim();

        if (!newPassword || !confirmPassword) {
            toastr.error('Both fields are required');
            return;
        }

        if (newPassword !== confirmPassword) {
            toastr.error('Passwords do not match');
            return;
        }

        $.ajax({
            url: 'inc/passwordRequest.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json', // 👈 tell jQuery to expect JSON
            success: function(r) {
                if (r.status) {
                    toastr.success(r.msg);
                    $('#passwordForm')[0].reset();
                } else {
                    toastr.error(r.msg || 'Request failed');
                }
            },
            error: function() {
                toastr.error('Server error');
            }
        });

    });
</script>