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

$response = [];

// Update values to NULL if empty
$dob = empty($dob) ? 'NULL' : "'" . date('Y-m-d', strtotime(str_replace('/', '-', $dob))) . "'";
$bloodGroup = empty($bloodGroup) ? 'NULL' : "'$bloodGroup'";
$address = empty($address) ? 'NULL' : "'$address'";
$city = empty($city) ? 'NULL' : "'$city'";
$state = empty($state) ? 'NULL' : "'$state'";
$zipCode = empty($zipCode) ? 'NULL' : "'$zipCode'";

if (!empty($pid)) {
    $query = "UPDATE patients SET 
        dob = $dob, 
        blood_group = $bloodGroup, 
        address = $address, 
        city = $city, 
        state = $state, 
        zipcode = $zipCode 
        WHERE patient_id = '$pid'";

    if (mysqli_query($conn, $query)) {
        $response['success'] = true;
        $response['message'] = 'Details updated successfully';
    } else {
        $response['success'] = false;
        $response['message'] = 'Error: ' . mysqli_error($conn);
    }
} else {
    $response['success'] = false;
    $response['message'] = 'Invalid patient ID';
}

header('Content-Type: application/json');
echo json_encode($response);

mysqli_close($conn);
?>
