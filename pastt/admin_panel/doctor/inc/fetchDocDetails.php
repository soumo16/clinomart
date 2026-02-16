<?php
include_once("../../config/config.php");
// Get doctor ID from request
$doctorId = isset($_GET['doctor_id']) ? $_GET['doctor_id'] : '';

if (!empty($doctorId)) {
    // Fetch doctor details from the database
    $sql = "SELECT * FROM doctors WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $doctorId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch the doctor's data
        $doctor = $result->fetch_assoc();

        // Return the doctor's data as JSON
        echo json_encode($doctor);
    } else {
        echo json_encode(['error' => 'Doctor not found']);
    }

    $stmt->close();
} else {
    echo json_encode(['error' => 'Invalid doctor ID']);
}

$conn->close();
?>
