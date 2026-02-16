<?php
include_once("../../config.php");

session_start(); // Ensure session is started
header('Content-Type: application/json'); // Set response header to JSON

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $doctor_id = $_POST['doctor_id'];
    $clinic_id = $_SESSION["clinic_userid"]; // Get clinic ID from session

    // Fetch the current time slots
    $query = "SELECT time_slots FROM doctor_scheduling WHERE doctor_id = $doctor_id AND schedule_date = '$date' AND clinic_id = $clinic_id";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $time_slots = json_decode($row['time_slots'], true); // Convert JSON to array

        // Remove the selected time slot
        $time_slots = array_filter($time_slots, function ($slot) use ($time) {
            return $slot !== $time;
        });

        if (empty($time_slots)) {
            // If no slots are left, delete the row
            $deleteQuery = "DELETE FROM doctor_scheduling WHERE doctor_id = $doctor_id AND schedule_date = '$date' AND clinic_id = $clinic_id";
            if ($conn->query($deleteQuery)) {
                echo json_encode(["success" => true, "message" => "All slots canceled, schedule removed!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Error removing schedule."]);
            }
        } else {
            // Convert array back to JSON
            $updated_slots = json_encode(array_values($time_slots));

            // Update the database
            $updateQuery = "UPDATE doctor_scheduling SET time_slots = '$updated_slots' WHERE doctor_id = $doctor_id AND schedule_date = '$date' AND clinic_id = $clinic_id";
            if ($conn->query($updateQuery)) {
                echo json_encode(["success" => true, "message" => "Slot successfully canceled!"]);
            } else {
                echo json_encode(["success" => false, "message" => "Error canceling slot."]);
            }
        }
    } else {
        echo json_encode(["success" => false, "message" => "No schedule found for this date."]);
    }
}
?>
