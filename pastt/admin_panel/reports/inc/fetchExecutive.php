<?php
include_once("../../config/config.php");

$sql = "
    SELECT 
        u.sl_no AS id,       
        e.name
    FROM executive_table e
    INNER JOIN users u ON u.userid = e.id
    WHERE u.usertype = 'executive' AND u.status = 'active'
";

$result = $conn->query($sql);

$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
$conn->close();

echo json_encode($data);
?>
