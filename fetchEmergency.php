<?php
include_once("config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $day = $_POST["day"];
    $doctorId = $_POST["doctorId"];

    // Validate and sanitize inputs
    $day = htmlspecialchars($day);
    $doctorId = htmlspecialchars($doctorId);

    // Map day names to column names
    $dayToColumnMap = [
        'Monday' => 'Mon',
        'Tuesday' => 'Tues',
        'Wednesday' => 'Wed',
        'Thursday' => 'Thur',
        'Friday' => 'Fri',
        'Saturday' => 'Sat',
        'Sunday' => 'Sun'
    ];

    // Check if the provided day is valid
    if (!array_key_exists($day, $dayToColumnMap)) {
        echo json_encode(["status" => "error", "message" => "Invalid day"]);
        exit;
    }

    // Map the day to the corresponding column name
    $columnName = $dayToColumnMap[$day];

    // Prepare the query to fetch the slot timings for the specified day
    $querySlot = "SELECT $columnName AS timings FROM doctor_schedule WHERE doctor_id = '$doctorId' AND status = 'active'";
    $resultSlot = mysqli_query($conn, $querySlot);

    if ($resultSlot) {
        $rowSlot = mysqli_fetch_assoc($resultSlot);
        $timings = $rowSlot['timings'];
        
        // Prepare the data to send as JSON
        $dataToSend = array(
            'available' => $timings
        );
        echo json_encode($dataToSend);
    } else {
        echo json_encode(["status" => "error", "message" => "Query failed"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
