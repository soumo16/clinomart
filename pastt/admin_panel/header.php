<?php
// $base_url = ($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://' . $_SERVER['HTTP_HOST'];

include_once("config/config.php");
$rowcontent = $conn->query("select * from content where sl_no='1'")->fetch_assoc();
include_once("sessionValidation.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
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
	<link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/bootstrap-tagsinput/css/bootstrap-tagsinput.css">

	<link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/dropzone/dropzone.min.css">

	<!-- Main CSS -->
	<link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style2.css">
	<link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">

	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
	<link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/datatables/datatables.min.css">
	<!-- toastr -->
	<link rel="stylesheet" href="<?php echo $base_url; ?>toastr/toastr.css">
	<link rel="stylesheet"
		href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
	<link rel="stylesheet"
		href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />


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
</style>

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

						<?php if ($row_user['usertype'] == 'admin') { ?>
							<li>
								<a href="<?php echo $base_url; ?>dashboard.php"><i class="fe fe-layout"></i>
									<span>Dashboard</span></a>
							</li>
						<?php } elseif ($row_user['usertype'] == 'cc') { ?>
							<li>
								<a href="<?php echo $base_url; ?>dashboard-cc.php"><i class="fe fe-layout"></i>
									<span>Dashboard</span></a>
							</li>
						<?php } elseif ($row_user['usertype'] == 'executive') { ?>
							<li>
								<a href="<?php echo $base_url; ?>dashboard-executive.php"><i class="fe fe-layout"></i>
									<span>Dashboard</span></a>
							</li>
						<?php } ?>




						<?php if (
							($row_user['usertype'] == 'executive') && ($row_user['useraccess'] == 'yes')
						) { ?>
							<li class="submenu">
								<a href="#"><i class="fe fe-document"></i> <span> Doctor</span> <span
										class="menu-arrow"></span></a>
								<ul style="">
									<li><a href="<?php echo $base_url; ?>doctor/addDoctor.php">Doctor Profiling</a></li>
									<li><a href="<?php echo $base_url; ?>doctor/pendingDoctors.php">Pending Profiles</a></li>
									<li><a href="<?php echo $base_url; ?>doctor/viewDoctors.php">All Profiles</a></li>
									<li><a href="<?php echo $base_url; ?>doctor/approvedDoctors.php">Live Doctors</a></li>
								</ul>
							</li>

						<?php } ?>

						<?php if (
							($row_user['usertype'] == 'admin') && ($row_user['useraccess'] == 'yes')
						) { ?>
							<li class="submenu">
								<a href="#"><i class="fe fe-document"></i> <span> Executive</span> <span
										class="menu-arrow"></span></a>
								<ul style="">
									<li><a href="<?php echo $base_url; ?>executive/add-executive-new.php">Add Executive</a></li>
									<li><a href="<?php echo $base_url; ?>executive/allExecutive.php">View Executives</a></li>
								</ul>
							</li>

						<?php } ?>

						<?php if (
							($row_user['usertype'] == 'admin') && ($row_user['useraccess'] == 'yes')
						) { ?>
							<li class="submenu">
								<a href="#"><i class="fe fe-document"></i> <span> Doctor</span> <span
										class="menu-arrow"></span></a>
								<ul style="">

									<li><a href="<?php echo $base_url; ?>doctor/pendingDoctors.php">Pending Profiles</a></li>
									<li><a href="<?php echo $base_url; ?>doctor/viewDoctors.php">All Profiles</a></li>
									<li><a href="<?php echo $base_url; ?>doctor/approvedDoctors.php">Live Doctors</a></li>
								</ul>
							</li>

						<?php } ?>



						<?php if (
							($row_user['usertype'] == 'admin') || ($row_user['usertype'] == 'executive')
						) { ?>
							<li class="submenu">
								<a href="#"><i class="fe fe-document"></i> <span> Clinic</span> <span
										class="menu-arrow"></span></a>
								<ul style="">
									<?php if (
										($row_user['usertype'] == 'executive') && ($row_user['useraccess'] == 'yes')
									) { ?>
										<li><a href="<?php echo $base_url; ?>onboardings/addOnboardings.php">Add Clinic</a></li>
									<?php } ?>
									<?php if (
										($row_user['usertype'] == 'admin')
									) { ?>
										<li><a href="<?php echo $base_url; ?>onboardings/pendingClinics.php">Pending Profiles</a></li>
									<?php } ?>
									<?php if (
										($row_user['usertype'] == 'admin') || ($row_user['usertype'] == 'executive')
									) { ?>
										<li><a href="<?php echo $base_url; ?>onboardings/viewProfiles.php">All Profiles</a></li>
										<li><a href="<?php echo $base_url; ?>onboardings/viewOnboardings.php">Live Clinics</a></li>

									<?php } ?>
								</ul>
							</li>

						<?php } ?>
						<?php if (
							($row_user['usertype'] == 'admin') && ($row_user['useraccess'] == 'yes')
						) { ?>
							<li class="submenu">
								<a href="#"><i class="fe fe-document"></i> <span> Executive</span> <span
										class="menu-arrow"></span></a>
								<ul style="">
									<li><a href="<?php echo $base_url; ?>executive/add-executive-new.php">Add Executive</a></li>
									<li><a href="<?php echo $base_url; ?>executive/allExecutive.php">View Executives</a></li>
								</ul>
							</li>

						<?php } ?>
						<?php if (
							($row_user['usertype'] == 'admin') && ($row_user['useraccess'] == 'yes')
						) { ?>

							<li class="submenu ">
								<a href="#"><i class="fe fe-document"></i> <span>Reports</span> <span
										class="menu-arrow"></span></a>
								<ul style="">
									<li><a href="<?php echo $base_url; ?>reports/boardingReport.php">Boarding Report</a></li>
								</ul>
							</li>

						<?php } ?>

						<?php if (
							($row_user['usertype'] == 'cc')
						) { ?>

							<li class="submenu">
								<a href="#"><i class="fe fe-document"></i> <span>Emergency</span> <span
										class="menu-arrow"></span></a>
								<ul style="">
									<li><a href="<?php echo $base_url; ?>emergency/pendingEmergency.php">Pending Booking</a></li>
								</ul>
							</li>

						<?php } ?>


						<?php if (
							($row_user['usertype'] == 'admin') && ($row_user['useraccess'] == 'yes')
						) { ?>
							<li class="submenu d-none">
								<a href="#"><i class="fe fe-document"></i> <span> Slot</span> <span
										class="menu-arrow"></span></a>
								<ul style="">
									<li><a href="<?php echo $base_url; ?>slot/addSlot.php">Add Slot</a></li>
									<li><a href="<?php echo $base_url; ?>slot/viewSlot.php">View Slots</a></li>
								</ul>
							</li>

						<?php } ?>

						<?php if (
							($row_user['usertype'] == 'admin')
						) { ?>


							<li class="submenu d-none">
								<a href="#"><i class="fe fe-document"></i> <span>Settings</span> <span
										class="menu-arrow"></span></a>
								<ul style="">
									<?php if (
										($row_user['useraccess'] == 'yes')
									) { ?>
										<li><a href="<?php echo $base_url; ?>users/createUser.php">Create User</a></li>
									<?php } ?>

									<li><a href="<?php echo $base_url; ?>users/userDetails.php">View User</a></li>
									<?php if (
										($row_user['useraccess'] == 'yes')
									) { ?>
										<li><a href="<?php echo $base_url; ?>companyDetails/companyDetails.php">Company Details</a></li>

									<?php } ?>

								</ul>
							</li>


						<?php } ?>
						<li class="menu-title">
							<span>Documentation</span>
						</li>


						<li>
							<a href="#">
								<i class="fe fe-book"></i>
								<span>View Document</span></a>
						</li>

					</ul>
				</div>
			</div>
		</div>
		<!-- /Sidebar -->