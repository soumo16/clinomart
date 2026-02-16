<?php
include_once("config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST["doctor_id"];
    $timing = $_POST["selectedTiming"];
    $selectedDate = $_POST["selectedDate"];

    // Create a DateTime object from the provided date
    $date = new DateTime($selectedDate);

    // Format the date to the desired format
    $formattedDate = $date->format('d M Y');
    // Fetch clinic ID based on doctor ID
    $query = "SELECT clinicId FROM doctor WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    $clinicId = $row['clinicId'];

    // Fetch the number of slots available for that clinic
    $querySlot = "SELECT slots FROM onboardings WHERE id = '$clinicId'";
    $resultSlot = mysqli_query($conn, $querySlot);
    $rowSlot = mysqli_fetch_assoc($resultSlot);
    $slot = $rowSlot['slots'];

    // Count the number of slots already booked for that doctor on the specific date and time
    $bookSlot = "SELECT COUNT(id) AS bookings FROM booking WHERE doctorId = '$id' AND bookingDate = '$formattedDate' AND bookingTime = '$timing'";
    $resultBooking = mysqli_query($conn, $bookSlot);
    $rowBooking = mysqli_fetch_assoc($resultBooking);
    $bookings = $rowBooking['bookings'];

    // Send the remaining slots in the response
    $dataToSend = array(
        'bookings' => $bookings,
        'slot' => $slot
    );
    echo json_encode($dataToSend);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>