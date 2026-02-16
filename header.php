<?php session_start();
include 'config/config.php';


// Check if the user is logged in
$is_logged_in = isset($_SESSION['login']) && $_SESSION['login'] === true;

// Initialize variables with default values
$user_id = $is_logged_in ? $_SESSION['user_id'] : null;
$usercontent = $is_logged_in
    ? $conn->query("SELECT * FROM patients WHERE patient_id='$user_id'")->fetch_assoc()
    : [];

// Define a function to calculate age
function calculateAge($dob)
{
    $birthDate = new DateTime($dob);
    $currentDate = new DateTime();
    $age = $birthDate->diff($currentDate)->y; // Calculate age in years
    return $age;
}

// Extract data with fallback values
$fname = $usercontent['fname'] ?? 'Guest';
$lname = $usercontent['lname'] ?? '';
$dob = $usercontent['dob'] ?? '';
$address = $usercontent['address'] ?? 'Not Provided';
$city = $usercontent['city'] ?? 'Not Provided';
$state = $usercontent['state'] ?? 'Not Provided';
$zipcode = $usercontent['zipcode'] ?? 'Not Provided';

// Calculate age
$age = $dob ? calculateAge($dob) : 'Unknown';
?>
<!DOCTYPE html>
<html lang="en">

<!-- doccure/index.php  30 Nov 2019 04:12:03 GMT -->

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Clinomart</title>

    <!-- Favicons -->
    <link type="image/x-icon" href="./favicon.jpg" rel="icon">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap-datetimepicker.min.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/plugins/fancybox/jquery.fancybox.min.css">
    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
            <script src="assets/js/html5shiv.min.js"></script>
            <script src="assets/js/respond.min.js"></script>
        <![endif]-->

</head>
<style>
    @import url("https://fonts.googleapis.com/css?family=Roboto");

    body::-webkit-scrollbar {
        width: 12px;
    }

    body::-webkit-scrollbar-thumb {
        background-color: #c82333;
    }

    body::-webkit-scrollbar-track {
        background-color: white;
    }

    @-webkit-keyframes come-in {
        0% {
            -webkit-transform: translatey(100px);
            transform: translatey(100px);
            opacity: 0;
        }

        30% {
            -webkit-transform: translateX(-50px) scale(0.4);
            transform: translateX(-50px) scale(0.4);
        }

        70% {
            -webkit-transform: translateX(0px) scale(1.2);
            transform: translateX(0px) scale(1.2);
        }

        100% {
            -webkit-transform: translatey(0px) scale(1);
            transform: translatey(0px) scale(1);
            opacity: 1;
        }
    }

    @keyframes come-in {
        0% {
            -webkit-transform: translatey(100px);
            transform: translatey(100px);
            opacity: 0;
        }

        30% {
            -webkit-transform: translateX(-50px) scale(0.4);
            transform: translateX(-50px) scale(0.4);
        }

        70% {
            -webkit-transform: translateX(0px) scale(1.2);
            transform: translateX(0px) scale(1.2);
        }

        100% {
            -webkit-transform: translatey(0px) scale(1);
            transform: translatey(0px) scale(1);
            opacity: 1;
        }
    }


    .floating-container {
        position: fixed;
        width: 80px;
        height: 80px;
        bottom: 0;
        left: 0;
        margin: 35px 25px;
        z-index: 2000000;
    }

    .floating-container:hover {
        height: 220px;
    }

    .floating-container:hover .floating-button {
        box-shadow: 0 10px 25px rgba(44, 179, 240, 0.6);
        -webkit-transform: translatey(5px);
        transform: translatey(5px);
        -webkit-transition: all 0.3s;
        transition: all 0.3s;
    }

    .floating-container:hover .element-container .float-element:nth-child(1) {
        -webkit-animation: come-in 0.4s forwards 0.2s;
        animation: come-in 0.4s forwards 0.2s;
    }

    .floating-container:hover .element-container .float-element:nth-child(2) {
        -webkit-animation: come-in 0.4s forwards 0.4s;
        animation: come-in 0.4s forwards 0.4s;
    }

    .floating-container:hover .element-container .float-element:nth-child(3) {
        -webkit-animation: come-in 0.4s forwards 0.6s;
        animation: come-in 0.4s forwards 0.6s;
    }

    .floating-container .floating-button {
        position: absolute;
        width: 35px;
        height: 35px;
        background: #2cb3f0;
        bottom: 50px;
        border-radius: 50%;
        left: 0;
        right: 0;

        color: white;

        text-align: center;
        font-size: 23px;
        z-index: 100;
        box-shadow: 0 10px 25px -5px rgba(44, 179, 240, 0.6);
        cursor: pointer;
        -webkit-transition: all 0.3s;
        transition: all 0.3s;
    }

    .floating-container .float-element {
        position: relative;
        display: block;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        margin: 10px auto;
        color: white;
        font-weight: 500;
        text-align: center;
        line-height: 50px;
        z-index: 0;
        opacity: 0;
        -webkit-transform: translateY(100px);
        transform: translateY(100px);
    }

    .floating-container .float-element .material-icons {
        vertical-align: middle;
        font-size: 16px;
    }

    .floating-container .float-element:nth-child(1) {
        background: #42A5F5;
        box-shadow: 0 20px 20px -10px rgba(66, 165, 245, 0.5);
    }

    .floating-container .float-element:nth-child(2) {
        background: #4CAF50;
        box-shadow: 0 20px 20px -10px rgba(76, 175, 80, 0.5);
    }

    .floating-container .float-element:nth-child(3) {
        background: #FF9800;
        box-shadow: 0 20px 20px -10px rgba(255, 152, 0, 0.5);
    }
</style>
<style>
    /* floating button */

    .float3 {
        position: fixed;
        width: 50px;
        height: 50px;
        bottom: 350px;
        right: 10px;
        background-color: #D07024;
        color: #FFF;
        border-radius: 50px;
        text-align: center;
        box-shadow: 2px 2px 3px #000;
        z-index: 1000;
        animation: bot-to-top 2s ease-out;
    }

    .float3 i {
        font-size: 20px !important;
    }

    .fl {
        position: fixed;
        right: 40px;
        bottom: 290px;
        z-index: 100;
    }

    .fl li {
        list-style: none;
        vertical-align: baseline !important;
        top: 50%;
        -ms-transform: translateY(-50%);
        transform: translateY(-50%);
    }

    .fl li a {
        background-color: #D07024;
        text-transform: uppercase;
        font-size: 12px !important;
        letter-spacing: 0.1em;
        font-weight: 500;
        color: #FFF;
        border-radius: 4px;
        text-align: center;
        width: 240px;
        height: 30px !important;
        display: block;
    }

    .fl:hover {
        visibility: visible !important;
        opacity: 1 !important;
    }


    .my-float3 {
        font-size: 24px !important;
        margin-top: 18px !important;
    }

    .my-float-sm {
        font-size: 12px;
    }

    #menu-share+ul {
        visibility: hidden;
    }

    #menu-share:hover+ul {
        visibility: visible;
        animation: scale-in 0.5s;
    }

    #menu-share i {
        animation: rotate-in 0.5s;
    }

    #menu-share:hover>i {
        animation: rotate-out 0.5s;
        color: white;
    }

    @keyframes bot-to-top {
        0% {
            bottom: -40px
        }

        50% {
            bottom: 40px
        }
    }

    @keyframes scale-in {
        from {
            transform: scale(0);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    @keyframes rotate-in {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    @keyframes rotate-out {
        from {
            transform: rotate(360deg);
        }

        to {
            transform: rotate(0deg);
        }
    }


    .float2 {
        position: fixed;
        width: 50px;
        height: 50px;
        bottom: 250px;
        right: 10px;
        background-color: #D07024;
        color: #FFF;
        border-radius: 50px;
        text-align: center;
        box-shadow: 2px 2px 3px #000;
        z-index: 1000;
        animation: bot-to-top 2s ease-out;
    }

    .float2 i {
        font-size: 20px !important;
    }

    .fl2 {
        position: fixed;
        right: 40px;
        bottom: 190px;
        z-index: 100;
    }

    .fl2 li {
        list-style: none;
        vertical-align: baseline !important;
        top: 50%;
        -ms-transform: translateY(-50%);
        transform: translateY(-50%);
    }

    .fl2 li a {
        background-color: #D07024;
        text-transform: uppercase;
        font-size: 12px !important;
        letter-spacing: 0.1em;
        font-weight: 500;
        color: #FFF;
        border-radius: 4px;
        text-align: center;
        width: 240px;
        height: 30px !important;
        display: block;
    }

    .fl2:hover {
        visibility: visible !important;
        opacity: 1 !important;
    }


    .my-float2 {
        font-size: 24px !important;
        margin-top: 18px !important;
    }

    .my-float-sm2 {
        font-size: 12px;
    }

    #menu-share2+ul {
        visibility: hidden;
    }

    #menu-share2:hover+ul {
        visibility: visible;
        animation: scale-in 0.5s;
    }

    #menu-share2 i {
        animation: rotate-in 0.5s;
    }

    #menu-share2:hover>i {
        animation: rotate-out 0.5s;
        color: white;
    }

    body {
        margin: 0 0 55px 0;
    }

    .nav2 {
display: flex !important;
        position: fixed;
        bottom: 0;
        width: 100%;
        height: 55px;
        box-shadow: 0 0 3px rgba(0, 0, 0, 0.2);
        background-color: #ffffff;
        display: none;
        overflow-x: auto;
        z-index: 999999;
    }

    .nav__link2 {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        flex-grow: 1;
        min-width: 50px;
        overflow: hidden;
        white-space: nowrap;
        font-family: sans-serif;
        font-size: 13px;
        color: #444444;
        text-decoration: none;
        -webkit-tap-highlight-color: transparent;
        transition: background-color 0.1s ease-in-out;
    }

    .nav__link2:hover {
        background-color: #eeeeee;
    }

    .nav__link2--active {
        color: #009578;
    }

    .nav__icon2 {
        font-size: 18px;
    }

    .label-container {
        position: fixed;
        bottom: 48px;
        right: 105px;
        display: table;
        visibility: hidden;
    }

    .label-text {
        color: #FFF;
        background: rgba(51, 51, 51, 0.5);
        display: table-cell;
        vertical-align: middle;
        padding: 10px;
        border-radius: 3px;
    }

    .label-arrow {
        display: table-cell;
        vertical-align: middle;
        color: #333;
        opacity: 0.5;
    }

    .float45 {
        z-index: 999999;
        position: fixed;
        width: 60px;
        height: 60px;
        bottom: 80px;
        right: 40px;
        background-color: #06C;
        color: #FFF;
        border-radius: 50px;
        text-align: center;
        box-shadow: 2px 2px 3px #999;
    }

    .my-float {
        font-size: 24px;
        margin-top: 18px;
    }

    a.float45+div.label-container {
        visibility: hidden;
        opacity: 0;
        transition: visibility 0s, opacity 0.5s ease;
    }

    a.float45:hover+div.label-container {
        visibility: visible;
        opacity: 1;
    }
</style>

<style>
    /* Notification Dropdown Styles */
    .noti-dropdown .dropdown-menu {
        width: 350px;
        padding: 0;
    }

    .noti-dropdown .badge {
        position: absolute;
        top: 20px;
        right: 17px;
        font-size: 15px;
        background-color: #ff0000;
    }

    .notifications .topnav-dropdown-header {
        padding: 15px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
    }

    .notifications .topnav-dropdown-footer {
        padding: 15px;
        border-top: 1px solid #eee;
        text-align: center;
    }

    .notification-list {
        max-height: 300px;
        overflow-y: auto;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .notification-message {
        padding: 10px 15px;
        border-bottom: 1px solid #eee;
    }

    .notification-message:hover {
        background-color: #f9f9f9;
    }

    .notification-time {
        color: #777;
        font-size: 12px;
    }

    .global-back-btn {
        position: fixed;
        top: 92px;
        right: 18px;
        width: 44px;
        height: 44px;
        border: none;
        border-radius: 50%;
        background: #0d6efd;
        color: #fff;
        z-index: 9999;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        cursor: pointer;
    }

    .global-back-btn:hover {
        background: #0b5ed7;
    }

    @media (max-width: 768px) {
        .global-back-btn {
            top: 78px;
            right: 12px;
        }
    }
</style>

<body>
    <a href="#" class="float45" data-toggle="modal" data-target="#emergencyModal">
        <img class="mt-2 pt-2" src="https://cdn-icons-png.flaticon.com/128/10468/10468285.png" height="40px" alt="">
    </a>
    <div class="label-container">
        <div class="label-text">Emergency</div>
        <i class="fa fa-play label-arrow"></i>
    </div>
    <button type="button" id="globalBackBtn" class="global-back-btn" aria-label="Go Back">
        <i class="fas fa-arrow-left"></i>
    </button>
    <script>
        (function() {
            const btn = document.getElementById('globalBackBtn');
            if (!btn) return;
            btn.addEventListener('click', function() {
                if (window.history.length > 1) {
                    window.history.back();
                } else {
                    window.location.href = './index.php';
                }
            });
        })();
    </script>
    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        <header class="header">
            <nav class="navbar navbar-expand-lg header-nav">
                <div class="navbar-header">
                    <a id="mobile_btn" href="javascript:void(0);">
                        <span class="bar-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </a>
                    <a href="./index.php" class="navbar-brand logo">
                        <img src="./logo.png" class="img-fluid" alt="Logo">
                    </a>
                </div>
                <div class="main-menu-wrapper">
                    <div class="menu-header">
                        <a href="./index.php" class="menu-logo">
                            <img src="./logo.png" class="img-fluid" alt="Logo">
                        </a>
                        <a id="menu_close" class="menu-close" href="javascript:void(0);">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    <?php $page = basename($_SERVER['PHP_SELF']); ?>

                    <ul class="main-nav">
                        <li class="<?= ($page == 'index.php') ? 'active' : '' ?>">
                            <a href="index.php">Home</a>
                        </li>

                        <li class="<?= ($page == 'doctor_search.php') ? 'active' : '' ?>">
                            <a href="./doctor_search.php">View Doctor</a>
                        </li>

                        <li class="<?= ($page == 'clinic_search.php') ? 'active' : '' ?>">
                            <a href="./clinic_search.php">View Clinics</a>
                        </li>

                        <li class="d-none <?= ($page == 'bookings.php') ? 'active' : '' ?>">
                            <a href="./bookings.php">Bookings</a>
                        </li>

                        <li class="">
                            <a data-toggle="modal" data-target="#emergencyModal" href="#">Emergency Contact</a>
                        </li>
                    </ul>

                </div>

                <ul class="nav header-navbar-rht">
                    <?php if ($is_logged_in) {
                        if (isset($_SESSION['p_id'])) {
                            $p_id = $_SESSION['p_id'];

                            // Query to get wallet balance from the patients table
                            $query = "SELECT wallet FROM patients WHERE id = '$p_id'";
                            $result = $conn->query($query);

                            if ($result->num_rows > 0) {
                                $patient = $result->fetch_assoc();
                                $wallet_balance = $patient['wallet'];  // Store the wallet balance in a variable
                            } else {
                                $wallet_balance = 0;  // Set default wallet balance to 0 if no record is found
                            }
                        }
                    ?>
                        <!-- Notification Bell Icon Dropdown -->
                        <li class="nav-item dropdown noti-dropdown">
                            <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown" id="notificationBell">
                                <i class="fas fa-2x fa-bell"></i>
                                <span class="badge badge-pill badge-danger" id="notificationCount">0</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right notifications">
                                <div class="topnav-dropdown-header">
                                    <span class="notification-title">Notifications</span>
                                    <a href="javascript:void(0)" class="clear-noti" id="markAllAsRead"> Mark all as read
                                    </a>
                                </div>
                                <div class="noti-content">
                                    <ul class="notification-list" id="notificationList">
                                        <!-- Notifications will be loaded here via AJAX -->
                                        <li class="text-center py-3">Loading notifications...</li>
                                    </ul>
                                </div>
                                <div class="topnav-dropdown-footer">
                                    <a href="notifications.php">View all Notifications</a>
                                </div>
                            </div>
                        </li>
                        <!-- End Notification Bell -->
                        <li class="nav-item dropdown has-arrow logged-item">
                            <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                                <span class="user-img">
                                    <img class="rounded-circle"
                                        src="https://cdn-icons-png.flaticon.com/128/1430/1430453.png" width="31"
                                        alt="Demo Patient">
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <div class="user-header">
                                    <div class="avatar avatar-sm">
                                        <img src="https://cdn-icons-png.flaticon.com/128/1430/1430453.png" alt="User Image"
                                            class="avatar-img rounded-circle">
                                    </div>
                                    <div class="user-text">
                                        <h6><?= $_SESSION['name'] ?></h6>
                                        <p class="text-muted mb-0">
                                            <?= substr($_SESSION['phone'], 0, 2) . 'XXXXXX' . substr($_SESSION['phone'], -2) ?>
                                            <br>
                                            <small><i class="fas fa-wallet"></i> Wallet:
                                                <?= number_format($wallet_balance, 2) ?></small>
                                            <!-- Display wallet balance -->
                                        </p>
                                    </div>
                                </div>
                                <!-- <a class="dropdown-item" href="./dashboard.php">Dashboard</a> -->
                                <a class="dropdown-item" href="./profile-settings.php">Profile Settings</a>
                                <a class="dropdown-item" href="logout.php">Logout</a>
                            </div>
                        </li>
                    <?php } else { ?>
                        <li class="nav-item">
                            <a class="nav-link header-login" href="login.php">login / Signup </a>
                        </li>
                    <?php } ?>
                </ul>
            </nav>
        </header>
        <!-- /Header -->

        <!-- Home Banner -->
