<?php
include_once ("../../config.php");

header('Content-Type: application/json');

$response = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($conn)) {
        $response = ["status" => "error", "message" => "Database connection failed."];
        echo json_encode($response);
        exit();
    }

    $name = $conn->real_escape_string($_POST["name"]);
    $query = "
        SELECT * 
        FROM doctor 
        WHERE (
            name LIKE '{$name}%' 
            OR name LIKE 'Dr {$name}%' 
            OR mobile LIKE '{$name}%' 
            OR address LIKE '{$name}%' 
            OR regId LIKE '{$name}%'
        ) 
        AND status = 'active'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'regId' => $row['regId'],
                'mobile' => $row['mobile'],
                'speciality' => $row['speciality']
            ];
        }
        $response = [
            'status' => 'success',
            'data' => $data
        ];
    } else {
        $response = [
            'status' => 'error',
            'message' => 'No doctors found.'
        ];
    }

    $conn->close();
} else {
    $response = ["status" => "error", "message" => "Invalid request"];
}

echo json_encode($response);
?>
