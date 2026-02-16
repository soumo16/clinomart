<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

include_once("../../config/config.php");


$response = [
    'success' => false,
    'data' => []
];

$sql = "
    SELECT
        cr.id AS enquiry_id,
        cr.title,
        cr.message,
        cr.status,
        cr.report_date,

        CONCAT(d.firstName, ' ', d.lastName) AS doctor_name,
        d.doctorImg AS doctor_photo,

        c.clinic_name AS clinic_name

    FROM clinic_reports cr
    LEFT JOIN doctors d ON d.id = cr.doctor_id
    LEFT JOIN clinics c ON c.id = cr.clinic_id
    ORDER BY cr.id DESC
";

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $response['data'][] = $row;
    }
    $response['success'] = true;
}

$conn->close();
echo json_encode($response);
