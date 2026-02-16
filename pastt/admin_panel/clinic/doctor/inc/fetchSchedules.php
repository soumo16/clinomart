<?php
include_once("../../config.php");

session_start(); // Ensure session is started
$clinic_id = $_SESSION["clinic_userid"]; // Get clinic ID from session

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = $_POST['doctor_id'];
    $year = $_POST['year'];
    $month = $_POST['month'];

    $sql = "SELECT schedule_date, time_slots FROM doctor_scheduling 
    WHERE doctor_id = '$doctor_id' 
    AND clinic_id = '$clinic_id' 
    AND YEAR(schedule_date) = '$year' 
    AND MONTH(schedule_date) = '$month' 
    AND schedule_date >= CURDATE()";  // Exclude past dates


    $result = $conn->query($sql);
    $schedules = [];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $date = $row['schedule_date'];
            $slots = explode(',', $row['time_slots']); // Assuming times are stored as "09:00,10:00"
            $schedules[$date] = $slots;
        }
    }

    echo json_encode(["schedules" => $schedules]);
    exit();
}
?>
