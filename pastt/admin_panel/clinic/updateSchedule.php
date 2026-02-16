<?php
include_once("../config/config.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve the incoming JSON data
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['id']) || !isset($data['dates'])) {
        echo json_encode(["status" => "error", "message" => "Invalid data received"]);
        exit;
    }

    $doctorId = $data['id'];
    $datesArray = $data['dates'];

    // Array to store schedules by month
    $scheduleByMonth = [];

    // Loop through each entry in the dates array
    foreach ($datesArray as $entry) {
        $dateStr = $entry['date'] ?? null;
        $slot1 = $entry['slot1'] ?? '';
        $slot2 = $entry['slot2'] ?? '';

        if (!$dateStr || !$slot1 || !$slot2) {
            continue; // Skip if date or slots are missing
        }

        // Convert the date string to a DateTime object to extract the month
        $dateObj = DateTime::createFromFormat('j M Y', $dateStr);
        if ($dateObj) {
            $month = $dateObj->format('M'); // Get the month abbreviation (e.g., 'Nov')
        } else {
            continue; // Skip if date format is incorrect
        }

        // Prepare the slot data with slot1 and slot2 as separate fields
        $scheduleEntry = [
            'date' => $dateStr,
            'slot1' => $slot1,
            'slot2' => $slot2
        ];

        // Add the formatted entry to the schedule for the corresponding month
        if (isset($scheduleByMonth[$month])) {
            // Check if the date already exists in the schedule for that month
            $existing = false;
            foreach ($scheduleByMonth[$month] as $existingEntry) {
                if ($existingEntry['date'] === $dateStr) {
                    // Merge the slots for the existing date
                    $existingEntry['slot1'] = array_merge([$existingEntry['slot1']], [$slot1]);
                    $existingEntry['slot2'] = array_merge([$existingEntry['slot2']], [$slot2]);
                    $existing = true;
                    break;
                }
            }

            if (!$existing) {
                $scheduleByMonth[$month][] = $scheduleEntry;
            }
        } else {
            $scheduleByMonth[$month] = [$scheduleEntry];
        }
    }

    // Update the database for each month
    foreach ($scheduleByMonth as $month => $entries) {
        // Encode the schedule for the month in JSON format
        $finalSchedule = json_encode($entries);

        // Fetch existing schedule for the given doctor and month
        $query = "SELECT $month FROM doctor_schedule WHERE doctor_id = '$doctorId'";
        $result = $conn->query($query);

        if ($result) {
            $existingSchedule = $result->fetch_assoc()[$month] ?? '';

            // Merge with existing schedule if not empty
            if (!empty($existingSchedule)) {
                // Decode the existing schedule and merge it with the new one
                $existingScheduleArray = json_decode($existingSchedule, true);
                $mergedSchedule = array_merge($existingScheduleArray, $entries);
                $finalSchedule = json_encode($mergedSchedule);
            }

            // Update the doctor's schedule for the specific month
            $updateQuery = "UPDATE doctor_schedule SET $month = ? WHERE doctor_id = ?";
            $stmt = $conn->prepare($updateQuery);
            $stmt->bind_param("si", $finalSchedule, $doctorId);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                echo json_encode(["status" => "success", "message" => "Schedule updated for $month", "month" => $month]);
            } else {
                echo json_encode(["status" => "error", "message" => "Failed to update schedule for $month"]);
            }
            $stmt->close();
        } else {
            echo json_encode(["status" => "error", "message" => "Error fetching existing schedule for $month"]);
        }
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
