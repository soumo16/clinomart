<?php
include_once ("../../config/config.php");

$response = ['exists' => false, 'message' => '', 'rows' => []];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $field = $_POST['field'];
    $value = $_POST['value'];

    // Map field names to database columns
    $column = ($field === 'phone-number') ? 'phoneNumber' : 'regNumber';

    // Query to check for duplicates and fetch all matching records
    $query = "SELECT doctorCode, CONCAT(firstName, ' ', lastName) AS name, gender, doctorImg FROM doctors WHERE $column = '$value'";

    
    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        $response['rows'][] = $row;
    }

    if (!empty($response['rows'])) {
        $response['exists'] = true;
        $response['message'] = ucfirst(str_replace("-", " ", $field)) . " already exists.";
    }

    echo json_encode($response);
}
?>
