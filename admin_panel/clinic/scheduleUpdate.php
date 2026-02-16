<?php
// Assume you have already connected to the database
$id = $_POST['id'];  // Doctor or user ID to fetch data

$query = "SELECT * FROM doctor_schedule WHERE doctor_id = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Return the response as JSON with both booked dates and time slots
echo json_encode($data);
?>