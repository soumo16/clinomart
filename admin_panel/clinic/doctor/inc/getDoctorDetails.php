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

    $id = $conn->real_escape_string($_POST["id"]);
    $query = "SELECT * FROM doctor WHERE (id LIKE '{$id}%') AND status = 'active'";
    if ($result = $conn->query($query)) {
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $doc_name = htmlspecialchars($row['name']);
                $address = htmlspecialchars($row['address']);
                $mobile = htmlspecialchars($row['mobile']);
                $image = htmlspecialchars($row['image']);
                $regId = htmlspecialchars($row['regId']);
                $qualification = htmlspecialchars($row['qualification']);
                $speciality = htmlspecialchars($row['speciality']);

                $profileView = '
                <div class="profile-view row">
                    <div class="profile-image col-lg-4 col-md-4 col-sm-12">
                        <img src="inc/' . $image . '" alt="Doctor Image" class="img-fluid rounded-circle" />
                    </div>
                    <div class="profile-details col-lg-8 col-md-8 col-sm-12">
                        <h3>' . $doc_name . '</h3>
                        <p><strong>Address:</strong> ' . $address . '</p>
                        <p><strong>Mobile:</strong> ' . $mobile . '</p>
                        <p><strong>Qualification:</strong> ' . $qualification . '</p>
                        <p><strong>RegId:</strong> ' . $regId . '</p>
                        <p><strong>Speciality:</strong> ' . $speciality . '</p>
                    </div>
                </div>';
            }
            $response = ["status" => "success", "html" => $profileView];
        } else {
            $response = ["status" => "success", "html" => "<h3 class='text-center text-danger'>No doctors found.</h3>"];
        }
        $result->free();
    } else {
        $response = ["status" => "error", "message" => "Error: " . htmlspecialchars($conn->error)];
    }
    $conn->close();
} else {
    $response = ["status" => "error", "message" => "Invalid request"];
}

echo json_encode($response);
?>
