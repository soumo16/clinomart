<?php
include '../config/config.php';

$mobile = $_POST['mobile'];
$email  = $_POST['email'];

// Query to check if mobile OR email exists
$query = "SELECT phone FROM patients WHERE phone = '$mobile' AND email = '$email'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    echo 'exists';
} else {
    echo 'not_exists';
}
?>
