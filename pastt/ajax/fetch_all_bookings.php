<?php

include_once('../config/config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $conn->real_escape_string($_POST["patient_id"]);
    
    // Using JOIN to get data from both tables
    $result = $conn->query("
        SELECT 
            b.booking_no, 
            
            b.patient_id,
            b.schedule_date,
            b.booking_time,
            p.transaction_id,
            d.firstName,
            d.lastName,
            b.total_fee,
            b.status,
            c.clinic_name AS clinicName 
        FROM 
            booking_table b
        LEFT JOIN 
            payment_table p ON b.booking_no = p.booking_no
        LEFT JOIN 
            doctors d ON d.id = b.doctor_id
        LEFT JOIN 
            clinics c ON c.id = b.clinic_id
        WHERE 
            b.patient_id = '$id'
    ");

    if ($result) {
        $data = array();
        while ($row = $result->fetch_assoc()) {
            // Combine first and last name for easier display
            $row['doctor_name'] = $row['firstName'] . ' ' . $row['lastName'];
            $data[] = $row;
        }
        
        // Return the fetched data
        echo json_encode([
            "status" => "success", 
            "data" => $data,
            "message" => "Data retrieved successfully"
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error fetching data: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}