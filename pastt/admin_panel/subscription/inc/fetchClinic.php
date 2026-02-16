<?php
include_once("../../config/config.php");

// Fetch data from the 'products' table
$sql = "SELECT id, name FROM onboardings WHERE boardType = 'clinic'";
$result = $conn->query($sql);

// Close the MySQL connection
$conn->close();

// Prepare data for JSON response
$data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Extracting only "stockId" and "productName" fields
        $data[] = [
            'id' => $row['id'],
            'name' => $row['name']
        ];
    }
}

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>