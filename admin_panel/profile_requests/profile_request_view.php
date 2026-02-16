<?php
session_start();
include_once("../config/config.php");
include_once("../sessionValidation.php");

/* ================= FETCH REQUEST ================= */
$id = (int)($_GET['id'] ?? 0);
$q  = $conn->query("SELECT * FROM profile_requests WHERE id = $id");

if (!$q || $q->num_rows === 0) {
    echo '<div class="alert alert-danger m-4">Request not found</div>';
    exit;
}

$new  = $q->fetch_assoc();
$type = $new['profileType'];

/* ================= FETCH CURRENT PROFILE ================= */
if ($type === 'clinic') {
    $oldQ = $conn->query("SELECT * FROM clinics WHERE id = {$new['clinic_id']}");
} else {
    $oldQ = $conn->query("SELECT * FROM doctors WHERE id = {$new['doctor_id']}");
}
$old = $oldQ ? $oldQ->fetch_assoc() : [];

/* ================= FIELD MAPS ================= */
// Common fields for both clinic and doctor
$commonFields = [
    'email'           => 'Email',
    'phoneNumber'     => 'Phone',
    'whatsappNumber'  => 'WhatsApp Number',
    'services'        => 'Services',
    'specialist'      => 'Speciality',
    'altPhoneNumber'  => 'Alternate Phone',
    'location'        => 'Location Type'
];

// Clinic-specific fields (in addition to common)
$clinicFields = [
    'clinic_name'     => 'Clinic Name',
    'location'        => 'Location Type'
];

// Doctor-specific fields (in addition to common)
$doctorFields = [
    'firstName'       => 'First Name',
    'lastName'        => 'Last Name',
    'gender'          => 'Gender',
    'dateOfBirth'     => 'Date of Birth'
];

$addressFields = [
    'addressLine1',
    'addressLine2',
    'city',
    'state',
    'country',
    'postalCode'
];

$doctorJsonFields = [
    'education'  => 'Education',
    'experience' => 'Experience'
];

// Map for live consult field names
$liveConsultField = $type === 'clinic' ? 'liveConsult' : 'liveConsult';

/* ================= HELPERS ================= */
function h($v)
{
    return htmlspecialchars($v ?? '-', ENT_QUOTES, 'UTF-8');
}

function diffText($old, $new)
{
    if ($old === $new) return '<span>' . h($new) . '</span>';
    return '<div class="text-danger small">' . h($old) . '</div>
            <div class="text-success font-weight-bold">' . h($new) . '</div>';
}

function diffBlock($old, $new)
{
    if ($old === $new) return h($new);
    return '<div class="text-danger mb-1">' . h($old) . '</div>
            <div class="text-success font-weight-bold">' . h($new) . '</div>';
}

function diffToggle($old, $new, $label = 'Status')
{
    // Check for 'on' string specifically (not boolean)
    $oldStatus = ($old === 'on') ? 'Enabled' : 'Disabled';
    $newStatus = ($new === 'on') ? 'Enabled' : 'Disabled';

    if ($old === $new) {
        return '<span class="badge ' . ($new === 'on' ? 'badge-success' : 'badge-secondary') . '">' . $label . ': ' . $newStatus . '</span>';
    }

    return '<div class="d-flex align-items-center">
                <div class="text-danger mr-3">
                    <span class="badge ' . ($old === 'on' ? 'badge-success' : 'badge-secondary') . '">' . $oldStatus . '</span>
                </div>
                <div class="text-success font-weight-bold">
                    <span class="badge ' . ($new === 'on' ? 'badge-success' : 'badge-secondary') . '">' . $newStatus . '</span>
                </div>
            </div>';
}

function diffImage($old, $new, $type)
{
    // Determine the base path based on user type
    $basePath = ($type === 'clinic') ? '../onboardings/inc/' : '../doctor/inc/';

    // Handle empty images
    $old = $old ?: 'default-avatar.jpg';
    $new = $new ?: 'default-avatar.jpg';

    // Only show comparison if images are different
    if ($old === $new) {
        // Show single image when no change
        return '
        <div class="row justify-content-center">
            <div class="col-md-4 text-center">
                <div class="font-weight-bold mb-1">Current Image (No Change)</div>
                <img src="' . $basePath . h($old) . '" class="rounded-circle border"
                     style="width:130px;height:130px;object-fit:cover;">
            </div>
        </div>';
    }

    return '
    <div class="row justify-content-center">
        <div class="col-md-4 text-center">
            <div class="text-danger font-weight-bold mb-1">Current</div>
            <img src="' . $basePath . h($old) . '" class="rounded-circle border border-danger"
                 style="width:130px;height:130px;object-fit:cover;">
        </div>
        <div class="col-md-4 text-center">
            <div class="text-success font-weight-bold mb-1">Requested</div>
            <img src="' . $basePath . h($new) . '" class="rounded-circle border border-success"
                 style="width:130px;height:130px;object-fit:cover;">
        </div>
    </div>';
}

function diffJson($oldJson, $newJson, $renderer, $type = 'clinic')
{
    $oldArr = json_decode($oldJson ?? '[]', true) ?: [];
    $newArr = json_decode($newJson ?? '[]', true) ?: [];

    // Determine base path for images
    $basePath = ($type === 'clinic') ? '../onboardings/inc/' : '../doctors/inc/';

    // Check if arrays are identical
    if (json_encode($oldArr) === json_encode($newArr)) {
        // No changes - show single column
        if (count($oldArr) === 0) {
            return '<div class="text-center text-muted">No additional images</div>';
        }
        return '<div class="row">
            <div class="col-md-12 text-center">
                ' . implode('', array_map(function ($img) use ($renderer, $basePath) {
            return str_replace('../onboardings/inc/', $basePath, $renderer($img));
        }, $oldArr)) . '
            </div>
        </div>';
    }

    return '<div class="row">
        <div class="col-md-6 text-danger">' .
        (count($oldArr) ? implode('', array_map(function ($img) use ($renderer, $basePath) {
            return str_replace('../onboardings/inc/', $basePath, $renderer($img));
        }, $oldArr)) : '—') .
        '</div>
        <div class="col-md-6 text-success font-weight-bold">' .
        (count($newArr) ? implode('', array_map(function ($img) use ($renderer, $basePath) {
            return str_replace('../onboardings/inc/', $basePath, $renderer($img));
        }, $newArr)) : '—') .
        '</div>
    </div>';
}

include('../header.php');
?>

<style>
    .card-header {
        background: #f8f9fa;
        font-weight: 600
    }

    .diff-box {
        background: #f9f9f9;
        border-radius: 6px;
        padding: 10px
    }

    .no-change-note {
        color: #6c757d;
        font-style: italic;
    }

    .coordinates-box {
        background: #f0f8ff;
        border-left: 4px solid #007bff;
        padding: 10px;
        border-radius: 4px;
        font-family: monospace;
    }

    .field-group {
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
</style>

<div class="page-wrapper">
    <div class="content container-fluid">

        <!-- HEADER -->
        <div class="page-header mb-4 d-flex justify-content-between">
            <h4>Profile Change Comparison</h4>
            <a href="profile_requests.php" class="btn btn-outline-secondary btn-sm">← Back</a>
        </div>

        <!-- LEGEND -->
        <div class="alert alert-light border mb-4">
            <span class="badge badge-danger mr-2">Current</span>
            <span class="badge badge-success ml-4 mr-2">Requested</span>
        </div>

        <!-- BASIC INFO -->
        <?php
        $oldName = $type === 'clinic'
            ? ($old['clinic_name'] ?? '')
            : trim(($old['firstName'] ?? '') . ' ' . ($old['lastName'] ?? ''));
        $newName = $type === 'clinic'
            ? ($new['clinic_name'] ?? '')
            : trim(($new['firstName'] ?? '') . ' ' . ($new['lastName'] ?? ''));
        ?>
        <div class="card mb-4">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <span class="badge badge-info"><?= ucfirst($type); ?></span>
                    <div class="mt-2">
                        <small class="text-muted">Name</small>
                        <?= diffBlock($oldName, $newName); ?>
                    </div>
                </div>
                <span class="badge badge-warning px-3 py-2">Pending</span>
            </div>
        </div>

        <!-- LIVE CONSULT TOGGLE -->
        <?php
        $oldLiveConsult = $old[$liveConsultField] ?? 'off';
        $newLiveConsult = $new[$liveConsultField] ?? 'off';

        $oldStatus = ($oldLiveConsult === 'on') ? 'Enabled' : 'Disabled';
        $newStatus = ($newLiveConsult === 'on') ? 'Enabled' : 'Disabled';
        ?>

        <div class="card mb-4">
            <div class="card-header">
                Live Consultation
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 text-center">
                        <div class="text-danger font-weight-bold mb-2">Current</div>
                        <span class="badge <?= $oldLiveConsult === 'on' ? 'badge-success' : 'badge-secondary' ?>">
                            <?= $oldStatus ?>
                        </span>
                    </div>

                    <div class="col-md-6 text-center">
                        <div class="text-success font-weight-bold mb-2">Requested</div>
                        <span class="badge <?= $newLiveConsult === 'on' ? 'badge-success' : 'badge-secondary' ?>">
                            <?= $newStatus ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>


        <!-- PROFILE IMAGE - Only show if changed -->
        <?php
        $oldImage = $type === 'clinic' ? ($old['clinicImg'] ?? '') : ($old['doctorImg'] ?? '');
        $newImage = $type === 'clinic' ? ($new['clinicImg'] ?? '') : ($new['doctorImg'] ?? '');

        // Only show the image card if there's an image change or if there's an image at all
        if (!empty($oldImage) || !empty($newImage)):
        ?>
            <div class="card mb-4">
                <div class="card-header">
                    Profile Image
                    <?php if ($oldImage === $newImage && !empty($oldImage)): ?>
                        <span class="badge badge-secondary badge-sm ml-2">No Change</span>
                    <?php endif; ?>
                </div>
                <div class="card-body text-center">
                    <?= diffImage($oldImage, $newImage, $type); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- PROFILE DETAILS - COMMON FIELDS -->
        <!-- PROFILE DETAILS - COMMON FIELDS -->
        <div class="card mb-4">
            <div class="card-header">Contact & Basic Information</div>
            <div class="card-body">
                <div class="row">
                    <?php
                    // Combine common fields with type-specific fields
                    $displayFields = array_merge(
                        $commonFields,
                        $type === 'clinic' ? $clinicFields : $doctorFields
                    );

                    foreach ($displayFields as $k => $label):
                        // Skip fields that don't exist in our data
                        if (
                            !isset($old[$k]) && !isset($new[$k]) &&
                            !(
                                ($type === 'clinic' && in_array($k, ['clinic_name', 'whatsappNumber'])) ||
                                ($type === 'doctor' && in_array($k, ['firstName', 'lastName', 'gender', 'dateOfBirth', 'whatsappNumber']))
                            )
                        ) {
                            continue;
                        }

                        // Special handling for location - only show for clinics
                        if ($k === 'location' && $type !== 'clinic') {
                            continue;
                        }

                        $hasChange = ($old[$k] ?? '') !== ($new[$k] ?? '');
                        $oldValue = $old[$k] ?? '';
                        $newValue = $new[$k] ?? '';

                        // Special handling for location to show Rural/Urban labels
                        if ($k === 'location') {
                            $oldValue = $oldValue === 'rural' ? 'Rural' : ($oldValue === 'urban' ? 'Urban' : $oldValue);
                            $newValue = $newValue === 'rural' ? 'Rural' : ($newValue === 'urban' ? 'Urban' : $newValue);

                            // If location is empty, set default
                            if (empty($oldValue) && empty($newValue)) {
                                $oldValue = 'Rural';
                                $newValue = 'Rural';
                            }
                        }

                        // Special handling for gender
                        if ($k === 'gender') {
                            $oldValue = $oldValue === 'M' ? 'Male' : ($oldValue === 'F' ? 'Female' : $oldValue);
                            $newValue = $newValue === 'M' ? 'Male' : ($newValue === 'F' ? 'Female' : $newValue);
                        }

                        // Special handling for dateOfBirth
                        if ($k === 'dateOfBirth' && !empty($oldValue)) {
                            $oldValue = date('d-m-Y', strtotime($oldValue));
                        }
                        if ($k === 'dateOfBirth' && !empty($newValue)) {
                            $newValue = date('d-m-Y', strtotime($newValue));
                        }
                    ?>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted"><?= $label ?></small>
                            <div class="diff-box">
                                <?php if (!$hasChange): ?>
                                    <span><?= h($newValue) ?></span>
                                <?php else: ?>
                                    <?= diffText($oldValue, $newValue); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- LOCATION COORDINATES -->
        <?php
        $oldLat = $old['latitude'] ?? '';
        $oldLng = $old['longitude'] ?? '';
        $newLat = $new['latitude'] ?? '';
        $newLng = $new['longitude'] ?? '';

        // Only show if there are coordinates or changes
        if (!empty($oldLat) || !empty($oldLng) || !empty($newLat) || !empty($newLng)):
        ?>
            <div class="card mb-4">
                <div class="card-header">
                    Location Coordinates
                    <?php if (($oldLat === $newLat && $oldLng === $newLng) && (!empty($oldLat) || !empty($oldLng))): ?>
                        <span class="badge badge-secondary badge-sm ml-2">No Change</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php if ($oldLat === $newLat && $oldLng === $newLng): ?>
                            <div class="col-md-12">
                                <div class="coordinates-box">
                                    Latitude: <?= h($newLat) ?><br>
                                    Longitude: <?= h($newLng) ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="col-md-6">
                                <div class="text-danger font-weight-bold mb-1">Current</div>
                                <div class="coordinates-box">
                                    Latitude: <?= h($oldLat) ?><br>
                                    Longitude: <?= h($oldLng) ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-success font-weight-bold mb-1">Requested</div>
                                <div class="coordinates-box">
                                    Latitude: <?= h($newLat) ?><br>
                                    Longitude: <?= h($newLng) ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if ($oldLat !== $newLat || $oldLng !== $newLng): ?>
                        <small class="text-muted mt-2 d-block">
                            <i class="fas fa-info-circle"></i> Coordinate changes may affect map positioning and location-based services
                        </small>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- ADDRESS - Only show if changed -->
        <?php
        $oldAddr = trim(implode(', ', array_filter(array_map(fn($f) => $old[$f] ?? '', $addressFields))));
        $newAddr = trim(implode(', ', array_filter(array_map(fn($f) => $new[$f] ?? '', $addressFields))));

        // Only show if there's any address data or changes
        if (!empty($oldAddr) || !empty($newAddr) || $oldAddr !== $newAddr):
        ?>
            <div class="card mb-4">
                <div class="card-header">
                    Address
                    <?php if ($oldAddr === $newAddr && !empty($oldAddr)): ?>
                        <span class="badge badge-secondary badge-sm ml-2">No Change</span>
                    <?php endif; ?>
                </div>
                <div class="card-body diff-box">
                    <?php if ($oldAddr === $newAddr): ?>
                        <span><?= h($newAddr) ?></span>
                    <?php else: ?>
                        <?= diffBlock($oldAddr, $newAddr); ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- BIO - Only show if changed -->
        <?php
        $oldBio = $old['bio'] ?? '';
        $newBio = $new['bio'] ?? '';

        // Only show if there's bio content or changes
        if (!empty($oldBio) || !empty($newBio)):
        ?>
            <div class="card mb-4">
                <div class="card-header">
                    Bio
                    <?php if ($oldBio === $newBio && !empty($oldBio)): ?>
                        <span class="badge badge-secondary badge-sm ml-2">No Change</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php if ($oldBio === $newBio): ?>
                            <div class="col-md-12">
                                <textarea id="bio" class="form-control" rows="10" readonly><?= h($newBio); ?></textarea>
                            </div>
                        <?php else: ?>
                            <div class="col-md-6">
                                <label class="text-danger font-weight-bold">Current</label>
                                <textarea id="oldbio" class="form-control" rows="10" readonly><?= h($oldBio); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="text-success font-weight-bold">Requested</label>
                                <textarea id="bio" class="form-control" rows="10" readonly><?= h($newBio); ?></textarea>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- DOCTOR JSON -->
        <?php if ($type === 'doctor'):
            foreach ($doctorJsonFields as $key => $label):
                $oldJson = $old[$key] ?? '[]';
                $newJson = $new[$key] ?? '[]';

                // Only show if there's data or changes
                if (!empty($oldJson) || !empty($newJson)):
        ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <?= $label ?>
                            <?php if ($oldJson === $newJson && !empty($oldJson) && $oldJson !== '[]'): ?>
                                <span class="badge badge-secondary badge-sm ml-2">No Change</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <?= diffJson(
                                $oldJson,
                                $newJson,
                                fn($r) => '<div class="mb-2"><strong>' . h($r[array_key_first($r)]) . '</strong><br><small>' .
                                    implode(' | ', array_map('h', $r)) . '</small></div>'
                            ); ?>
                        </div>
                    </div>
        <?php
                endif;
            endforeach;
        endif; ?>

        <!-- CLINIC IMAGES - Only show if changed or has images -->
        <?php if ($type === 'clinic'):
            $oldImages = $old['additional_images'] ?? '[]';
            $newImages = $new['additional_images'] ?? '[]';

            // Only show if there are images or changes
            if (!empty($oldImages) || !empty($newImages)):
        ?>
                <div class="card mb-4">
                    <div class="card-header">
                        Additional Images
                        <?php if ($oldImages === $newImages && !empty($oldImages) && $oldImages !== '[]'): ?>
                            <span class="badge badge-secondary badge-sm ml-2">No Change</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <?= diffJson(
                            $oldImages,
                            $newImages,
                            fn($img) => '<img src="../onboardings/inc/' . h($img) . '" style="width:80px;height:80px;border-radius:6px;margin:4px;">',
                            $type
                        ); ?>
                    </div>
                </div>
        <?php endif;
        endif; ?>

        <!-- ACTION BAR -->
        <div class="card position-sticky" style="bottom:10px;">
            <div class="card-body text-right bg-white border-top">
                <button class="btn btn-outline-danger mr-2"
                    onclick="updateStatus(<?= $new['id']; ?>,'rejected')">Reject</button>
                <button class="btn btn-success"
                    onclick="updateStatus(<?= $new['id']; ?>,'approved')">Approve</button>
            </div>
        </div>

    </div>
</div>

<?php include('../footer.php'); ?>

<!-- TinyMCE -->
<script src="https://cdn.tiny.cloud/1/hrwjbctjyqabcbkyjn5vpdxg5ssfacuass8i3pf1ussse12h/tinymce/5/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#bio, #oldbio',
        height: 300,
        menubar: false,
        readonly: 1,
        plugins: 'lists link code',
        toolbar: 'undo redo | bold italic | bullist numlist | link | code'
    });

    function updateStatus(id, status) {
        if (!confirm('Are you sure you want to ' + status + ' this request?')) return;
        $.post('inc/approveRequest.php', {
            id,
            status
        }, res => {
            let r = JSON.parse(res);
            if (r.status) {
                toastr.success(r.msg);
                setTimeout(() => window.location.href = 'viewRequests.php', 1200);
            } else toastr.error(r.msg || 'Action failed');
        });
    }
</script>