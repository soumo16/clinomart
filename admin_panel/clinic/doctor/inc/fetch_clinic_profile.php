<?php
include_once("../../config.php");

$clinicId = (int)($_POST['clinicId'] ?? 0);

if (!$clinicId) {
    echo '<div class="alert alert-danger">Invalid clinic</div>';
    exit;
}

$q = $conn->query("SELECT * FROM clinics WHERE id = $clinicId");

if (!$q || $q->num_rows === 0) {
    echo '<div class="alert alert-warning">Clinic not found</div>';
    exit;
}

$clinic = $q->fetch_assoc();

/* Images */
$profileImg = !empty($clinic['clinicImg'])
    ? '../../onboardings/inc/' . $clinic['clinicImg']
    : '../assets/img/default-clinic.png';

$additionalImages = json_decode($clinic['additional_images'] ?? '[]', true);
?>

<!-- HEADER -->
<div class="card mb-4 shadow-sm">
    <div class="card-body d-flex align-items-center">

        <img src="<?= $profileImg; ?>"
            class="rounded-circle border mr-4"
            style="width:110px;height:110px;object-fit:cover;">

        <div>
            <h4 class="mb-1"><?= htmlspecialchars($clinic['clinic_name']); ?></h4>
            <span class="badge badge-<?= $clinic['status'] === 'active' ? 'success' : 'secondary'; ?>">
                <?= ucfirst($clinic['status']); ?>
            </span>
            <p class="text-muted mt-2 mb-0">
                <?= htmlspecialchars($clinic['email']); ?>
            </p>
        </div>

    </div>
</div>

<!-- BASIC INFO -->
<div class="row">
    <div class="col-md-6 mb-3">
        <strong>Phone</strong><br>
        <?= htmlspecialchars($clinic['phoneNumber']); ?>
    </div>

    <div class="col-md-6 mb-3">
        <strong>WhatsApp</strong><br>
        <?= htmlspecialchars($clinic['altphoneNumber']); ?>
    </div>

    <div class="col-md-12 mb-3">
        <strong>Address</strong><br>

        <?= htmlspecialchars($clinic['addressLine1']); ?><br>

        <span class="text-muted">
            <?= htmlspecialchars(
                trim(
                    ($clinic['city'] ?? '') .
                        (!empty($clinic['city']) && !empty($clinic['state']) ? ', ' : '') .
                        ($clinic['state'] ?? '')
                )
            ); ?>
        </span>
    </div>

</div>

<!-- ADDITIONAL IMAGES -->
<?php if (!empty($additionalImages)): ?>
    <hr>
    <h5 class="mb-3">Clinic Gallery</h5>

    <div class="d-flex flex-wrap">
        <?php foreach ($additionalImages as $i => $img): ?>
            <a href="../../onboardings/inc/<?= htmlspecialchars($img); ?>"
                data-lightbox="clinic-gallery-<?= $clinicId; ?>"
                class="mr-2 mb-2">

                <img src="../../onboardings/inc/<?= htmlspecialchars($img); ?>"
                    class="rounded shadow-sm"
                    style="width:90px;height:90px;object-fit:cover;">
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>