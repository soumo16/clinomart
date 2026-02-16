<?php include_once("../../config.php");
session_start();
header('Content-Type: application/json'); // Set JSON response header

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $prev_date = $_POST['prev_date'];
    $prev_time = $_POST['prev_time'];
    $new_date = $_POST['new_date'];
    $new_time = $_POST['new_time'];
    $option = $_POST['option'];
    $doctor_id = $_POST['doctor_id'];
    $clinic_id = $_SESSION["clinic_userid"];

    $response = ["success" => false, "message" => "Something went wrong."];

    if ($option == "Same Day") {
        $query = "SELECT time_slots FROM doctor_scheduling WHERE doctor_id = $doctor_id AND schedule_date = '$prev_date' AND clinic_id = $clinic_id";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $time_slots = json_decode($row['time_slots'], true);

            // Replace old time with new time
            $index = array_search($prev_time, $time_slots);
            if ($index !== false) {
                $time_slots[$index] = $new_time;
            }

            $updated_slots = json_encode(array_values($time_slots));

            // Update the database
            $updateQuery = "UPDATE doctor_scheduling SET time_slots = '$updated_slots' WHERE doctor_id = $doctor_id AND schedule_date = '$prev_date' AND clinic_id = $clinic_id";
            if ($conn->query($updateQuery)) {
                $response = ["success" => true, "message" => "Slot successfully rescheduled to $new_time!"];
            } else {
                $response["message"] = "Error updating slot.";
            }
        } else {
            $response["message"] = "No schedule found.";
        }
    } else {
        // Remove slot from previous date
        $query = "SELECT time_slots FROM doctor_scheduling WHERE doctor_id = $doctor_id AND schedule_date = '$prev_date' AND clinic_id = $clinic_id";
        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $time_slots = json_decode($row['time_slots'], true);

            // Remove previous time slot
            $time_slots = array_filter($time_slots, function ($slot) use ($prev_time) {
                return $slot !== $prev_time;
            });

            if (empty($time_slots)) {
                // If no slots are left, delete the row
                $deleteQuery = "DELETE FROM doctor_scheduling WHERE doctor_id = $doctor_id AND schedule_date = '$prev_date' AND clinic_id = $clinic_id";
                $conn->query($deleteQuery);
            } else {
                $updated_slots = json_encode(array_values($time_slots));
                $updateQuery = "UPDATE doctor_scheduling SET time_slots = '$updated_slots' WHERE doctor_id = $doctor_id AND schedule_date = '$prev_date' AND clinic_id = $clinic_id";
                $conn->query($updateQuery);
            }
        }

        // Check if new date already has a schedule
        $newQuery = "SELECT time_slots FROM doctor_scheduling WHERE doctor_id = $doctor_id AND schedule_date = '$new_date' AND clinic_id = $clinic_id";
        $newResult = $conn->query($newQuery);

        if ($newResult->num_rows > 0) {
            // Update existing row
            $newRow = $newResult->fetch_assoc();
            $new_slots = json_decode($newRow['time_slots'], true);
            $new_slots[] = $new_time; // Add new time

            $updated_new_slots = json_encode(array_values($new_slots));
            $updateNewQuery = "UPDATE doctor_scheduling SET time_slots = '$updated_new_slots' WHERE doctor_id = $doctor_id AND schedule_date = '$new_date' AND clinic_id = $clinic_id";

            if ($conn->query($updateNewQuery)) {
                $response = ["success" => true, "message" => "Slot successfully rescheduled to $new_date at $new_time!"];
            } else {
                $response["message"] = "Error updating new date.";
            }
        } else {
            // Insert new row
            $new_slots_json = json_encode([$new_time]);
            $insertQuery = "INSERT INTO doctor_scheduling (doctor_id, schedule_date, time_slots, clinic_id) VALUES ($doctor_id, '$new_date', '$new_slots_json', $clinic_id)";

            if ($conn->query($insertQuery)) {
                $response = ["success" => true, "message" => "Slot successfully moved to $new_date at $new_time!"];
            } else {
                $response["message"] = "Error inserting new schedule.";
            }
        }
    }

    echo json_encode($response);
}
?>
