<?php
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["hasPending" => false]);
    exit;
}

$userId = (int)($_POST['userId'] ?? 0);
$usertype = $_POST['usertype'] ?? '';

if (!$userId || !in_array($usertype, ['doctor', 'clinic'])) {
    echo json_encode(["hasPending" => false]);
    exit;
}

// Check for pending requests
if ($usertype === 'doctor') {
    $sql = "SELECT * FROM profile_requests WHERE doctor_id = '$userId' AND status = 'pending' ORDER BY id DESC LIMIT 1";
} else {
    $sql = "SELECT * FROM profile_requests WHERE clinic_id = '$userId' AND status = 'pending' ORDER BY id DESC LIMIT 1";
}

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $request = mysqli_fetch_assoc($result); // Fixed: use $result, not $sql

    // Get current profile for comparison
    if ($usertype === 'doctor') {
        $currentSql = "SELECT * FROM doctors WHERE id = '$userId' LIMIT 1";
    } else {
        $currentSql = "SELECT * FROM clinics WHERE id = '$userId' LIMIT 1";
    }
    $currentResult = mysqli_query($conn, $currentSql);
    $current = $currentResult ? mysqli_fetch_assoc($currentResult) : [];

    // Format date in IST - fix for 1970 issue
    $timestamp = $request['created_at'] ?? $request['timestamp'] ?? '';

    // If it's a valid timestamp string, convert it
    if (!empty($timestamp) && $timestamp !== '0000-00-00 00:00:00') {
        // Try to parse the timestamp
        $dateTime = strtotime($timestamp);
        if ($dateTime !== false) {
            $requestDate = date('F j, Y, g:i a', $dateTime);
        } else {
            $requestDate = date('F j, Y, g:i a'); // Current date as fallback
        }
    } else {
        // If no valid timestamp, use current time
        $requestDate = date('F j, Y, g:i a');
    }

    // Generate list of pending changes
    $pendingChanges = [];

    if ($usertype === 'doctor') {
        if ($current['firstName'] !== $request['firstName']) {
            $pendingChanges[] = "First Name: {$current['firstName']} → {$request['firstName']}";
        }
        if ($current['lastName'] !== $request['lastName']) {
            $pendingChanges[] = "Last Name: {$current['lastName']} → {$request['lastName']}";
        }
        if ($current['email'] !== $request['email']) {
            $pendingChanges[] = "Email: {$current['email']} → {$request['email']}";
        }
        if ($current['phoneNumber'] !== $request['phoneNumber']) {
            $pendingChanges[] = "Phone: {$current['phoneNumber']} → {$request['phoneNumber']}";
        }
        if ($current['gender'] !== $request['gender']) {
            $pendingChanges[] = "Gender: {$current['gender']} → {$request['gender']}";
        }
        if ($current['regNumber'] !== $request['regNumber']) {
            $pendingChanges[] = "Registration No: {$current['regNumber']} → {$request['regNumber']}";
        }
    } else {
        if ($current['clinic_name'] !== $request['clinic_name']) {
            $pendingChanges[] = "Clinic Name: {$current['clinic_name']} → {$request['clinic_name']}";
        }
        if ($current['email'] !== $request['email']) {
            $pendingChanges[] = "Email: {$current['email']} → {$request['email']}";
        }
        if ($current['phoneNumber'] !== $request['phoneNumber']) {
            $pendingChanges[] = "Phone: {$current['phoneNumber']} → {$request['phoneNumber']}";
        }
    }

    if ($current['bio'] !== $request['bio']) {
        $pendingChanges[] = "Bio: Updated";
    }

    if ($current['services'] !== $request['services']) {
        $pendingChanges[] = "Services: Updated";
    }

    if ($current['specialist'] !== $request['specialist']) {
        $pendingChanges[] = $usertype === 'doctor' ? "Specialist: Updated" : "Speciality: Updated";
    }

    // Check address changes
    $addressFields = ['addressLine1', 'addressLine2', 'city', 'state', 'country', 'postalCode'];
    $addressChanged = false;
    foreach ($addressFields as $field) {
        if (($current[$field] ?? '') !== ($request[$field] ?? '')) {
            $addressChanged = true;
            break;
        }
    }
    if ($addressChanged) {
        $pendingChanges[] = "Address: Updated";
    }

    // Check for JSON data changes
    if (!empty($request['education'])) {
        $eduCurrent = json_decode($current['education'] ?? '[]', true) ?: [];
        $eduRequest = json_decode($request['education'] ?? '[]', true) ?: [];
        if (json_encode($eduCurrent) !== json_encode($eduRequest)) {
            $pendingChanges[] = "Education: Updated";
        }
    }
    if (!empty($request['experience'])) {
        $expCurrent = json_decode($current['experience'] ?? '[]', true) ?: [];
        $expRequest = json_decode($request['experience'] ?? '[]', true) ?: [];
        if (json_encode($expCurrent) !== json_encode($expRequest)) {
            $pendingChanges[] = "Experience: Updated";
        }
    }
    if (!empty($request['additional_images'])) {
        $imgCurrent = json_decode($current['additional_images'] ?? '[]', true) ?: [];
        $imgRequest = json_decode($request['additional_images'] ?? '[]', true) ?: [];
        if (json_encode($imgCurrent) !== json_encode($imgRequest)) {
            $pendingChanges[] = "Additional Images: Updated";
        }
    }

    // Check profile image - ONLY show when images don't match
    if ($usertype === 'doctor') {
        if (
            isset($current['doctorImg']) && isset($request['doctorImg']) &&
            $current['doctorImg'] !== $request['doctorImg']
        ) {
            $pendingChanges[] = "Profile Image: Updated";
        }
    } else {
        // For clinic: only show if images are different and not empty
        $currentImg = $current['clinicImg'] ?? '';
        $requestImg = $request['clinicImg'] ?? '';

        // Check if both images exist and are different
        if (!empty($currentImg) && !empty($requestImg) && $currentImg !== $requestImg) {
            $pendingChanges[] = "Profile Image: Updated";
        }
        // Don't show if one is empty (no image) and the other is also empty
        // or if they're the same
    }

    echo json_encode([
        "hasPending" => true,
        "requestDate" => $requestDate,
        "pendingChanges" => $pendingChanges
    ]);
} else {
    echo json_encode(["hasPending" => false]);
}
