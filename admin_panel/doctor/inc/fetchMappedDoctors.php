<?php
include_once("../../config/config.php");

header('Content-Type: application/json');

// Check DB connection
if (!$conn) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed'
    ]);
    exit;
}

$sql = "
SELECT 
    cmd.id,
    CONCAT('Dr. ', d.firstName, ' ', d.lastName) AS doctor_name,
    IFNULL(d.doctorImg, 'noimage.png') AS doctor_photo,
    c.clinic_name,
    cmd.status,
    cmd.discontinuestatus,
    cmd.fees
FROM clinic_mapping cmd
LEFT JOIN doctors d ON d.id = cmd.doctor_id
LEFT JOIN clinics c ON c.id = cmd.clinic_id
ORDER BY cmd.id DESC
";

$result = mysqli_query($conn, $sql);

// Check query execution
if (!$result) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Query Failed',
        'error' => mysqli_error($conn)
    ]);
    exit;
}

$data = [];

while ($row = mysqli_fetch_assoc($result)) {

    // Optional: Set default image path if empty
    if (empty($row['doctor_photo'])) {
        $row['doctor_photo'] = 'noimage.png';
    }

    $data[] = $row;
}

if (!empty($data)) {
    echo json_encode([
        'status' => 'success',
        'data' => $data
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'No mapped doctors found'
    ]);
}
