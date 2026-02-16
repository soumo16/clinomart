<?php
session_start();
include_once("../../config/config.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

$formData = $_POST;

/* ===============================
   DIRECTORY SETUP
=============================== */
$clinicId    = uniqid('clinic_', true);
$baseDir     = "images/$clinicId/";
$profileDir  = $baseDir . "profile/";
$documentDir = $baseDir . "documents/";

if (!is_dir($profileDir)) {
    mkdir($profileDir, 0777, true);
}
if (!is_dir($documentDir)) {
    mkdir($documentDir, 0777, true);
}

/* ===============================
   MAIN CLINIC IMAGE
=============================== */
$mainImagePath = '';

if (
    isset($_FILES['clinicImg']) &&
    $_FILES['clinicImg']['error'] === UPLOAD_ERR_OK
) {
    $ext = strtolower(pathinfo($_FILES['clinicImg']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($ext, $allowed)) {
        $filename = 'main_' . uniqid() . '.' . $ext;
        $mainImagePath = $profileDir . $filename;
        move_uploaded_file($_FILES['clinicImg']['tmp_name'], $mainImagePath);
    }
}

/* ===============================
   ADDITIONAL IMAGES (MULTIPLE)
=============================== */
$additionalImages = [];

if (!empty($_FILES['additional_images']['name'][0])) {

    foreach ($_FILES['additional_images']['name'] as $key => $name) {

        if ($_FILES['additional_images']['error'][$key] !== UPLOAD_ERR_OK) {
            continue;
        }

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ext, $allowed)) {
            continue;
        }

        $filename  = 'additional_' . uniqid() . '.' . $ext;
        $imagePath = $profileDir . $filename;

        if (move_uploaded_file($_FILES['additional_images']['tmp_name'][$key], $imagePath)) {
            $additionalImages[] = $imagePath;
        }
    }
}

/* ===============================
   DOCUMENT UPLOADS
=============================== */
$clinicCode = mysqli_real_escape_string($conn, $formData['clinicCode'] ?? '');

if (!empty($_FILES['docFiles']['name'][0])) {

    foreach ($_FILES['docFiles']['name'] as $key => $name) {

        if ($_FILES['docFiles']['error'][$key] !== UPLOAD_ERR_OK) {
            continue;
        }

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];

        if (!in_array($ext, $allowed)) {
            continue;
        }

        $filename = 'doc_' . uniqid() . '.' . $ext;
        $docPath  = $documentDir . $filename;

        if (move_uploaded_file($_FILES['docFiles']['tmp_name'][$key], $docPath)) {

            $sql = "
                INSERT INTO clinic_documents SET
                clinic_id = '$clinicCode',
                doc_type  = '" . mysqli_real_escape_string($conn, $formData['doctype'][$key] ?? '') . "',
                doc_no    = '" . mysqli_real_escape_string($conn, $formData['docNo'][$key] ?? '') . "',
                other_doc = '" . mysqli_real_escape_string($conn, $formData['other_doc'][$key] ?? '') . "',
                doc_file  = '$docPath'
            ";

            mysqli_query($conn, $sql);
        }
    }
}

/* ===============================
   FINAL FORM DATA
=============================== */
$formData['services']   = isset($formData['services']) ? implode(',', (array)$formData['services']) : '';
$formData['specialist'] = isset($formData['specialist']) ? implode(',', (array)$formData['specialist']) : '';

$formData['clinicImg']         = $mainImagePath;
$formData['additional_images'] = json_encode($additionalImages, JSON_UNESCAPED_SLASHES);
$formData['executive_id']      = $_SESSION['inv_executiveId'] ?? '';
$formData['status']            = 'pending';
$formData['date_created']      = date('Y-m-d');

unset($formData['doctype'], $formData['docNo'], $formData['other_doc']);

/* ===============================
   INSERT CLINIC
=============================== */
$columns = implode("`, `", array_keys($formData));
$values  = implode("', '", array_map(function ($v) {
    return addslashes((string)($v ?? ''));
}, array_values($formData)));

$sql = "INSERT INTO clinics (`$columns`) VALUES ('$values')";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'status'  => 'success',
        'message' => 'Clinic profile added successfully'
    ]);
} else {
    echo json_encode([
        'status'  => 'error',
        'message' => mysqli_error($conn)
    ]);
}

mysqli_close($conn);
