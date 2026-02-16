<?php
include_once("../../config/config.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* =========================
   RESPONSE HEADER
========================= */
header('Content-Type: application/json');

/* =========================
   UPLOAD SETTINGS
========================= */
ini_set('upload_max_filesize', '100M');
ini_set('post_max_size', '120M');

$uploadDir = __DIR__ . "/uploads/ads/";
$dbPath   = "uploads/ads/";

/* CREATE DIRECTORY */
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

/* =========================
   BASIC VALIDATION
========================= */
if (empty($_POST['ad_id'])) {
    echo json_encode([
        'status' => false,
        'msg' => 'No advertisements received'
    ]);
    exit;
}

/* =========================
   UPDATE ADS
========================= */
foreach ($_POST['ad_id'] as $i => $adId) {

    $adId   = (int)$adId;
    $link   = mysqli_real_escape_string($conn, $_POST['adLink'][$i] ?? '');
    $status = mysqli_real_escape_string($conn, $_POST['adStatus'][$i] ?? 'inactive');

    /* PAGES (TOGGLES) */
    $pages = '';
    if (!empty($_POST['pages'][$adId]) && is_array($_POST['pages'][$adId])) {
        $pages = mysqli_real_escape_string(
            $conn,
            implode(',', $_POST['pages'][$adId])
        );
    }

    /* =========================
       FILE UPLOAD (OPTIONAL)
    ========================= */
    if (!empty($_FILES['adFile']['name'][$i])) {

        $original = basename($_FILES['adFile']['name'][$i]);
        $name = uniqid('ad_') . '_' . $original;
        $dest = $uploadDir . $name;

        if (!move_uploaded_file($_FILES['adFile']['tmp_name'][$i], $dest)) {
            echo json_encode([
                'status' => false,
                'msg' => 'Failed to upload file for ad ID ' . $adId
            ]);
            exit;
        }

        $path = $dbPath . $name;

        $sql = "
            UPDATE advertisements
            SET 
                file_path = '$path',
                ad_link   = '$link',
                status    = '$status',
                pages     = '$pages'
            WHERE id = $adId
        ";
    }
    /* =========================
       NO FILE UPDATE
    ========================= */ else {
        $sql = "
            UPDATE advertisements
            SET 
                ad_link = '$link',
                status  = '$status',
                pages   = '$pages'
            WHERE id = $adId
        ";
    }

    if (!mysqli_query($conn, $sql)) {
        echo json_encode([
            'status' => false,
            'msg' => 'Database error: ' . mysqli_error($conn)
        ]);
        exit;
    }
}

/* =========================
   SUCCESS
========================= */
echo json_encode([
    'status' => true,
    'msg' => 'Advertisements updated successfully'
]);
exit;
