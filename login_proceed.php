<?php
session_start();

// Here you would validate the OTP sent by the user.
// For simplicity, we'll assume the OTP is always correct.

$_SESSION['login'] = true; // Set session login to true

header('Location: index.php'); // Redirect to index.php
exit();
?>
