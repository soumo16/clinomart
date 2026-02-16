<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once("../../config/config.php");
// adjust path if needed

$data = [];

$sql = "
    SELECT 
        de.id AS enquiry_id,
        de.enquiry_date,
        de.message,
        de.status,
        d.doctorImg,
        de.created_at,

        CONCAT(d.firstName, ' ', d.lastName) AS doctor_name,
        d.phoneNumber AS doctor_contact

    FROM doctor_enquiry de
    LEFT JOIN doctors d ON d.id = de.doctor_id
    ORDER BY de.id DESC
";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

$conn->close();

echo json_encode([
    'success' => true,
    'data' => $data
]);
