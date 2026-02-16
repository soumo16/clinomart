<?php
include_once ("../config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctorId = $_POST['id']; // Fetch doctorId from the request
    $year = $_POST['year']; // Fetch the year from the request
    $month = $_POST['month']; // Fetch the month from the request

    // Map the month number to the respective column in the database
    $monthColumns = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug',
        9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dece'
    ];

    $monthColumn = $monthColumns[(int)$month]; // Get the correct column based on the month

    // SQL query to fetch the booked dates from the corresponding month column
    $sql = "SELECT $monthColumn FROM doctor_schedule WHERE doctor_id = ? AND year = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $doctorId, $year); // Bind doctorId and year
    $stmt->execute();
    $result = $stmt->get_result();

    $bookedDates = [];

    // Extract the booked dates from the JSON string in the month column
    if ($row = $result->fetch_assoc()) {
        $monthData = $row[$monthColumn];
        
        if ($monthData) {
            $bookedDates = json_decode($monthData, true); // Decode the JSON data
        }
    }

    // Return the booked dates as JSON
    echo json_encode(['bookedDates' => $bookedDates]);
} else {
    // Handle invalid request method
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
