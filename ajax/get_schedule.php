<?php
session_start();
include '../config/config.php';

$doctor_id = $_SESSION['booking_doctor'];
$clinic_id = $_SESSION['booking_clinic'];
$week_start = isset($_GET['week_start']) ? $_GET['week_start'] : date('Y-m-d', strtotime('monday this week'));

// Calculate week dates (Monday to Sunday)
$week_dates = [];
for ($i = 0; $i < 7; $i++) {
    $date = date('Y-m-d', strtotime($week_start . " +$i days"));
    $week_dates[] = $date;
}

// Sanitize inputs
$doctor_id = intval($doctor_id);
$clinic_id = intval($clinic_id);
$week_start_date = $conn->real_escape_string($week_dates[0]);
$week_end_date = $conn->real_escape_string($week_dates[6]);

// Prepare schedule array
$schedules = [];

// Fetch doctor's blockTime and liveConsult
$doctor_query = "SELECT blockTime, liveConsult FROM doctors WHERE id = $doctor_id LIMIT 1";
$doctor_result = $conn->query($doctor_query);
$blockTime = null;
$liveConsult = null;
if ($doctor_result && $doctor_result->num_rows > 0) {
    $doctor_data = $doctor_result->fetch_assoc();
    $blockTime = $doctor_data['blockTime'];
    $liveConsult = $doctor_data['liveConsult'];
}

// Fetch schedules for this week
$schedule_query = "SELECT id AS schedule_id, schedule_date, time_slots, slots FROM doctor_scheduling 
                   WHERE doctor_id = $doctor_id 
                   AND clinic_id = $clinic_id 
                   AND schedule_date BETWEEN '$week_start_date' AND '$week_end_date'
                   ORDER BY schedule_date";

$schedule_result = $conn->query($schedule_query);

if ($schedule_result) {
    while ($row = $schedule_result->fetch_assoc()) {
        $schedule_id = $row['schedule_id'];
        $schedule_date = $row['schedule_date'];
        $time_slots = json_decode($row['time_slots'], true);

        $slots_per_time_slot = [];

        if (json_last_error() === JSON_ERROR_NONE && is_array($time_slots)) {
            foreach ($time_slots as $slot) {
                $original_slots = intval($row['slots']);

                // Find how many bookings already exist for this schedule_id + time_slot
                $booking_query = "SELECT COUNT(*) as booked_count FROM booking_table 
                                  WHERE schedule_id = $schedule_id 
                                  AND time_slot = '$slot' 
                                  AND status IN ('success', 'pending')";
                $booking_result = $conn->query($booking_query);

                $booked_count = 0;
                if ($booking_result) {
                    $booking_data = $booking_result->fetch_assoc();
                    $booked_count = intval($booking_data['booked_count']);
                }

                // Calculate available slots
                $available_slots = max($original_slots - $booked_count, 0);

                $slots_per_time_slot[] = [
                    'time' => $slot,
                    'slots' => $available_slots
                ];
            }
        }

        $schedules[$schedule_date] = [
            'slots_available' => intval($row['slots']),
            'time_slots' => $slots_per_time_slot
        ];
    }
    $schedule_result->free();
} else {
    error_log("Database query failed: " . $conn->error);
}

// Prepare final response
$response = [
    'week_dates' => $week_dates,
    'schedules' => $schedules,
    'blockTime' => $blockTime,
    'liveConsult' => $liveConsult
];

header('Content-Type: application/json');
echo json_encode($response);

// Close connection
$conn->close();
