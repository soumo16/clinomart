<?php
session_start();
include_once("../../config/config.php");

include_once("../../sessionValidation.php");

// Check if order column exists, if not add it
$checkColumn = "SHOW COLUMNS FROM doctors LIKE 'doctor_order'";
$columnResult = mysqli_query($conn, $checkColumn);

if (mysqli_num_rows($columnResult) == 0) {
    $addColumn = "ALTER TABLE doctors ADD COLUMN doctor_order INT DEFAULT 0 AFTER id";
    mysqli_query($conn, $addColumn);

    // Initialize order values based on existing id order
    $initOrder = "UPDATE doctors SET doctor_order = id ORDER BY id";
    mysqli_query($conn, $initOrder);
}

$response = ['status' => 'error', 'message' => 'Invalid request'];

if (isset($_POST['action']) && isset($_POST['doctor_id'])) {
    $action = $_POST['action'];
    $doctor_id = intval($_POST['doctor_id']);

    if ($action == 'move_up') {
        // Get current order of this doctor
        $getOrder = "SELECT doctor_order FROM doctors WHERE id = $doctor_id";
        $result = mysqli_query($conn, $getOrder);
        $row = mysqli_fetch_assoc($result);
        $currentOrder = $row['doctor_order'];

        // Get the doctor above (with lower order, higher priority)
        $getAbove = "SELECT id, doctor_order FROM doctors WHERE doctor_order < $currentOrder ORDER BY doctor_order DESC LIMIT 1";
        $resultAbove = mysqli_query($conn, $getAbove);

        if ($rowAbove = mysqli_fetch_assoc($resultAbove)) {
            // Swap orders
            $updateCurrent = "UPDATE doctors SET doctor_order = " . $rowAbove['doctor_order'] . " WHERE id = $doctor_id";
            $updateAbove = "UPDATE doctors SET doctor_order = $currentOrder WHERE id = " . $rowAbove['id'];

            if (mysqli_query($conn, $updateCurrent) && mysqli_query($conn, $updateAbove)) {
                $response = ['status' => 'success', 'message' => 'Order updated successfully'];
            } else {
                $response = ['status' => 'error', 'message' => 'Failed to update order'];
            }
        } else {
            $response = ['status' => 'error', 'message' => 'Already at top'];
        }
    } elseif ($action == 'move_down') {
        // Get current order of this doctor
        $getOrder = "SELECT doctor_order FROM doctors WHERE id = $doctor_id";
        $result = mysqli_query($conn, $getOrder);
        $row = mysqli_fetch_assoc($result);
        $currentOrder = $row['doctor_order'];

        // Get the doctor below (with higher order, lower priority)
        $getBelow = "SELECT id, doctor_order FROM doctors WHERE doctor_order > $currentOrder ORDER BY doctor_order ASC LIMIT 1";
        $resultBelow = mysqli_query($conn, $getBelow);

        if ($rowBelow = mysqli_fetch_assoc($resultBelow)) {
            // Swap orders
            $updateCurrent = "UPDATE doctors SET doctor_order = " . $rowBelow['doctor_order'] . " WHERE id = $doctor_id";
            $updateBelow = "UPDATE doctors SET doctor_order = $currentOrder WHERE id = " . $rowBelow['id'];

            if (mysqli_query($conn, $updateCurrent) && mysqli_query($conn, $updateBelow)) {
                $response = ['status' => 'success', 'message' => 'Order updated successfully'];
            } else {
                $response = ['status' => 'error', 'message' => 'Failed to update order'];
            }
        } else {
            $response = ['status' => 'error', 'message' => 'Already at bottom'];
        }
    }
}

echo json_encode($response);
