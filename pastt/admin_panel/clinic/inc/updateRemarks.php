<?php
include_once("../config.php");
date_default_timezone_set('Asia/Kolkata'); // Set to Indian Standard Time

$data = json_decode(file_get_contents("php://input"), true);
$status = $data['status'];
$booking_ids = $data['booking_ids'];
$now = date("Y-m-d H:i:s");

$response = ['success' => false];

if (!empty($booking_ids) && $status) {
    foreach ($booking_ids as $id) {
        $id = intval($id);

        $check = $conn->query("SELECT id FROM booking_remarks_clinic WHERE booking_id = $id");
        if ($check->num_rows > 0) {
            $conn->query("UPDATE booking_remarks_clinic SET status = '$status', date_created = '$now' WHERE booking_id = $id");
        } else {
            $conn->query("INSERT INTO booking_remarks_clinic (booking_id, status, date_created) VALUES ($id, '$status', '$now')");
        }
    }

    $response['success'] = true;
}

echo json_encode($response);
?>
