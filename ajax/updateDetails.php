<?php
session_start();
include '../config/config.php';

$pid = $_POST['pid'] ?? '';
$dob = $_POST['dob'] ?? '';
$bloodGroup = $_POST['bloodGroup'] ?? '';
$address = $_POST['address'] ?? '';
$city = $_POST['city'] ?? '';
$state = $_POST['state'] ?? '';
$zipCode = $_POST['zipCode'] ?? '';

$response = ['success' => false, 'message' => ''];

// basic validation
if (empty($pid)) {
    $response['message'] = 'Invalid patient ID';
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Prepare SQL values (NULL if empty, otherwise safely quoted)
function sql_val($conn, $val, $isDate = false) {
    if (empty($val) && $val !== '0') return 'NULL';
    if ($isDate) {
        // convert possible dd/mm/yyyy or dd-mm-yyyy to YYYY-MM-DD
        $ts = strtotime(str_replace('/', '-', $val));
        if ($ts === false) return 'NULL';
        return "'" . date('Y-m-d', $ts) . "'";
    }
    return "'" . mysqli_real_escape_string($conn, $val) . "'";
}

$dob_sql = sql_val($conn, $dob, true);
$blood_sql = sql_val($conn, $bloodGroup);
$address_sql = sql_val($conn, $address);
$city_sql = sql_val($conn, $city);
$state_sql = sql_val($conn, $state);
$zip_sql = sql_val($conn, $zipCode);

// 1) Update the profile fields (dob, blood_group, address, city, state, zipcode)
$updateQuery = "
    UPDATE patients SET
        dob = $dob_sql,
        blood_group = $blood_sql,
        address = $address_sql,
        city = $city_sql,
        state = $state_sql,
        zipcode = $zip_sql
    WHERE patient_id = '" . mysqli_real_escape_string($conn, $pid) . "'
";

if (!mysqli_query($conn, $updateQuery)) {
    $response['message'] = 'Error updating profile: ' . mysqli_error($conn);
    header('Content-Type: application/json');
    echo json_encode($response);
    mysqli_close($conn);
    exit;
}

// 2) Fetch the stored values to determine if profile is complete
$pid_escaped = mysqli_real_escape_string($conn, $pid);
$selectQuery = "SELECT dob, blood_group, address, city, state, zipcode FROM patients WHERE patient_id = '$pid_escaped' LIMIT 1";
$result = mysqli_query($conn, $selectQuery);

if (!$result || mysqli_num_rows($result) === 0) {
    $response['message'] = 'Could not fetch updated profile';
    header('Content-Type: application/json');
    echo json_encode($response);
    mysqli_close($conn);
    exit;
}

$row = mysqli_fetch_assoc($result);

// Consider a field "filled" when it's not NULL and not an empty string.
// For dob also guard against '0000-00-00' if your DB can contain that.
$fieldsToCheck = [
    'dob' => $row['dob'],
    'blood_group' => $row['blood_group'],
    'address' => $row['address'],
    'city' => $row['city'],
    'state' => $row['state'],
    'zipcode' => $row['zipcode']
];

$allFilled = true;
foreach ($fieldsToCheck as $k => $v) {
    if ($v === null) { $allFilled = false; break; }
    $trimmed = trim((string)$v);
    if ($trimmed === '') { $allFilled = false; break; }
    if ($k === 'dob' && ($trimmed === '0000-00-00' || $trimmed === '1970-01-01')) { $allFilled = false; break; }
}

// 3) Update profile_updated accordingly using prepared statement
$profileUpdated = $allFilled ? 1 : 0;
$stmt = mysqli_prepare($conn, "UPDATE patients SET profile_updated = ? WHERE patient_id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'is', $profileUpdated, $pid);
    $exec = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if (!$exec) {
        $response['message'] = 'Error updating profile status: ' . mysqli_error($conn);
        header('Content-Type: application/json');
        echo json_encode($response);
        mysqli_close($conn);
        exit;
    }
} else {
    $response['message'] = 'Prepare failed: ' . mysqli_error($conn);
    header('Content-Type: application/json');
    echo json_encode($response);
    mysqli_close($conn);
    exit;
}

// success
$response['success'] = true;
$response['message'] = 'Details updated successfully';
$response['profile_updated'] = $profileUpdated;

if ($profileUpdated === 1) {
    $tempUrl = $_SESSION['temp_url'] ?? '';
    if (!empty($tempUrl) && stripos($tempUrl, 'login.php') === false && stripos($tempUrl, 'register.php') === false) {
        $response['redirect'] = './' . ltrim($tempUrl, '/');
        unset($_SESSION['temp_url']);
    } else {
        $response['redirect'] = './index.php';
    }
}

header('Content-Type: application/json');
echo json_encode($response);

mysqli_close($conn);
?>
