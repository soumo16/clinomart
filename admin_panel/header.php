<!DOCTYPE html>
<html lang="en">
<style>
    #doctorForm {
        width: 100%;
    }
</style>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <?php
    include_once("config/config.php");
    $rowcontent = $conn->query("select * from content where sl_no='1'")->fetch_assoc();
    include_once("sessionValidation.php");
    ?>
    <title><?php echo $rowcontent['companyName']; ?> </title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $base_url; ?>../fav.png">

    <!-- Bootstrap CSS -->

    <!-- Fontawesome CSS -->

    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/font-awesome.min.css">

    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/feathericon.min.css">

    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/morris/morris.css">
    <!-- Select2 CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/select2/css/select2.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
        href="<?php echo $base_url; ?>assets/plugins/bootstrap-tagsinput/css/bootstrap-tagsinput.css">

    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/dropzone/dropzone.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style2.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/datatables/datatables.min.css">
    <!-- toastr -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>toastr/toastr.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">


    <!--[if lt IE 9]>
            <script src="assets/js/html5shiv.min.js"></script>
            <script src="assets/js/respond.min.js"></script>
        <![endif]-->
</head>

<style>
    .header .header-left .logo img {
        max-height: 55px !important;
        width: 160px;
    }

    /* Sidebar active state styles with underline and highlight */
    .sidebar-menu li.active>a {
        position: relative;
        color: #009ce7;
        font-weight: 600;
    }

    .sidebar-menu li.active>a::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -2px;
        width: 100%;
        height: 2px;
        background-color: #009ce7;
        animation: underlineSlide 0.3s ease-in-out;
    }

    .sidebar-menu li.active>a .fe {
        color: #009ce7;
    }

    /* Dropdown menu active items */
    .sidebar-menu ul li a.active.underline {
        position: relative;
        color: #009ce7;
        font-weight: 600;
        background-color: rgba(0, 156, 231, 0.1);
        border-radius: 4px;
    }

    .sidebar-menu ul li a.active.underline::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 3px;
        height: 70%;
        background-color: #009ce7;
        border-radius: 0 2px 2px 0;
    }

    .sidebar-menu ul li a.active.underline::after {
        content: '';
        position: absolute;
        left: 10px;
        right: 10px;
        bottom: 0;
        height: 1px;
        background-color: #009ce7;
        opacity: 0.5;
    }

    /* Menu arrow color for active dropdown */
    .sidebar-menu li.active.submenu .menu-arrow {
        color: #009ce7;
    }

    /* Hover effects */
    .sidebar-menu li:not(.active):hover>a {
        color: #009ce7;
        background-color: transparent;
    }

    .sidebar-menu ul li a:not(.active):hover {
        color: #009ce7;
        background-color: rgba(0, 156, 231, 0.05);
    }

    @keyframes underlineSlide {
        from {
            width: 0;
        }

        to {
            width: 100%;
        }
    }
</style>


<body>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        <div class="header">

            <!-- Logo -->
            <div class="header-left" style="background-color:#1b5a90;">
                <a href="#" class="logo">
                    <img class="bg-white p-1" style="border-radius: 5px;" src="<?php echo $base_url; ?>../logo.png"
                        alt="Logo">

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
                        <img src="https://cdn-icons-png.flaticon.com/128/1144/1144709.png" alt="Profile Avatar"
                            class="rounded-circle" width="35" height="35" style="margin-right: 8px;">
                        <b><?= strtoupper($_SESSION["inv_username"]) ?></b>
                    </a>

                    <div class="dropdown-menu">
                        <div class="user-header">
                            <div class="user-text">
                                <h6><?= $_SESSION["inv_username"] ?></h6>
                                <p class="text-muted mb-0"><?= $_SESSION["inv_usertype"] ?></p>
                            </div>
                        </div>
                        <a class="dropdown-item" href="<?php echo $base_url; ?>doctor/viewDoctors.php">View Doctors</a>
                        <a class="dropdown-item" href="<?php echo $base_url; ?>signout.php">Logout</a>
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

                        <?php
                        // Get current page name
                        $current_page = basename($_SERVER['PHP_SELF']);

                        // Dashboard active class
                        $dashboard_active = '';
                        if ($current_page == 'dashboard.php' || $current_page == 'dashboard-cc.php' || $current_page == 'dashboard-executive.php') {
                            $dashboard_active = 'active';
                        }
                        ?>

                        <?php if ($row_user['usertype'] == 'admin') { ?>
                            <li class="<?php echo $dashboard_active; ?>">
                                <a href="<?php echo $base_url; ?>dashboard.php"><i class="fe fe-layout"></i>
                                    <span>Dashboard</span></a>
                            </li>
                        <?php } elseif ($row_user['usertype'] == 'cc') { ?>
                            <li class="<?php echo $dashboard_active; ?>">
                                <a href="<?php echo $base_url; ?>dashboard-cc.php"><i class="fe fe-layout"></i>
                                    <span>Dashboard</span></a>
                            </li>
                        <?php } elseif ($row_user['usertype'] == 'executive') { ?>
                            <li class="<?php echo $dashboard_active; ?>">
                                <a href="<?php echo $base_url; ?>dashboard-executive.php"><i class="fe fe-layout"></i>
                                    <span>Dashboard</span></a>
                            </li>
                        <?php } ?>

                        <?php
                        // Doctor menu active class
                        $doctor_active = '';
                        $doctor_pages = array('addDoctor.php', 'pendingDoctors.php', 'viewDoctors.php', 'approvedDoctors.php');
                        if (in_array($current_page, $doctor_pages)) {
                            $doctor_active = 'active submenu';
                        } else {
                            $doctor_active = 'submenu';
                        }
                        ?>

                        <?php if (($row_user['usertype'] == 'executive') && ($row_user['useraccess'] == 'yes')) { ?>
                            <li class="<?php echo $doctor_active; ?>">
                                <a href="#"><i class="fe fe-document"></i> <span> Doctor</span> <span
                                        class="menu-arrow"></span></a>
                                <ul style="">
                                    <li><a href="<?php echo $base_url; ?>doctor/addDoctor.php"
                                            class="<?php echo ($current_page == 'addDoctor.php') ? 'active underline' : ''; ?>">Doctor
                                            Profiling</a></li>
                                    <li><a href="<?php echo $base_url; ?>doctor/pendingDoctors.php"
                                            class="<?php echo ($current_page == 'pendingDoctors.php') ? 'active underline' : ''; ?>">Pending
                                            Profiles</a></li>
                                    <li><a href="<?php echo $base_url; ?>doctor/viewDoctors.php"
                                            class="<?php echo ($current_page == 'viewDoctors.php') ? 'active underline' : ''; ?>">All
                                            Profiles</a></li>
                                    <li><a href="<?php echo $base_url; ?>doctor/approvedDoctors.php"
                                            class="<?php echo ($current_page == 'approvedDoctors.php') ? 'active underline' : ''; ?>">Live
                                            Doctors</a></li>
                                </ul>
                            </li>
                        <?php } ?>

                        <?php
                        // Executive menu active class
                        $executive_active = '';
                        $executive_pages = array('add-executive-new.php', 'allExecutive.php');
                        if (in_array($current_page, $executive_pages)) {
                            $executive_active = 'active submenu';
                        } else {
                            $executive_active = 'submenu';
                        }
                        ?>

                        <?php if (($row_user['usertype'] == 'admin') && ($row_user['useraccess'] == 'yes')) { ?>
                            <li class="<?php echo $executive_active; ?>">
                                <a href="#"><i class="fe fe-document"></i> <span> Executive</span> <span
                                        class="menu-arrow"></span></a>
                                <ul style="">
                                    <li><a href="<?php echo $base_url; ?>executive/add-executive-new.php"
                                            class="<?php echo ($current_page == 'add-executive-new.php') ? 'active underline' : ''; ?>">Add
                                            Executive</a></li>
                                    <li><a href="<?php echo $base_url; ?>executive/allExecutive.php"
                                            class="<?php echo ($current_page == 'allExecutive.php') ? 'active underline' : ''; ?>">View
                                            Executives</a></li>
                                </ul>
                            </li>
                        <?php } ?>

                        <?php
                        // Executive menu active class
                        $admin_active = '';
                        $admin_pages = array('pendingDoctors.php', 'viewDoctors.php', 'approvedDoctors.php', 'mappedDoctors.php', 'doctorOrder.php', 'viewEnquiry.php', 'viewReport.php');
                        if (in_array($current_page, $admin_pages)) {
                            $admin_active = 'active submenu';
                        } else {
                            $admin_active = 'submenu';
                        }
                        ?>

                        <?php if (($row_user['usertype'] == 'admin') && ($row_user['useraccess'] == 'yes')) { ?>
                            <li class="<?php echo $admin_active; ?>">
                                <a href="#"><i class="fe fe-document"></i> <span> Doctor</span> <span
                                        class="menu-arrow"></span></a>
                                <ul style="">
                                    <li><a href="<?php echo $base_url; ?>doctor/pendingDoctors.php"
                                            class="<?php echo ($current_page == 'pendingDoctors.php') ? 'active underline' : ''; ?>">Pending
                                            Profiles</a></li>
                                    <li><a href="<?php echo $base_url; ?>doctor/viewDoctors.php"
                                            class="<?php echo ($current_page == 'viewDoctors.php') ? 'active underline' : ''; ?>">All
                                            Profiles</a></li>
                                    <li><a href="<?php echo $base_url; ?>doctor/approvedDoctors.php"
                                            class="<?php echo ($current_page == 'approvedDoctors.php') ? 'active underline' : ''; ?>">Live
                                            Doctors</a></li>

                                    <li><a href="<?php echo $base_url; ?>doctor/mappedDoctors.php"
                                            class="<?php echo ($current_page == 'mappedDoctors.php') ? 'active underline' : ''; ?>">Mapped
                                            Doctors</a></li>

                                    <li><a href="<?php echo $base_url; ?>doctor/doctorOrder.php"
                                            class="<?php echo ($current_page == 'doctorOrder.php') ? 'active underline' : ''; ?>">Doctor Order</a></li>

                                    <li><a href="<?php echo $base_url; ?>doctor/viewEnquiry.php"
                                            class="<?php echo ($current_page == 'viewEnquiry.php') ? 'active underline' : ''; ?>">
                                            Doctors Enquiry</a></li>

                                    <li><a href="<?php echo $base_url; ?>doctor/viewReport.php"
                                            class="<?php echo ($current_page == 'viewReport.php') ? 'active underline' : ''; ?>">
                                            Doctors Report</a></li>
                                </ul>
                            </li>
                        <?php } ?>



                        <?php
                        // Clinic menu active class
                        $clinic_active = '';
                        $clinic_pages = array('addOnboardings.php', 'pendingClinics.php', 'viewProfiles.php', 'viewOnboardings.php', 'clinicOrder.php');
                        if (in_array($current_page, $clinic_pages)) {
                            $clinic_active = 'active submenu';
                        } else {
                            $clinic_active = 'submenu';
                        }
                        ?>

                        <?php if (($row_user['usertype'] == 'admin') || ($row_user['usertype'] == 'executive')) { ?>
                            <li class="<?php echo $clinic_active; ?>">
                                <a href="#"><i class="fe fe-document"></i> <span> Clinic</span> <span
                                        class="menu-arrow"></span></a>
                                <ul style="">
                                    <?php if (($row_user['usertype'] == 'executive') && ($row_user['useraccess'] == 'yes')) { ?>
                                        <li><a href="<?php echo $base_url; ?>onboardings/addOnboardings.php"
                                                class="<?php echo ($current_page == 'addOnboardings.php') ? 'active underline' : ''; ?>">Add
                                                Clinic</a></li>
                                    <?php } ?>
                                    <?php if (($row_user['usertype'] == 'admin')) { ?>
                                        <li><a href="<?php echo $base_url; ?>onboardings/pendingClinics.php"
                                                class="<?php echo ($current_page == 'pendingClinics.php') ? 'active underline' : ''; ?>">Pending
                                                Profiles</a></li>
                                    <?php } ?>
                                    <?php if (($row_user['usertype'] == 'admin') || ($row_user['usertype'] == 'executive')) { ?>
                                        <li><a href="<?php echo $base_url; ?>onboardings/viewProfiles.php"
                                                class="<?php echo ($current_page == 'viewProfiles.php') ? 'active underline' : ''; ?>">All
                                                Profiles</a></li>
                                        <li><a href="<?php echo $base_url; ?>onboardings/viewOnboardings.php"
                                                class="<?php echo ($current_page == 'viewOnboardings.php') ? 'active underline' : ''; ?>">Live
                                                Clinics</a></li>

                                        <li><a href="<?php echo $base_url; ?>onboardings/clinicOrder.php"
                                                class="<?php echo ($current_page == 'clinicOrder.php') ? 'active underline' : ''; ?>">
                                                Clinic Order</a></li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>

                        <?php
                        // Reports menu active class
                        $request_active = '';
                        $req_pages = array('viewRequests.php', 'viewPasswordRequests.php');
                        if (in_array($current_page, $req_pages)) {
                            $request_active = 'active submenu';
                        } else {
                            $request_active = 'submenu';
                        }
                        ?>

                        <?php if (($row_user['usertype'] == 'admin') && ($row_user['useraccess'] == 'yes')) { ?>
                            <li class="<?php echo $request_active; ?>">
                                <a href="#"><i class="fe fe-document"></i> <span> Requests</span> <span
                                        class="menu-arrow"></span></a>
                                <ul style="">

                                    <li><a href="<?php echo $base_url; ?>profile_requests/viewRequests.php"
                                            class="<?php echo ($current_page == 'viewRequests.php') ? 'active underline' : ''; ?>">
                                            Profile Requests</a></li>

                                    <li><a href="<?php echo $base_url; ?>profile_requests/viewPasswordRequests.php"
                                            class="<?php echo ($current_page == 'viewPasswordRequests.php') ? 'active underline' : ''; ?>"> Password Requests</a></li>
                                </ul>
                            </li>
                        <?php } ?>

                        <?php
                        // Reports menu active class
                        $ad_active = '';
                        $ad_pages = array('addAdvertisement.php', 'viewAdvertisement.php');
                        if (in_array($current_page, $ad_pages)) {
                            $ad_active = 'active submenu';
                        } else {
                            $ad_active = 'submenu';
                        }
                        ?>

                        <?php if (($row_user['usertype'] == 'admin') && ($row_user['useraccess'] == 'yes')) { ?>
                            <li class="<?php echo $ad_active; ?>">
                                <a href="#"><i class="fe fe-document"></i> <span> Advertisement</span> <span
                                        class="menu-arrow"></span></a>
                                <ul style="">
                                    <li><a href="<?php echo $base_url; ?>advertisement/addAdvertisement.php"
                                            class="<?php echo ($current_page == 'addAdvertisement.php') ? 'active underline' : ''; ?>">Add
                                            Advertisement</a></li>
                                    <li><a href="<?php echo $base_url; ?>advertisement/viewAdvertisement.php"
                                            class="<?php echo ($current_page == 'viewAdvertisement.php') ? 'active underline' : ''; ?>">View
                                            Advertisement</a></li>
                                </ul>
                            </li>
                        <?php } ?>

                        <?php
                        // Reports menu active class
                        $reports_active = '';
                        $reports_pages = array('boardingReport.php', 'loginReport.php', 'patientReport.php');
                        if (in_array($current_page, $reports_pages)) {
                            $reports_active = 'active submenu';
                        } else {
                            $reports_active = 'submenu';
                        }
                        ?>

                        <?php if (($row_user['usertype'] == 'admin') && ($row_user['useraccess'] == 'yes')) { ?>
                            <li class="<?php echo $reports_active; ?>">
                                <a href="#"><i class="fe fe-document"></i> <span>Reports</span> <span
                                        class="menu-arrow"></span></a>
                                <ul style="">
                                    <li><a href="<?php echo $base_url; ?>reports/boardingReport.php"
                                            class="<?php echo ($current_page == 'boardingReport.php') ? 'active underline' : ''; ?>">Boarding
                                            Report</a></li>

                                    <li><a href="<?php echo $base_url; ?>reports/loginReport.php"
                                            class="<?php echo ($current_page == 'loginReport.php') ? 'active underline' : ''; ?>">Login
                                            Report</a></li>

                                    <li><a href="<?php echo $base_url; ?>reports/patientReport.php"
                                            class="<?php echo ($current_page == 'patientReport.php') ? 'active underline' : ''; ?>">Patient
                                            Report</a></li>
                                </ul>
                            </li>
                        <?php } ?>

                        <?php
                        // Emergency menu active class
                        $emergency_active = '';
                        $emergency_pages = array('pendingEmergency.php');
                        if (in_array($current_page, $emergency_pages)) {
                            $emergency_active = 'active submenu';
                        } else {
                            $emergency_active = 'submenu';
                        }
                        ?>

                        <?php if ($row_user['usertype'] == 'cc' || $row_user['usertype'] == 'admin') { ?>
                            <li class="<?php echo $emergency_active; ?>">
                                <a href="#"><i class="fe fe-document"></i> <span>Emergency</span> <span
                                        class="menu-arrow"></span></a>
                                <ul>
                                    <li>
                                        <a href="<?php echo $base_url; ?>emergency/pendingEmergency.php"
                                            class="<?php echo ($current_page == 'pendingEmergency.php') ? 'active underline' : ''; ?>">
                                            View Requests
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php } ?>

                        <?php
                        // Emergency menu active class
                        $enquiry_active = '';
                        $enquiry_pages = array('viewEnquiries.php');
                        if (in_array($current_page, $enquiry_pages)) {
                            $enquiry_active = 'active submenu';
                        } else {
                            $enquiry_active = 'submenu';
                        }
                        ?>



                        <?php if ($row_user['usertype'] == 'admin') { ?>
                            <li class="<?php echo $enquiry_active; ?>">
                                <a href="#"><i class="fe fe-document"></i> <span>Enquiry</span> <span
                                        class="menu-arrow"></span></a>
                                <ul>
                                    <li>
                                        <a href="<?php echo $base_url; ?>enquiry/viewEnquiries.php"
                                            class="<?php echo ($current_page == 'viewEnquiries.php') ? 'active underline' : ''; ?>">
                                            View Enquiries
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php } ?>


                        <?php
                        // Slot menu active class
                        $slot_active = '';
                        $slot_pages = array('addSlot.php', 'viewSlot.php');
                        if (in_array($current_page, $slot_pages)) {
                            $slot_active = 'active submenu';
                        } else {
                            $slot_active = 'submenu d-none';
                        }
                        ?>

                        <?php if (($row_user['usertype'] == 'admin') && ($row_user['useraccess'] == 'yes')) { ?>
                            <li class="<?php echo $slot_active; ?>">
                                <a href="#"><i class="fe fe-document"></i> <span> Slot</span> <span
                                        class="menu-arrow"></span></a>
                                <ul style="">
                                    <li><a href="<?php echo $base_url; ?>slot/addSlot.php"
                                            class="<?php echo ($current_page == 'addSlot.php') ? 'active underline' : ''; ?>">Add
                                            Slot</a></li>
                                    <li><a href="<?php echo $base_url; ?>slot/viewSlot.php"
                                            class="<?php echo ($current_page == 'viewSlot.php') ? 'active underline' : ''; ?>">View
                                            Slots</a></li>
                                </ul>
                            </li>
                        <?php } ?>

                        <?php
                        // Settings menu active class
                        $settings_active = '';
                        $settings_pages = array('createUser.php', 'userDetails.php', 'companyDetails.php');
                        if (in_array($current_page, $settings_pages)) {
                            $settings_active = 'active submenu';
                        } else {
                            $settings_active = 'submenu d-none';
                        }
                        ?>

                        <?php if (($row_user['usertype'] == 'admin')) { ?>
                            <li class="<?php echo $settings_active; ?>">
                                <a href="#"><i class="fe fe-document"></i> <span>Settings</span> <span
                                        class="menu-arrow"></span></a>
                                <ul style="">
                                    <?php if (($row_user['useraccess'] == 'yes')) { ?>
                                        <li><a href="<?php echo $base_url; ?>users/createUser.php"
                                                class="<?php echo ($current_page == 'createUser.php') ? 'active underline' : ''; ?>">Create
                                                User</a></li>
                                    <?php } ?>
                                    <li><a href="<?php echo $base_url; ?>users/userDetails.php"
                                            class="<?php echo ($current_page == 'userDetails.php') ? 'active underline' : ''; ?>">View
                                            User</a></li>
                                    <?php if (($row_user['useraccess'] == 'yes')) { ?>
                                        <li><a href="<?php echo $base_url; ?>companyDetails/companyDetails.php"
                                                class="<?php echo ($current_page == 'companyDetails.php') ? 'active underline' : ''; ?>">Company
                                                Details</a></li>
                                    <?php } ?>
                                </ul>
                            </li>
                        <?php } ?>


                    </ul>
                </div>
            </div>
        </div>
        <!-- /Sidebar -->