<?php
include_once("../../config.php");
session_start(); // Start session to access clinic ID

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = $_POST['doctor_id']; // Get doctor ID from request
    $clinic_id = $_SESSION["clinic_userid"]; // Get clinic ID from session
    $selected_dates = $_POST['selected_dates']; // Array of dates
    $time_slots = json_encode($_POST['time_slots']); // Encode time slots as JSON

    // Set Indian Timezone
    date_default_timezone_set('Asia/Kolkata');
    $date_created = date("Y-m-d"); // Get current Indian date and time

    foreach ($selected_dates as $date) {
        $sql = "INSERT INTO doctor_scheduling (doctor_id, clinic_id, schedule_date, time_slots, date_created) 
                VALUES ('$doctor_id', '$clinic_id', '$date', '$time_slots', '$date_created')";
        mysqli_query($conn, $sql);
    }

    echo json_encode(["status" => "success", "message" => "Schedule saved successfully!"]);
}
?>
