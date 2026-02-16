<?php
session_start();
include '../config/config.php';

$doctor_id = intval($_SESSION['booking_doctor']);
$clinic_id = intval($_SESSION['booking_clinic']);
$p_id = intval($_SESSION['p_id']);

$date = isset($_POST['date']) ? $_POST['date'] : '';
$time = isset($_POST['time']) ? $_POST['time'] : '';
$checkout = isset($_POST['checkout']) ? $_POST['checkout'] : false;
if (empty($date) || empty($time)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data provided.']);
    exit;
}

if ($checkout == false) {
    $check_booking_query = "SELECT booking_no FROM booking_table 
                            WHERE doctor_id = $doctor_id 
                            AND clinic_id = $clinic_id 
                            AND patient_id = $p_id 
                            AND schedule_date = '$date' 
                            AND time_slot = '$time' 
                            AND status IN ('pending')"; // Adjusted to check both pending and success status

    $check_booking_result = $conn->query($check_booking_query);
    $check_booking_data = $check_booking_result->fetch_assoc();

    if ($check_booking_data) {
        $_SESSION['booking_no'] = $check_booking_data['booking_no'];
        echo json_encode([
            'status' => 'error',
            'message' => 'You already have a booking for this time slot.',
            'booking_no' => $check_booking_data['booking_no']
        ]);
        exit;
    }
}


// Fetch doctor's blockTime
$doctor_query = "SELECT blockTime FROM doctors WHERE id = $doctor_id LIMIT 1";
$doctor_result = $conn->query($doctor_query);

if (!$doctor_result || $doctor_result->num_rows == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Doctor not found.']);
    exit;
}
$doctor_data = $doctor_result->fetch_assoc();
$blockTime = intval($doctor_data['blockTime']); // minutes

// Find schedule_id and time_slots
$schedule_query = "SELECT id AS schedule_id, time_slots, slots FROM doctor_scheduling 
                   WHERE doctor_id = $doctor_id 
                   AND clinic_id = $clinic_id 
                   AND schedule_date = '$date'
                   LIMIT 1";
$schedule_result = $conn->query($schedule_query);

if (!$schedule_result || $schedule_result->num_rows == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Schedule not found.']);
    exit;
}

$schedule = $schedule_result->fetch_assoc();
$schedule_id = intval($schedule['schedule_id']);
$time_slots = json_decode($schedule['time_slots'], true);
$original_slots = intval($schedule['slots']);

// Check if selected time exists in schedule
if (!in_array($time, $time_slots)) {
    echo json_encode(['status' => 'error', 'message' => 'Selected time slot is invalid.']);
    exit;
}

// How many bookings already done for this slot?
$booking_query = "SELECT COUNT(*) as booked_count FROM booking_table 
                  WHERE schedule_id = $schedule_id 
                  AND time_slot = '$time' 
                  AND status IN ('success', 'pending')";
$booking_result = $conn->query($booking_query);
$booking_data = $booking_result->fetch_assoc();
$booked_count = intval($booking_data['booked_count']);

// Calculate available slots
$available_slots = max($original_slots - $booked_count, 0);

if ($available_slots <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'No slots available.']);
    exit;
}

// BlockTime Check
date_default_timezone_set('Asia/Kolkata');
$now = new DateTime();
$slot_time = new DateTime($date . ' ' . $time);

// Find difference in minutes
$diff_minutes = ($slot_time->getTimestamp() - $now->getTimestamp()) / 60;

if ($diff_minutes < $blockTime) {
    echo json_encode(['status' => 'error', 'message' => 'Booking not allowed. Block time restriction.']);
    exit;
}

// Fetch clinic fees
$clinic_query = "SELECT fees FROM clinic_mapping WHERE clinic_id = $clinic_id AND doctor_id = $doctor_id  LIMIT 1";
$clinic_result = $conn->query($clinic_query);

if (!$clinic_result || $clinic_result->num_rows == 0) {
    echo json_encode(['status' => 'error', 'message' => 'Clinic fees not found.']);
    exit;
}

$clinic_data = $clinic_result->fetch_assoc();
$total_fee = floatval($clinic_data['fees']);

if (empty($total_fee)) {
    echo json_encode(['status' => 'error', 'message' => 'Clinic fees are not set.']);
    exit;
}

// Generate booking number (check for existing ones)
$booking_no = '';
do {
    $booking_no = '#CM' . str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT);
    $check_query = "SELECT COUNT(*) as count FROM booking_table WHERE booking_no = '$booking_no'";
    $check_result = $conn->query($check_query);
    $check_data = $check_result->fetch_assoc();
} while ($check_data['count'] > 0); // Ensure the booking number is unique

// Calculate due amount
$paid_amount = 0.00;
$due_amount = $total_fee - $paid_amount;

// Get current date and time
$date_created = (new DateTime())->format('Y-m-d H:i:s');
if ($checkout == false) {
    // Insert booking into booking_table
    $insert_query = "INSERT INTO booking_table (doctor_id, clinic_id, patient_id, schedule_id, schedule_date, time_slot, booking_no, booking_date, booking_time, total_fee, paid_amount, due_amount, payment_method, status, date_created)
                 VALUES ($doctor_id, $clinic_id, $p_id, $schedule_id, '$date', '$time', '$booking_no', CURDATE(), CURTIME(), $total_fee, $paid_amount, $due_amount, NULL, 'pending', '$date_created')";

    if ($conn->query($insert_query)) {
        // Set the session variable for booking number
        $_SESSION['booking_no'] = $booking_no;
        echo json_encode(['status' => 'success', 'message' => 'Slot successfully booked.', 'booking_no' => $booking_no]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to confirm the booking.']);
    }
    
}else{
    echo json_encode(['status' => 'success', 'message' => 'Slot booking possible.']);
}

$conn->close();
