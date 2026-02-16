<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
    header("Location: ../dashboard-executive.php");
    exit();
}

$userId = $_SESSION["inv_executiveId"];

/* =========================
   PAGE LIST
========================= */
$pagesList = [
    'home'        => 'Home',
    'doctor_list' => 'Doctor Listing',
    'clinic_list' => 'Clinic Listing',
    'profile'     => 'Profile'
];

/* =========================
   FETCH ADS (MAX 3)
========================= */
$ads = [];
$sql = "
    SELECT *
    FROM advertisements
    WHERE ad_format IN ('image','video')
    ORDER BY sort_order ASC, created_at DESC
    LIMIT 3
";
$res = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($res)) {
    $ads[] = $row;
}
?>

<div class="page-wrapper">
    <div class="content container-fluid">

        <!-- HEADER -->
        <div class="page-header">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="/dashboard"><i class="fas fa-home"></i></a>
                </li>
                <li class="breadcrumb-item">Advertisement</li>
                <li class="breadcrumb-item active">View / Edit</li>
            </ol>
        </div>

        <!-- FORM -->
        <form id="editAdvertisementForm" enctype="multipart/form-data">

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Advertisements</h5>
                </div>

                <div class="card-body">
                    <div class="row">

                        <?php if (!empty($ads)): ?>
                            <?php foreach ($ads as $ad): ?>
                                <?php
                                $selectedPages = !empty($ad['pages'])
                                    ? explode(',', $ad['pages'])
                                    : [];
                                ?>

                                <div class="col-md-4 mb-4">
                                    <div class="card h-100 ad-card">

                                        <!-- PREVIEW -->
                                        <div class="card-body text-center">
                                            <?php if ($ad['ad_format'] === 'video'): ?>
                                                <video
                                                    src="inc/<?= htmlspecialchars($ad['file_path']) ?>"
                                                    controls
                                                    muted
                                                    autoplay
                                                    loop
                                                    playsinline
                                                    style="width:100%;height:200px;object-fit:cover;border-radius:10px">
                                                </video>
                                            <?php else: ?>
                                                <img
                                                    src="inc/<?= htmlspecialchars($ad['file_path']) ?>"
                                                    alt="Advertisement"
                                                    style="width:100%;height:200px;object-fit:cover;border-radius:10px">
                                            <?php endif; ?>
                                        </div>

                                        <!-- CONTROLS -->
                                        <div class="card-footer">

                                            <input type="hidden" name="ad_id[]" value="<?= (int)$ad['id'] ?>">

                                            <!-- PAGE TOGGLES -->
                                            <div class="form-group mb-3">
                                                <label class="font-weight-bold d-block">
                                                    Show This Ad On
                                                </label>
                                                <div class="row">
                                                    <?php foreach ($pagesList as $key => $label): ?>
                                                        <div class="col-6">
                                                            <div class="custom-control custom-switch">
                                                                <input
                                                                    type="checkbox"
                                                                    class="custom-control-input"
                                                                    id="ad<?= $ad['id'] ?>_<?= $key ?>"
                                                                    name="pages[<?= $ad['id'] ?>][]"
                                                                    value="<?= $key ?>"
                                                                    <?= in_array($key, $selectedPages) ? 'checked' : '' ?>>
                                                                <label
                                                                    class="custom-control-label"
                                                                    for="ad<?= $ad['id'] ?>_<?= $key ?>">
                                                                    <?= $label ?>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>

                                            <!-- FILE -->
                                            <div class="form-group">
                                                <label>Replace File</label>
                                                <input type="file" name="adFile[]" class="form-control">
                                            </div>

                                            <!-- LINK -->
                                            <div class="form-group">
                                                <label>Ad Link</label>
                                                <input
                                                    type="url"
                                                    name="adLink[]"
                                                    class="form-control"
                                                    value="<?= htmlspecialchars($ad['ad_link']) ?>">
                                            </div>

                                            <!-- STATUS -->
                                            <div class="form-group">
                                                <label>Status</label>
                                                <select name="adStatus[]" class="form-control">
                                                    <option value="active" <?= $ad['status'] === 'active' ? 'selected' : '' ?>>
                                                        Active
                                                    </option>
                                                    <option value="inactive" <?= $ad['status'] === 'inactive' ? 'selected' : '' ?>>
                                                        Inactive
                                                    </option>
                                                </select>
                                            </div>

                                            <!-- REMOVE -->
                                            <a
                                                href="delete_ad.php?id=<?= (int)$ad['id'] ?>"
                                                onclick="return confirm('Delete this advertisement?')"
                                                class="btn btn-danger btn-sm btn-block">
                                                Remove Advertisement
                                            </a>

                                        </div>
                                    </div>
                                </div>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12 text-center text-muted">
                                No advertisements found.
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

            <!-- SAVE -->
            <div class="text-right mt-4">
                <button type="submit" class="btn btn-success btn-lg">
                    <i class="fas fa-save"></i> Update Advertisements
                </button>
            </div>

        </form>
    </div>
</div>

<?php include('../footer.php'); ?>

<script>
    $(document).ready(function() {

        $('#editAdvertisementForm').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const btn = $('button[type="submit"]');

            $.ajax({
                url: 'inc/update_advertisement.php',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',

                beforeSend: function() {
                    btn.prop('disabled', true)
                        .html('<i class="fas fa-spinner fa-spin"></i> Saving...');
                },

                success: function(res) {

                    // ✅ Re-enable button immediately
                    btn.prop('disabled', false)
                        .html('<i class="fas fa-save"></i> Update Advertisements');

                    if (res && res.status === true) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: 'Advertisements updated successfully',
                            confirmButtonColor: '#28a745'
                        }).then(() => {
                            location.reload();
                        });

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'Update Failed',
                            text: res?.msg || 'Something went wrong!',
                            confirmButtonColor: '#d33'
                        });
                    }
                },

            });


        });

    });
</script>