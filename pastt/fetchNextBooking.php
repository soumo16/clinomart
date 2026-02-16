<?php
include_once("config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $direction = $_POST["direction"];
    $doctorId = $_POST["doctorId"];
    $currentDate = $_POST["currentDate"];

    // Create a DateTime object from the current date
    $startDate = new DateTime($currentDate);

    // Check the direction and modify the start date if necessary
    if ($direction === 'next') {
        $startDate->modify('+7 days');
    } elseif ($direction === 'prev') {
        $startDate->modify('-7 days');
    }

    $availableDates = [];
    $uniqueDates = [];
    $limit = 7; // Limit to 7 days

    // Loop through the next 7 days and fetch from respective month columns
    for ($i = 0; $i < $limit; $i++) {
        $year = $startDate->format('Y');
        $monthNumber = (int) $startDate->format('n') - 1; // 0-based index for month columns
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $currentMonthColumn = $months[$monthNumber];

        // Fetch the respective month data from the database
        $query = $conn->prepare("SELECT `$currentMonthColumn` FROM doctor_schedule WHERE doctor_id = ? AND year = ?");
        $query->bind_param('ii', $doctorId, $year);
        $query->execute();
        $result = $query->get_result();
        $row = $result->fetch_assoc();

        $monthData = $row[$currentMonthColumn] ?? '';
        if (!empty($monthData)) {
            // Decode the JSON data if stored as JSON in the month column
            $dates = json_decode($monthData, true);

            if (is_array($dates)) {
                foreach ($dates as $dateEntry) {
                    $date = $dateEntry['date'];
                    $dateTimestamp = strtotime($date);

                    // Only include dates after the current date, limit to 7 dates, and ensure uniqueness
                    if ($dateTimestamp >= strtotime($currentDate) && count($availableDates) < $limit) {
                        if (!in_array($date, $uniqueDates)) {
                            $dayOfWeek = date('D', $dateTimestamp);
                            $availableDates[] = [
                                'date' => $date,
                                'day' => $dayOfWeek,
                                'slot1' => $dateEntry['slot1'] ?? '',
                                'slot2' => $dateEntry['slot2'] ?? ''
                            ];
                            $uniqueDates[] = $date; // Track unique dates
                        }
                    }
                }
            }
        }

        // Move to the next day
        $startDate->modify('+1 day');
    }

    // Get the last date from available dates
    $lastDate = !empty($availableDates) ? end($availableDates)['date'] : null;

    // Format the last date if it exists
    if ($lastDate) {
        $lastDateObj = new DateTime($lastDate);
        $lastDateFormatted = $lastDateObj->format('Y-m-d');
    } else {
        $lastDateFormatted = null;
    }

    // Check if no dates are available and set noSlots message if empty
    if (empty($availableDates)) {
        echo json_encode(["status" => "success", "noSlots" => "No slots available"]);
    } else {
        // Return the dates and last date as a JSON response
        echo json_encode(["status" => "success", "dates" => $availableDates, "lastDate" => $lastDateFormatted, "startDate" => $startDate]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>