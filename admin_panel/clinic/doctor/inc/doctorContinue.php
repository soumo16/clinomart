<?php
session_start();
include_once("../../config.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $doctor_id = $_POST['doctor_id'];
    $clinic_id = $_SESSION["clinic_userid"];;

    // Update the clinic_mapping table
    $query = "UPDATE clinic_mapping SET 
                discontinuestatus = 'N', 
                userType = NULL, 
                discontinuetype = NULL, 
                discontinueremarks = NULL, 
                disconby = NULL, 
                disconddate = NULL 
              WHERE doctor_id = ? AND clinic_id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $doctor_id, $clinic_id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }

    $stmt->close();
    $conn->close();
}
