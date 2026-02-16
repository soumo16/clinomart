<?php
include_once ("../config/config.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Initialize an array to store the schedule for each day
    $scheduleByDay = array(
        'Mon' => '',
        'Tues' => '',
        'Wed' => '',
        'Thur' => '',
        'Fri' => '',
        'Sat' => '',
        'Sun' => ''
    );

    // Iterate through the posted schedule
    if (isset($_POST['schedule']) && is_array($_POST['schedule'])) {
        foreach ($_POST['schedule'] as $day => $timings) {
            $enabledTimings = [];

            // Iterate through each timing slot
            foreach ($timings as $index => $time) {
                // Check if this slot is disabled
                if (empty($time) || isset($_POST['disabled'][$day][$index])) {
                    continue; // Skip this timing if it is disabled or empty
                }
                $enabledTimings[] = $time; // Add the enabled time to the array
            }

            // Sort the timings to ensure they are in chronological order
            usort($enabledTimings, function($a, $b) {
                return strtotime($a) - strtotime($b);
            });

            // Join enabled timings with a comma and store it in the $scheduleByDay array
            $scheduleByDay[$day] = implode(',', $enabledTimings);
        }
    }

    // Assuming you have the doctor's ID stored in a session or passed with the form
    $doctorId = $_SESSION["clinic_doctorId"]; // Or wherever you're storing it

    // Update the doctor's schedule in the database
    $updateScheduleQuery = "UPDATE doctor_schedule SET 
                Mon = '{$scheduleByDay['Mon']}', 
                Tues = '{$scheduleByDay['Tues']}', 
                Wed = '{$scheduleByDay['Wed']}', 
                Thur = '{$scheduleByDay['Thur']}', 
                Fri = '{$scheduleByDay['Fri']}', 
                Sat = '{$scheduleByDay['Sat']}', 
                Sun = '{$scheduleByDay['Sun']}' 
                WHERE doctor_id = '$doctorId'";

    if ($conn->query($updateScheduleQuery) === TRUE) {
        echo json_encode(["status" => "Success", "message" => "Doctor schedule updated successfully.", "id" => "$doctorId"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error updating schedule: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
