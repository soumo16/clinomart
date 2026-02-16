<?php
include_once("../../config/config.php");

header('Content-Type: application/json');

$response = [
    'exists'  => false,
    'message' => '',
    'rows'    => []
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $field = $_POST['field'] ?? '';
    $value = $_POST['value'] ?? '';
    $id    = isset($_POST['id']) ? (int)$_POST['id'] : 0; // CURRENT RECORD ID

    if (empty($field) || empty($value)) {
        echo json_encode($response);
        exit;
    }

    /* MAP FIELD TO COLUMN */
    switch ($field) {
        case 'phone-number':
            $column = 'phoneNumber';
            break;

        case 'reg-number':
            $column = 'regNumber';
            break;

        case 'whatsapp-number':
            $column = 'whatsappNumber';
            break;

        default:
            echo json_encode($response);
            exit;
    }

    $value = mysqli_real_escape_string($conn, $value);

    /* =========================
       DUPLICATE CHECK QUERY
       (IGNORE CURRENT ID)
    ========================= */
    $query = "
        SELECT 
            id,
            doctorCode,
            CONCAT(firstName, ' ', lastName) AS name,
            gender,
            doctorImg
        FROM doctors
        WHERE $column = '$value'
        AND id != $id
    ";

    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        $response['rows'][] = $row;
    }

    if (!empty($response['rows'])) {
        $response['exists'] = true;
        $response['message'] =
            ucfirst(str_replace('-', ' ', $field)) . " already exists.";
    }

    echo json_encode($response);
}
