<?php
session_start();
include_once("../../config/config.php");
error_reporting(E_ALL);
ini_set('display_errors', '1');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = $_POST;

    // Create directory for clinic images
    $clinicId = uniqid('clinic_');
    $clinicDir = "images/$clinicId/";
    $profileDir = $clinicDir . "profile/";
    $documentDir = $clinicDir . "documents/";

    if (!file_exists($profileDir)) mkdir($profileDir, 0777, true);
    if (!file_exists($documentDir)) mkdir($documentDir, 0777, true);

    // Handle clinic main image upload
    $mainImagePath = '';
    if (!empty($_FILES['clinicImg']['name']) && $_FILES['clinicImg']['error'] === UPLOAD_ERR_OK) {
        $fileExt = strtolower(pathinfo($_FILES['clinicImg']['name'], PATHINFO_EXTENSION));
        if (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif'])) {
            $mainImagePath = $profileDir . "main_" . time() . ".$fileExt";
            move_uploaded_file($_FILES['clinicImg']['tmp_name'], $mainImagePath);
        }
    }

    // Handle additional images upload
    $additionalImages = [];
    if (!empty($_FILES['additional_images']['name'][0])) {
        foreach ($_FILES['additional_images']['name'] as $key => $name) {
            $fileExt = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif'])) {
                $imagePath = $profileDir . "additional_" . time() . "_$key.$fileExt";
                move_uploaded_file($_FILES['additional_images']['tmp_name'][$key], $imagePath);
                $additionalImages[] = $imagePath;
            }
        }
    }
    $additionalImagesStr = implode(',', $additionalImages);
    $clinicCode = $formData['clinicCode'];
    // Handle document uploads
    if (!empty($_FILES['docFiles']['name'][0])) {
        foreach ($_FILES['docFiles']['name'] as $key => $name) {
            $fileExt = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif', 'pdf'])) {
                $docPath = $documentDir . "doc_" . time() . "_$key.$fileExt";
                move_uploaded_file($_FILES['docFiles']['tmp_name'][$key], $docPath);

                // Insert into clinic_documents table
                $sql = "INSERT INTO clinic_documents SET 
                        clinic_id='$clinicCode', 
                        doc_type='" . addslashes($formData['doctype'][$key] ?? 'other') . "', 
                       doc_no='" . addslashes($formData['docNo'][$key] ?? '') . "', 
                        other_doc='" . addslashes($formData['other_doc'][$key] ?? '') . "', 
                        doc_file='$docPath'";
                //                         echo $sql;
                // exit();
                mysqli_query($conn, $sql);
            }
        }
    }

    // Convert services and specialists to comma-separated values
    $formData['services'] = isset($formData['services']) ? addslashes(implode(',', (array) $formData['services'])) : '';
    $formData['specialist'] = isset($formData['specialist']) ? addslashes(implode(',', (array) $formData['specialist'])) : '';

    // Set additional fields

    $formData['clinicImg'] = $mainImagePath;
    $formData['additional_images'] = $additionalImagesStr;
    $formData['executive_id'] = $_SESSION["inv_executiveId"] ?? null;
    $formData['status'] = 'pending';
    $formData['date_created'] = date('Y-m-d');
    unset($formData['doctype'], $formData['docNo'], $formData['other_doc']);
    // Construct SQL Query dynamically
    $columns = implode(', ', array_keys($formData));
    $values = implode("', '", array_map(function ($value) {
        return is_array($value) ? addslashes(implode(',', $value)) : addslashes($value);
    }, array_values($formData)));


    $sql = "INSERT INTO clinics (`" . implode("`, `", array_keys($formData)) . "`) VALUES ('$values')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Clinic profile added successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . mysqli_error($conn)]);
    }

    mysqli_close($conn);
}
