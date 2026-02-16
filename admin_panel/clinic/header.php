<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">

    <?php
    // $base_url = ($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://' . $_SERVER['HTTP_HOST'];
    include_once("config.php");
    include_once("sessionValidation.php");

    $rowcontent = $conn
        ->query("SELECT * FROM content WHERE sl_no='1'")
        ->fetch_assoc();
    ?>

    <title><?= htmlspecialchars($rowcontent['companyName'] ?? 'Dashboard'); ?></title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="../../fav.png">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="<?= $base_url; ?>assets/plugins/fontawesome/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= $base_url; ?>assets/css/bootstrap.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="<?= $base_url; ?>assets/css/font-awesome.min.css">

    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="<?= $base_url; ?>assets/css/feathericon.min.css">

    <!-- Morris -->
    <link rel="stylesheet" href="<?= $base_url; ?>assets/plugins/morris/morris.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= $base_url; ?>assets/css/style.css">

    <!-- Toastr -->
    <link rel="stylesheet" href="<?= $base_url; ?>toastr/toastr.css">

    <!-- Owl Carousel -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <!-- TinyMCE -->
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js"></script>

    <style>
        #doctorForm {
            width: 100%;
        }

        .header .header-left .logo img {
            max-height: 55px !important;
            width: 160px;
        }
    </style>

    <!--[if lt IE 9]>
        <script src="assets/js/html5shiv.min.js"></script>
        <script src="assets/js/respond.min.js"></script>
    <![endif]-->
</head>

<body>

    <body>

        <!-- Main Wrapper -->
        <div class="main-wrapper">

            <!-- Header -->
            <div class="header">

                <!-- Logo -->
                <div class="header-left" style="background-color:#1b5a90;">
                    <a href="#" class="logo">
                        <img class="bg-white p-1" style="border-radius: 5px;" src="<?php echo $base_url; ?>../logo.png" alt="Logo">

                    </a>
                    <a href="#" class="logo logo-small">
                        <!-- <img src="assets/img/logo-small.png" alt="Logo" width="30" height="30"> -->
                    </a>
                </div>
                <!-- /Logo -->

                <a href="javascript:void(0);" id="toggle_btn">
                    <i class="fe fe-text-align-left"></i>
                </a>

                <div class="top-nav-search">

                </div>

                <!-- Mobile Menu Toggle -->
                <a class="mobile_btn" id="mobile_btn">
                    <i class="fa fa-bars"></i>
                </a>
                <!-- /Mobile Menu Toggle -->

                <!-- Header Right Menu -->
                <ul class="nav user-menu">

                    <!-- User Menu -->
                    <li class="nav-item dropdown has-arrow">
                        <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                            <img src="https://cdn-icons-png.flaticon.com/128/1144/1144709.png" alt="Profile Avatar" class="rounded-circle" width="35" height="35" style="margin-right: 8px;">
                            <b><?= strtoupper($_SESSION["username"]) ?></b>
                        </a>
                        <div class="dropdown-menu">
                            <div class="user-header">

                                <div class="user-text">
                                    <h6> <?= $_SESSION["username"] ?></h6>
                                    <p class="text-muted mb-0"><?= $_SESSION["usertype"] ?></p>
                                </div>
                            </div>
                            <!-- <a class="dropdown-item" href="profile.html">My Profile</a> -->
                            <a class="dropdown-item" href="<?php echo $base_url; ?>clinic/settings.php">Settings</a>
                            <a class="dropdown-item" href="<?php echo $base_url; ?>clinic/signout.php">Logout</a>
                        </div>
                    </li>
                    <!-- /User Menu -->

                </ul>

                <!-- /Header Right Menu -->

            </div>
            <!-- /Header -->

            <!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <div class="sidebar-inner slimscroll">
                    <div id="sidebar-menu" class="sidebar-menu">
                        <ul>
                            <li class="menu-title">
                                <span>Main</span>
                            </li>

                            <?php if ($row_user['usertype'] == 'clinic') { ?>
                                <li>
                                    <a href="<?php echo $base_url; ?>clinic/dashboard-clinic.php"><i class="fe fe-layout"></i>
                                        <span>Dashboard</span></a>
                                </li>
                            <?php } else { ?>
                                <li>
                                    <a href="<?php echo $base_url; ?>clinic/dashboard-doctor.php"><i class="fe fe-layout"></i>
                                        <span>Dashboard</span></a>
                                </li>
                            <?php } ?>

                            <?php if (
                                ($row_user['usertype'] == 'clinic')
                            ) { ?>
                                <li class="submenu">
                                    <a href="#"><i class="fe fe-document"></i> <span> Doctor</span> <span
                                            class="menu-arrow"></span></a>
                                    <ul style="">

                                        <li><a href="<?php echo $base_url; ?>clinic/doctor/searchDoctor.php">Search Doctor</a></li>
                                        <li><a href="<?php echo $base_url; ?>clinic/doctor/approvedDoctors.php">Associated Doctors</a></li>
                                    </ul>
                                </li>

                            <?php } ?>





                            <?php if (
                                ($row_user['usertype'] == 'clinic')
                            ) { ?>

                                <li class="">
                                    <a href="<?php echo $base_url; ?>clinic/settings.php"><i class="fe fe-layout"></i>
                                        <span>Settings</span></a>
                                </li>
                            <?php } ?>

                            <?php if (
                                ($row_user['usertype'] == 'doctor')
                            ) { ?>

                                <li class="">
                                    <a href="<?php echo $base_url; ?>clinic/doctor/viewClinics.php"><i class="fe fe-layout"></i>
                                        <span>View Clinics</span></a>
                                </li>
                            <?php } ?>

                            <?php if (
                                ($row_user['usertype'] == 'doctor')
                            ) { ?>

                                <li class="">
                                    <a href="<?php echo $base_url; ?>clinic/doctor/viewReports.php"><i class="fe fe-layout"></i>
                                        <span>Reports</span></a>
                                </li>
                            <?php } ?>

                            <?php if (
                                $row_user['usertype'] == 'doctor' ||
                                $row_user['usertype'] == 'clinic'
                            ) { ?>

                                <li class="d-none">
                                    <a href="<?php echo $base_url; ?>clinic/settings.php">
                                        <i class="fe fe-layout"></i>
                                        <span>Settings</span>
                                    </a>
                                </li>

                            <?php } ?>




                            <?php if (
                                ($row_user['usertype'] == 'clinic')
                            ) { ?>

                                <li class="my-4 d-none">
                                    <a href="<?php echo $base_url; ?>clinic/viewSubscriptions.php" class="btn btn-info"><i class=""></i>
                                        <span>Update Subscriptions</span></a>
                                </li>
                            <?php } ?>










                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Sidebar -->