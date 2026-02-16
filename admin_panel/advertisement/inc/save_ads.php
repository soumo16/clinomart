<?php
session_start();
include_once("../../config/config.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => false, "msg" => "Invalid request"]);
    exit;
}

/* =========================
   DIRECTORIES
========================= */
$tempDir = "uploads/tmp/";
$adDir   = "uploads/ads/";

foreach ([$tempDir, $adDir] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

/* =========================
   FILE UPLOAD FUNCTION
========================= */
function uploadFile($file, $tempDir, $allowedExt, $maxSize)
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ["status" => false, "msg" => "Upload error"];
    }

    if ($file['size'] > $maxSize) {
        return ["status" => false, "msg" => "File size exceeded"];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt)) {
        return ["status" => false, "msg" => "Invalid file type"];
    }

    $filename = uniqid('ad_') . '.' . $ext;
    $path = $tempDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $path)) {
        return ["status" => false, "msg" => "Upload failed"];
    }

    return [
        "status"    => true,
        "filename"  => $filename,
        "temp_path" => $path,
        "filetype" => $file['type'],
        "filesize" => $file['size']
    ];
}

/* =========================
   VALIDATION
========================= */
if (empty($_POST['adType']) || empty($_FILES['adFile'])) {
    echo json_encode(["status" => false, "msg" => "No advertisements found"]);
    exit;
}

$ads = [];
$errors = [];

/* =========================
   PROCESS ADS
========================= */
foreach ($_POST['adType'] as $i => $type) {

    if (empty($_POST['pages'][$i])) {
        $errors[] = "Select at least one page for Ad #" . ($i + 1);
        continue;
    }

    $file = [
        'name'     => $_FILES['adFile']['name'][$i],
        'type'     => $_FILES['adFile']['type'][$i],
        'tmp_name' => $_FILES['adFile']['tmp_name'][$i],
        'error'    => $_FILES['adFile']['error'][$i],
        'size'     => $_FILES['adFile']['size'][$i]
    ];

    if ($type === 'image') {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $maxSize = 5 * 1024 * 1024;
    } elseif ($type === 'video') {
        $allowed = ['mp4', 'mov', 'avi', 'wmv'];
        $maxSize = 50 * 1024 * 1024;
    } else {
        $errors[] = "Invalid ad type for Ad #" . ($i + 1);
        continue;
    }

    $upload = uploadFile($file, $tempDir, $allowed, $maxSize);

    if (!$upload['status']) {
        $errors[] = "Ad #" . ($i + 1) . ": " . $upload['msg'];
        continue;
    }

    $ads[] = [
        'type'   => $type,
        'pages'  => implode(',', $_POST['pages'][$i]),
        'link'   => $_POST['adLink'][$i] ?? '',
        'status' => $_POST['adStatus'][$i] ?? 'active',
        'upload' => $upload
    ];
}

if (!empty($errors)) {
    echo json_encode(["status" => false, "errors" => $errors]);
    exit;
}

/* =========================
   DATABASE TRANSACTION
========================= */
$conn->begin_transaction();

try {

    /* Optional: clear old ads */
    $conn->query("DELETE FROM advertisements WHERE ad_format IN ('image','video')");

    foreach ($ads as $order => $ad) {

        $u = $ad['upload'];
        $finalPath = "uploads/ads/" . $u['filename'];

        $sql = "
            INSERT INTO advertisements
            (ad_format, pages, file_path, file_name, file_type, file_size, ad_link, status, sort_order, created_at)
            VALUES (
                '{$conn->real_escape_string($ad['type'])}',
                '{$conn->real_escape_string($ad['pages'])}',
                '{$conn->real_escape_string($finalPath)}',
                '{$conn->real_escape_string($u['filename'])}',
                '{$conn->real_escape_string($u['filetype'])}',
                {$u['filesize']},
                '{$conn->real_escape_string($ad['link'])}',
                '{$conn->real_escape_string($ad['status'])}',
                {$order},
                NOW()
            )
        ";

        if (!$conn->query($sql)) {
            throw new Exception($conn->error);
        }
    }

    $conn->commit();

    /* =========================
       MOVE FILES
    ========================= */
    foreach ($ads as $ad) {
        rename($ad['upload']['temp_path'], $adDir . $ad['upload']['filename']);
    }

    echo json_encode([
        "status" => true,
        "msg" => "Advertisements saved successfully"
    ]);
} catch (Exception $e) {

    $conn->rollback();

    foreach ($ads as $ad) {
        @unlink($ad['upload']['temp_path']);
    }

    echo json_encode([
        "status" => false,
        "msg" => "Database error: " . $e->getMessage()
    ]);
}

$conn->close();
