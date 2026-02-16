<?php
include_once("../../config/config.php");

$search = $_GET['search'] ?? '';
$id     = $_GET['id'] ?? '';

$sql = "SELECT id, name FROM speciality WHERE status='active'";

if ($id !== '') {
    $sql .= " AND id = '" . intval($id) . "'";
} elseif ($search !== '') {
    $sql .= " AND name LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
}

$sql .= " ORDER BY name ASC";

$result = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
