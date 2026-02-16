<?php
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => false, "msg" => "Invalid request"]);
    exit;
}

$id       = (int) $_POST['id'];
$usertype = $conn->real_escape_string($_POST['usertype']);

/* =========================
   COMMON FIELDS
========================= */
$email        = $conn->real_escape_string($_POST['email'] ?? '');
$phoneNumber  = $conn->real_escape_string($_POST['phoneNumber'] ?? '');
$bio          = $conn->real_escape_string($_POST['bio'] ?? '');
$city         = $conn->real_escape_string($_POST['city'] ?? '');
$state        = $conn->real_escape_string($_POST['state'] ?? '');
$country      = $conn->real_escape_string($_POST['country'] ?? '');
$postalCode   = $conn->real_escape_string($_POST['postalCode'] ?? '');
$services     = $conn->real_escape_string($_POST['services'] ?? '');
$specialist   = $conn->real_escape_string($_POST['specialist'] ?? '');
$addressLine1 = $conn->real_escape_string($_POST['addressLine1'] ?? '');
$addressLine2 = $conn->real_escape_string($_POST['addressLine2'] ?? '');
$liveConsult  = isset($_POST['liveConsult']) ? 'on' : '';
$locationType = $conn->real_escape_string(strtolower($_POST['location'] ?? ''));

/* =========================
   CLINIC FIELDS
========================= */
$clinic_name    = $conn->real_escape_string($_POST['clinic_name'] ?? '');
$altphoneNumber = $conn->real_escape_string($_POST['altphoneNumber'] ?? '');
$longitude      = $conn->real_escape_string($_POST['longitude'] ?? '');
$latitude       = $conn->real_escape_string($_POST['latitude'] ?? '');

/* =========================
   DOCTOR FIELDS
========================= */
$firstName  = $conn->real_escape_string($_POST['firstName'] ?? '');
$lastName   = $conn->real_escape_string($_POST['lastName'] ?? '');
$gender     = $conn->real_escape_string($_POST['gender'] ?? '');
$regNumber  = $conn->real_escape_string($_POST['regNumber'] ?? '');
$category   = $conn->real_escape_string($_POST['category'] ?? '');
$education  = $conn->real_escape_string($_POST['education'] ?? '');
$experience = $conn->real_escape_string($_POST['experience'] ?? '');
$dob        = $conn->real_escape_string($_POST['dob'] ?? '');

/* =========================
   IMAGE CONFIG
========================= */
$imageField = ($usertype === 'clinic') ? 'clinicImg' : 'doctorImg';
$mainImage  = $conn->real_escape_string($_POST['existing_profile_image'] ?? '');

/* =========================
   HANDLE MAIN IMAGE
========================= */
if (!empty($_FILES[$imageField]['name']) && $_FILES[$imageField]['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES[$imageField]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
        echo json_encode(["status" => false, "msg" => "Invalid image type"]);
        exit;
    }

    /* EXTRACT DIRECTORY PATH FROM EXISTING IMAGE */
    $relativeDir = '';

    if (!empty($mainImage)) {
        // Extract directory from: "images/clinic_68ff791e9f850/profile/filename.jpg"
        // We want: "images/clinic_68ff791e9f850/profile/"

        $lastSlashPos = strrpos($mainImage, '/');
        if ($lastSlashPos !== false) {
            $relativeDir = substr($mainImage, 0, $lastSlashPos + 1);
        }
    }

    // If no directory extracted, create default
    if (empty($relativeDir)) {
        if ($usertype === 'clinic') {
            $relativeDir = "images/clinic_{$id}/profile/";
        } else {
            $relativeDir = "images/doctor_{$id}/";
        }
    }

    /* UPLOAD TO ONBOARDINGS/INC/ + EXTRACTED DIRECTORY */
    if ($usertype === 'clinic') {
        $uploadDir = "../../onboardings/inc/{$relativeDir}";
    } else {
        $uploadDir = "../../doctor/inc/{$relativeDir}";
    }

    // Create directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $filename = 'main_' . time() . '_' . uniqid() . '.' . $ext;
    $filePath = $uploadDir . $filename;

    if (!move_uploaded_file($_FILES[$imageField]['tmp_name'], $filePath)) {
        echo json_encode(["status" => false, "msg" => "Failed to upload image"]);
        exit;
    }

    /* STORE PATH WITHOUT onboardings/inc/ PREFIX */
    $mainImage = $relativeDir . $filename;
}

/* =========================
   ADDITIONAL IMAGES (CLINIC ONLY)
========================= */
$existingImages = [];
if (!empty($_POST['existing_additional_images'])) {
    $existingImages = json_decode($_POST['existing_additional_images'], true) ?: [];
}

$deletedImages = [];
if (!empty($_POST['deleted_images'])) {
    $deletedImages = json_decode($_POST['deleted_images'], true) ?: [];
}

$replacedImages = [];
if (!empty($_POST['replaced_images'])) {
    $replacedImages = json_decode($_POST['replaced_images'], true) ?: [];
}

// Remove deleted images from existing images array
$existingImages = array_values(array_diff($existingImages, $deletedImages));

$newImages = [];

// Handle replacement images (delete old files and upload new ones)
if ($usertype === 'clinic' && !empty($replacedImages)) {
    /* EXTRACT DIRECTORY PATH FOR ADDITIONAL IMAGES */
    $relativeDir = '';

    // Try from existing additional images first
    if (!empty($existingImages[0])) {
        $lastSlashPos = strrpos($existingImages[0], '/');
        if ($lastSlashPos !== false) {
            $relativeDir = substr($existingImages[0], 0, $lastSlashPos + 1);
        }
    }

    // If not found, try from main image
    if (empty($relativeDir) && !empty($mainImage)) {
        $lastSlashPos = strrpos($mainImage, '/');
        if ($lastSlashPos !== false) {
            $relativeDir = substr($mainImage, 0, $lastSlashPos + 1);
        }
    }

    // If still not found, create default
    if (empty($relativeDir)) {
        $relativeDir = "images/clinic_{$id}/profile/";
    }

    $uploadDir = "../../onboardings/inc/{$relativeDir}";

    // Create directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    foreach ($replacedImages as $oldImageName => $replacementInfo) {
        // Find the replacement file in uploaded files
        $fileIndex = null;
        foreach ($_FILES['additional_images']['name'] as $i => $name) {
            if ($name === $replacementInfo['name']) {
                $fileIndex = $i;
                break;
            }
        }

        if ($fileIndex !== null && $_FILES['additional_images']['error'][$fileIndex] === UPLOAD_ERR_OK) {
            // Delete the old file
            $oldFilePath = "../../onboardings/inc/{$oldImageName}";
            if (file_exists($oldFilePath)) {
                @unlink($oldFilePath);
            }

            // Upload the new file
            $ext = strtolower(pathinfo($replacementInfo['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                $filename = 'additional_' . time() . '_' . uniqid() . '.' . $ext;
                $filePath = $uploadDir . $filename;

                if (move_uploaded_file($_FILES['additional_images']['tmp_name'][$fileIndex], $filePath)) {
                    // Add new image to array (will replace the old one in final merge)
                    $newImages[] = $relativeDir . $filename;
                }
            }
        }
    }
}

// Handle newly uploaded additional images
if ($usertype === 'clinic' && !empty($_FILES['additional_images']['name'][0])) {
    /* EXTRACT DIRECTORY PATH FOR ADDITIONAL IMAGES */
    $relativeDir = '';

    // Try from existing additional images first
    if (!empty($existingImages[0])) {
        // Extract from first existing additional image
        $lastSlashPos = strrpos($existingImages[0], '/');
        if ($lastSlashPos !== false) {
            $relativeDir = substr($existingImages[0], 0, $lastSlashPos + 1);
        }
    }

    // If not found, try from main image
    if (empty($relativeDir) && !empty($mainImage)) {
        $lastSlashPos = strrpos($mainImage, '/');
        if ($lastSlashPos !== false) {
            $relativeDir = substr($mainImage, 0, $lastSlashPos + 1);
        }
    }

    // If still not found, create default
    if (empty($relativeDir)) {
        $relativeDir = "images/clinic_{$id}/profile/";
    }

    /* UPLOAD TO ONBOARDINGS/INC/ + EXTRACTED DIRECTORY */
    $uploadDir = "../../onboardings/inc/{$relativeDir}";

    // Create directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    foreach ($_FILES['additional_images']['name'] as $i => $name) {
        if ($_FILES['additional_images']['error'][$i] !== UPLOAD_ERR_OK) {
            continue;
        }

        // Skip files that were used for replacement (already processed)
        $isReplacement = false;
        foreach ($replacedImages as $replacementInfo) {
            if ($replacementInfo['name'] === $name) {
                $isReplacement = true;
                break;
            }
        }
        if ($isReplacement) {
            continue;
        }

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
            continue;
        }

        $filename = 'additional_' . time() . '_' . uniqid() . '.' . $ext;
        $filePath = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['additional_images']['tmp_name'][$i], $filePath)) {
            /* STORE PATH WITHOUT onboardings/inc/ PREFIX */
            $newImages[] = $relativeDir . $filename;
        }
    }
}

// Merge existing (non-deleted) images with new images
// For replaced images, the newImages will contain the replacement
$finalAdditionalImages = array_values(array_unique(array_merge($existingImages, $newImages)));

$additionalImagesJson = $conn->real_escape_string(json_encode($finalAdditionalImages));

/* =========================
   INSERT PROFILE REQUEST
========================= */
if ($usertype === 'clinic') {
    $sql = "
        INSERT INTO profile_requests (
            clinic_id, profileType,
            clinic_name, email, phoneNumber, altphoneNumber,
            addressLine1, addressLine2, city, state, country, postalCode,
            longitude, latitude,
            liveConsult, location,
            services, specialist, bio,
            clinicImg, additional_images, status
        ) VALUES (
            $id, 'clinic',
            '$clinic_name', '$email', '$phoneNumber', '$altphoneNumber',
            '$addressLine1', '$addressLine2', '$city', '$state', '$country', '$postalCode',
            '$longitude', '$latitude',
            '$liveConsult', '$locationType',
            '$services', '$specialist', '$bio',
            '$mainImage', '$additionalImagesJson', 'pending'
        )
    ";
} elseif ($usertype === 'doctor') {
    $sql = "
        INSERT INTO profile_requests (
            doctor_id, profileType,
            firstName, lastName, email, phoneNumber,
            gender, dob, regNumber, category,
            education, experience,
            addressLine1, addressLine2, city, state, country, postalCode,
            live_consult,
            services, specialist, bio,
            doctorImg, status
        ) VALUES (
            $id, 'doctor',
            '$firstName', '$lastName', '$email', '$phoneNumber',
            '$gender', '$dob', '$regNumber', '$category',
            '$education', '$experience',
            '$addressLine1', '$addressLine2', '$city', '$state', '$country', '$postalCode',
            '$liveConsult',
            '$services', '$specialist', '$bio',
            '$mainImage', 'pending'
        )
    ";
} else {
    echo json_encode(["status" => false, "msg" => "Invalid user type"]);
    exit;
}

/* =========================
   EXECUTE
========================= */
if ($conn->query($sql)) {
    echo json_encode(["status" => true, "msg" => "Profile changes submitted for approval"]);
} else {
    echo json_encode(["status" => false, "msg" => $conn->error]);
}
