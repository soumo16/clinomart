<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

include_once("../../config.php");

$response = [
    'status' => 'error',
    'data' => []
];

$sql = "
    SELECT
        cr.id,
        cr.title,
        cr.message,
        cr.report_date,
        cr.status,
        c.clinic_name AS name
    FROM clinic_reports cr
    LEFT JOIN clinics c ON c.id = cr.clinic_id
    ORDER BY cr.id DESC
";

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $response['data'][] = $row;
    }
    $response['status'] = 'success';
}

$conn->close();
echo json_encode($response);
