<?php
include '../config/config.php';

// Fetch POST data
$categories = $_POST['categories'] ?? [];
$searchTerm = $_POST['search'] ?? '';
$area = $_POST['area'] ?? '';

// Validate the data
if (empty($categories)) {
    echo json_encode(['status' => 'error', 'message' => 'No categories selected.']);
    exit;
}

// Convert categories array into a comma-separated string for SQL IN clause
$categoryList = "'" . implode("','", array_map(function ($category) use ($conn) {
    return mysqli_real_escape_string($conn, $category);
}, $categories)) . "'";

// Build the query
$query = "
    SELECT * 
    FROM onboardings 
    WHERE area = '$area'
      AND status = 'active'
      AND category IN ($categoryList)
";

if (!empty($searchTerm)) {
    $searchTerm = mysqli_real_escape_string($conn, $searchTerm);
    $query .= " AND (name LIKE '%$searchTerm%' OR address LIKE '%$searchTerm%')";
}

// Execute the query
$result = mysqli_query($conn, $query);

$response = []; // Array to store results

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $response[] = [
            'name' => $row['name'],
            'address' => $row['address'],
            'category' => $row['category']
        ];
    }
    echo json_encode(['status' => 'success', 'data' => $response]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No clinics found matching your criteria.']);
}

// Close the connection
mysqli_close($conn);
