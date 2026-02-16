<?php
session_start();
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize clinic code
    $clinicCode = mysqli_real_escape_string($conn, $_POST['clinicCode'] ?? '');

    if (empty($clinicCode)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing clinic code.']);
        exit;
    }

    // Check if clinic exists
    $check = mysqli_query($conn, "SELECT clinicCode FROM clinics WHERE clinicCode = '$clinicCode' LIMIT 1");
    if (mysqli_num_rows($check) === 0) {
        echo json_encode(['status' => 'error', 'message' => 'Clinic not found.']);
        exit;
    }

    // ✅ Allowed fields to update (including category)
    $allowed = [
        'addressLine1', 'addressLine2', 'city', 'state', 'country',
        'postalCode', 'longitude', 'latitude', 'services', 'specialist', 'bio', 'category'
    ];

    $updatePairs = [];

    foreach ($allowed as $field) {
        if (isset($_POST[$field])) {
            $value = trim($_POST[$field]);
            $escapedValue = mysqli_real_escape_string($conn, $value);
            $updatePairs[] = "`$field` = '$escapedValue'";
        }
    }

    if (empty($updatePairs)) {
        echo json_encode(['status' => 'error', 'message' => 'No valid fields to update.']);
        exit;
    }

    // ✅ Build and run the update query
    $sql = "UPDATE clinics SET " . implode(', ', $updatePairs) . " WHERE clinicCode = '$clinicCode'";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Clinic details updated successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . mysqli_error($conn)]);
    }

    mysqli_close($conn);
}
?>
