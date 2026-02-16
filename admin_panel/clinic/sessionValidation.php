<?php
// session_start(); // Ensure session is started
$url = $_SESSION["base_url"] . 'clinic/signout.php';  // Redirecting to signout.php dynamically


// Check if username is set and user type is 'doctor'
if (isset($_SESSION['username']) && $_SESSION['usertype'] == 'doctor') {
    // Assuming you have a database connection in $conn
    $doctorId = $_SESSION['doctorId'];  // Get doctorId from session

    // Query to fetch doctor details based on doctorId
    $sqlqry_user = "SELECT * FROM doctors WHERE id = '$doctorId' AND doctorStatus = 'active'";

    $result_user = $conn->query($sqlqry_user);

    if ($result_user->num_rows == 1) {
        $row_user = $result_user->fetch_assoc();
        $row_user['usertype'] = 'doctor';
        // Now $row_user contains all the doctor details
    } else {
        // If no matching record is found, redirect to signout
        header("Location: $url");
        exit;
    }
} else if (isset($_SESSION['username']) && $_SESSION['usertype'] == 'clinic') {
    // Assuming you have a database connection in $conn
    $doctorId = $_SESSION['doctorId'];  // Get doctorId from session

    // Query to fetch doctor details based on doctorId
    $sqlqry_user = "SELECT * FROM clinics WHERE id = '$doctorId' AND clinic_status = 'active'";

    $result_user = $conn->query($sqlqry_user);

    if ($result_user->num_rows == 1) {
        $row_user = $result_user->fetch_assoc();
        $row_user['usertype'] = 'clinic';
        $row_user['loginTimes'] =  $row_user['login_times'];
        // Now $row_user contains all the doctor details
    } else {
        // If no matching record is found, redirect to signout
        header("Location: $url");
        exit;
    }
} else {
    // Redirect to signout if session is invalid or user type is not doctor
    header("Location: $url");
    exit;
}
