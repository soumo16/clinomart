<?php
include_once("../../config/config.php");

function generatePatientId($conn)
{
    $unique = false;
    $patientId = '';

    while (!$unique) {
        $patientId = 'CM' . str_pad(rand(0, 9999999), 7, '0', STR_PAD_LEFT);
        $query = "SELECT 1 FROM patients WHERE patient_id = '$patientId'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 0) {
            $unique = true;
        }
    }

    return $patientId;
}

// Get POST data (sanitize as needed)
$editPatientId = $_POST['patient_id'] ?? null;
$fname = $_POST['fname'] ?? '';
$lname = $_POST['lname'] ?? '';
$email = $_POST['email'] ?? 'NA';
$phone = $_POST['phone'] ?? '';
$dob = $_POST['dob'] ?? null;
$blood_group = $_POST['blood_group'] ?? null;
$address = $_POST['address'] ?? null;
$city = $_POST['city'] ?? null;
$state = $_POST['state'] ?? null;
$zipcode = $_POST['zipcode'] ?? null;

// Get booking related data
$time_slot = $_POST['time_slot'] ?? null;
$slot_no = $_POST['slot_no'] ?? null;
$is_vip = $_POST['is_vip'] ?? 0; // default to 0 if not provided
$booking_table = $is_vip == 1 ? 'emergency_booking_table' : 'booking_table';
$schedule_id = $_POST['schedule_id'] ?? null;
$schedule_date = $_POST['schedule_date'] ?? null;
$checkout = $_POST['checkout'] ?? false;

if (!$fname || !$lname || !$phone) {
    echo json_encode(['status' => 'error', 'message' => 'First name, last name, and phone are required']);
    exit;
}

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Handle patient creation/update
    if ($editPatientId) {
        // Check if patient exists
        $check = mysqli_query($conn, "SELECT * FROM patients WHERE id = '" . mysqli_real_escape_string($conn, $editPatientId) . "'");
        if (mysqli_num_rows($check) > 0) {
            // Update existing patient
            $updateSql = "UPDATE patients SET 
                fname='" . mysqli_real_escape_string($conn, $fname) . "',
                lname='" . mysqli_real_escape_string($conn, $lname) . "',
                email='" . mysqli_real_escape_string($conn, $email) . "',
                phone='" . mysqli_real_escape_string($conn, $phone) . "',
                dob=" . ($dob ? "'" . mysqli_real_escape_string($conn, $dob) . "'" : "NULL") . ",
                blood_group='" . mysqli_real_escape_string($conn, $blood_group) . "',
                address='" . mysqli_real_escape_string($conn, $address) . "',
                city='" . mysqli_real_escape_string($conn, $city) . "',
                state='" . mysqli_real_escape_string($conn, $state) . "',
                zipcode='" . mysqli_real_escape_string($conn, $zipcode) . "'
                WHERE id='" . mysqli_real_escape_string($conn, $editPatientId) . "'";

            if (!mysqli_query($conn, $updateSql)) {
                throw new Exception('Failed to update patient');
            }
            $patientId = $editPatientId;
        } else {
            // Patient ID not found, treat as new
            $editPatientId = null;
        }
    }

    if (!$editPatientId) {
        // New patient flow
        $patientId = generatePatientId($conn);
        $insertSql = "INSERT INTO patients (patient_id, fname, lname, email, phone, dob, blood_group, address, city, state, zipcode, status, date_created) VALUES (
            '" . mysqli_real_escape_string($conn, $patientId) . "',
            '" . mysqli_real_escape_string($conn, $fname) . "',
            '" . mysqli_real_escape_string($conn, $lname) . "',
            '" . mysqli_real_escape_string($conn, $email) . "',
            '" . mysqli_real_escape_string($conn, $phone) . "',
            " . ($dob ? "'" . mysqli_real_escape_string($conn, $dob) . "'" : "NULL") . ",
            '" . mysqli_real_escape_string($conn, $blood_group) . "',
            '" . mysqli_real_escape_string($conn, $address) . "',
            '" . mysqli_real_escape_string($conn, $city) . "',
            '" . mysqli_real_escape_string($conn, $state) . "',
            '" . mysqli_real_escape_string($conn, $zipcode) . "',
            'active',
            CURDATE()
        )";

        if (!mysqli_query($conn, $insertSql)) {
            throw new Exception('Failed to add new patient');
        }
        $patientId = mysqli_insert_id($conn);
    }

    // Now handle the booking
    if (!$schedule_id || !$schedule_date || !$time_slot) {
        throw new Exception('Missing booking information');
    }

    // Get doctor_id and clinic_id from doctor_scheduling table
    $scheduleQuery = "SELECT doctor_id, clinic_id FROM doctor_scheduling WHERE id = " . intval($schedule_id);
    $scheduleResult = $conn->query($scheduleQuery);

    if (!$scheduleResult || $scheduleResult->num_rows == 0) {
        throw new Exception('Schedule not found');
    }

    $scheduleData = $scheduleResult->fetch_assoc();
    $doctor_id = $scheduleData['doctor_id'];
    $clinic_id = $scheduleData['clinic_id'];

    // Get fees based on whether it's VIP or not
    $feesField = 'fees';
    $clinicQuery = "SELECT $feesField FROM clinic_mapping 
                   WHERE clinic_id = $clinic_id AND doctor_id = $doctor_id LIMIT 1";
    $clinicResult = $conn->query($clinicQuery);

    if (!$clinicResult || $clinicResult->num_rows == 0) {
        throw new Exception('Clinic fees not found.');
    }

    $clinicData = $clinicResult->fetch_assoc();
    $total_fee = floatval($clinicData[$feesField]);

    if (empty($total_fee)) {
        throw new Exception('Clinic fees are not set.');
    }

    // Generate booking number (check for existing ones)

    $booking_no = '';
    do {
        $booking_no = '#CM' . str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT);
        $check_query = "SELECT COUNT(*) as count FROM `$booking_table` WHERE booking_no = '$booking_no'";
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
       $insert_query = "INSERT INTO `$booking_table` (
    doctor_id, clinic_id, patient_id, schedule_id, schedule_date, 
    time_slot, booking_no, booking_date, booking_time, 
    total_fee, paid_amount, due_amount, payment_method, status, date_created
) VALUES (
    $doctor_id, $clinic_id, $patientId, $schedule_id, '$schedule_date', 
    '$time_slot', '$booking_no', CURDATE(), CURTIME(), 
    $total_fee, $paid_amount, $due_amount, NULL, 'success', '$date_created'
)";

        if (!$conn->query($insert_query)) {
            throw new Exception('Failed to confirm the booking.');
        }
        // Generate transaction ID
        $transaction_id = 'CM' . rand(1000000000, 9999999999);

        // Payment method is direct
        $payment_method = 'direct';
        $payment_status = 'success';
        $response_data = 'Direct payment recorded';
        $amount = 50.00; // Fixed amount
        $total_amount = $total_fee; // From earlier logic

        $date_created_only = date('Y-m-d');
        $time_created_only = date('H:i:s');

        // Insert into payment_table
        $paymentInsertQuery = "INSERT INTO payment_table (
    booking_no, transaction_id, patient_id, name, phone, amount, total_amount, 
    payment_status, payment_method, response_data, date_created, time_created
) VALUES (
    '$booking_no', '$transaction_id', $patientId, 
    '" . mysqli_real_escape_string($conn, $fname . ' ' . $lname) . "', 
    '" . mysqli_real_escape_string($conn, $phone) . "', 
    $amount, $total_amount, 
    '$payment_status', '$payment_method', '$response_data', 
    '$date_created_only', '$time_created_only'
)";

        if (!mysqli_query($conn, $paymentInsertQuery)) {
            throw new Exception('Failed to log payment information.');
        }



        // Commit transaction
        mysqli_commit($conn);

        echo json_encode([
            'status' => 'success',
            'message' => 'Slot successfully booked.',
            'booking_no' => $booking_no,
            'patient_id' => $patientId
        ]);
    } else {
        // Just validation, no actual booking
        mysqli_commit($conn);
        echo json_encode([
            'status' => 'success',
            'message' => 'Slot booking possible.',
            'patient_id' => $patientId
        ]);
    }
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
