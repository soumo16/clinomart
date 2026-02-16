<?php
// session_start();

if (!isset($_SESSION['inv_username']) && !isset($_SESSION['inv_userid']) && $_SESSION["inv_login"] && $_SESSION["inv_useraccess"] !== true) {
    header("location:dashboard.php");
    exit;
}

ob_start();

// Validate session details from the database
$sqlqry_user = "SELECT * FROM users WHERE sl_no='" . $_SESSION['inv_userid'] . "' AND username='" . $_SESSION['inv_username'] . "' AND status='active'";

$result_user = $conn->query($sqlqry_user);
if ($result_user->num_rows == 1) {
    $row_user = $result_user->fetch_assoc();
} else {
    // If session is invalid or user is not found, redirect to sign out page
    // Use session base_url for dynamic redirection
    $url = $_SESSION["base_url"] . 'signout.php';  // Redirecting to signout.php dynamically
  
    header("Location: $url");
    exit;
}

// Continue with the rest of the page logic...
?>
