<?php
include_once ("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $conn->real_escape_string($_POST["id"]);
    
    // Retrieve doctorCount for the given id
    $sql = "SELECT doctorCount FROM onboardings WHERE id = '$id'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $doctorCount = $row['doctorCount'];
        // Count the number of names in the doctor table matching the same id
        $countSql = "SELECT COUNT(*) as nameCount FROM doctor WHERE clinicId = '$id'";
        $countResult = $conn->query($countSql);
        if ($countResult && $countResult->num_rows > 0) {
            $countRow = $countResult->fetch_assoc();
            $nameCount = $countRow['nameCount'];
            if ($nameCount >= $doctorCount) {
                echo json_encode(["status" => "reached", "message" => "Limit reached"]);
            } else {
                echo json_encode(["status" => "success", "message" => "OK"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Error retrieving name count: " . $conn->error]);
        }
    } else {
        echo json_encode(["status" => "success", "message" => "Error retrieving doctor count: " . $conn->error]);
    }

    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}
?>
