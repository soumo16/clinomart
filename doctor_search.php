<?php
include 'header.php';
include('config/config.php');
include_once './templates/login-check.php';
include_once './templates/search-helpers.php';

$encodedData = $_GET['dl'] ?? '';
$decodedData = base64_decode($encodedData);
$data = json_decode($decodedData, true);
if (!is_array($data)) {
	$data = [];
}

$locationData = build_serviceable_locations($conn);
$locationsByState = $locationData['states'];
$cityToState = $locationData['city_to_state'];

$searchTerm = trim((string)($_GET['q'] ?? $_GET['search'] ?? $data['term'] ?? $data['q'] ?? ''));
$selectedState = trim((string)($_GET['state'] ?? $data['state'] ?? ''));
$selectedCity = trim((string)($_GET['city'] ?? $_GET['area'] ?? $data['area'] ?? $data['city'] ?? ''));
$type = trim((string)($_GET['type'] ?? $data['type'] ?? ''));

if ($selectedCity !== '' && isset($cityToState[$selectedCity])) {
	$selectedState = $cityToState[$selectedCity];
}
$incomingCategories = $data['categories'] ?? [];
$hasCategoryInput = is_array($incomingCategories) && !empty($incomingCategories);
$hasCategoryHints = ($type !== '' || $searchTerm !== '' || $hasCategoryInput);
$selectedCategories = $hasCategoryHints ? infer_categories_from_inputs($type, $searchTerm, $incomingCategories) : [];
$isDirectOpen = ($searchTerm === '' && $selectedState === '' && $selectedCity === '' && !$hasCategoryInput && $type === '');
$categoriesFilter = '';
if (!empty($selectedCategories)) {
	$catConditions = [];
	foreach ($selectedCategories as $cat) {
		$safeCat = mysqli_real_escape_string($conn, $cat);
		if ($safeCat === 'ayurvedic' || $safeCat === 'ayurveda') {
			$catConditions[] = "(LOWER(category) LIKE '%ayurvedic%' OR LOWER(category) LIKE '%ayurveda%')";
		} else {
			$catConditions[] = "LOWER(category) LIKE '%$safeCat%'";
		}
	}
	$categoriesFilter = ' AND (' . implode(' OR ', $catConditions) . ')';
}

$user_pincode_query = "SELECT zipcode FROM patients WHERE patient_id = '$user_id'";
$user_pincode_result = mysqli_query($conn, $user_pincode_query);

if ($user_pincode_result && mysqli_num_rows($user_pincode_result) > 0) {
	$user_pincode = mysqli_fetch_assoc($user_pincode_result)['zipcode'];
} else {
	$user_pincode = null; // Default if no pincode
}

// If pincode is not set, redirect with alert
if (empty($user_pincode)) {
	echo '<script>
        window.location.href = "profile-settings.php?missingData=pincode";
    </script>';
	exit;
}

// Continue your doctor search query
$query = "
    SELECT *, CONCAT('Dr. ', firstName, ' ', lastName) AS doctorName,
           ABS(
               (CASE
                    WHEN postalCode REGEXP '^[0-9]+$' THEN CAST(postalCode AS SIGNED)
                    ELSE $user_pincode
                END) - $user_pincode
           ) AS pincode_distance,
           CASE
               WHEN '" . mysqli_real_escape_string($conn, $selectedState) . "' != '' AND '" . mysqli_real_escape_string($conn, $selectedCity) . "' != '' AND city = '" . mysqli_real_escape_string($conn, $selectedCity) . "' AND state = '" . mysqli_real_escape_string($conn, $selectedState) . "' THEN 0
               WHEN '" . mysqli_real_escape_string($conn, $selectedState) . "' != '' AND state = '" . mysqli_real_escape_string($conn, $selectedState) . "' AND ABS((CASE WHEN postalCode REGEXP '^[0-9]+$' THEN CAST(postalCode AS SIGNED) ELSE $user_pincode END) - $user_pincode) <= 20 THEN 1
               WHEN '" . mysqli_real_escape_string($conn, $selectedState) . "' != '' AND state = '" . mysqli_real_escape_string($conn, $selectedState) . "' THEN 2
               ELSE 3
           END AS location_tier
    FROM doctors 
    WHERE status = 'approved'
      $categoriesFilter
";

if (!empty($searchTerm)) {
	$safeSearchTerm = mysqli_real_escape_string($conn, $searchTerm);
	$query .= "
        AND (
            firstName LIKE '%$safeSearchTerm%' OR
            lastName LIKE '%$safeSearchTerm%' OR
            services LIKE '%$safeSearchTerm%' OR
            specialist LIKE '%$safeSearchTerm%' OR
            category LIKE '%$safeSearchTerm%'
        )
    ";
}

if ($isDirectOpen) {
	$query .= " ORDER BY RAND()";
} else {
	$query .= "
    ORDER BY
      location_tier ASC,
      CASE
        WHEN doctor_order REGEXP '^[0-9]+$' AND CAST(doctor_order AS UNSIGNED) > 0 AND CAST(doctor_order AS UNSIGNED) <= 20 THEN 0
        ELSE 1
      END ASC,
      CASE
        WHEN doctor_order REGEXP '^[0-9]+$' AND CAST(doctor_order AS UNSIGNED) > 0 AND CAST(doctor_order AS UNSIGNED) <= 20 THEN CAST(doctor_order AS UNSIGNED)
        ELSE 999999
      END ASC,
      pincode_distance ASC,
      doctorName ASC
";
}

$user_search_results = mysqli_query($conn, $query);
$matchesFound = $user_search_results ? mysqli_num_rows($user_search_results) : 0;

?>

<?php

$ads = [];

// detect current page
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
//
$currentPage = ($currentPage === 'doctor_search') ? 'doctor_list' : $currentPage;

// basic escaping for safety
$currentPage = mysqli_real_escape_string($conn, $currentPage);

$sql = "
    SELECT file_path, ad_link, ad_format
    FROM advertisements
    WHERE ad_type = 'banner'
      AND ad_format IN ('image', 'video')
      AND status = 'active'
      AND FIND_IN_SET('$currentPage', pages)
    ORDER BY created_at DESC
    LIMIT 3
";

$res = mysqli_query($conn, $sql);

if (!$res) {
	die("Query failed: " . mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($res)) {
	$ads[] = $row;
}

?>
<style>
	.live-text-badge {
		display: inline-block;
		margin-left: 8px;
		padding: 2px 6px;
		font-size: 12px;
		font-weight: 700;
		color: #dc3545;
		border: 1px solid #dc3545;
		border-radius: 4px;
		text-transform: uppercase;
	}

	.doc-availability {
		color: #dc3545;
		font-size: 14px;
		margin: 6px 0;
	}



	.ads-wrapper {
		display: flex;
		flex-direction: column;
		gap: 20px;
		/* space between ads */
		margin: 25px 0;
		/* gap from top & bottom */
	}

	.ad-box {
		display: block;
		border-radius: 10px;
		overflow: hidden;
	}

	.ad-box img,
	.ad-box video {
		width: 100%;
		height: 100%;
		/* adjust if needed */
		object-fit: cover;
		border-radius: 10px;
		cursor: pointer;
	}


	.ad-box img:hover {
		transform: scale(1.03);
	}

	/* Responsive */
	@media (max-width: 768px) {
		.ads-wrapper {
			grid-template-columns: 1fr;
		}
	}


	.clinic-booking a+a {
		margin-top: 4px;
	}

	/* Container for both sections */
	.clinic-info-sections {
		background-color: #f9fdfb;
		border: 1px solid #e3f2ed;
		border-radius: 10px;
		padding: 10px 15px;
	}

	/* Section Header */
	.section-header {
		display: flex;
		align-items: center;
		margin-bottom: 6px;
	}

	.section-icon {
		width: 18px;
		height: 18px;
		margin-right: 8px;
		opacity: 0.8;
	}

	.section-title {
		color: #00796b;
		font-size: 14px;
		font-weight: 500;
		letter-spacing: 0.3px;
	}

	/* Tag styling */
	.section-content {
		display: flex;
		flex-wrap: wrap;
		gap: 6px;
	}

	.tag-badge {
		background: #e9f7f3;
		color: #00695c;
		border: 1px solid #b2dfdb;
		border-radius: 20px;
		padding: 4px 10px;
		font-size: 12px;
		transition: all 0.3s ease;
	}

	.tag-badge:hover {
		background: #b2dfdb;
		color: #004d40;
	}

	/* View more link */
	.view-more-link {
		color: #0288d1;
		font-size: 13px;
		text-decoration: none;
		font-weight: 500;
	}

	.view-more-link:hover {
		text-decoration: underline;
	}

	.doc-bio {
		position: relative;
		margin-top: 8px;
	}

	/* Show only first 5–6 lines of bio */
	.bio-preview {
		max-height: 7.5em;
		/* roughly 5–6 lines */
		overflow: hidden;
		position: relative;
		line-height: 1.4em;
	}

	/* Soft fade effect at bottom */
	.bio-preview::after {
		content: "";
		position: absolute;
		bottom: 0;
		left: 0;
		right: 0;
		height: 2em;
		background: linear-gradient(to bottom, rgba(255, 255, 255, 0), rgba(255, 255, 255, 1));
	}

	/* View More link */
	.view-more-link {
		color: #0288d1;
		font-size: 13px;
		text-decoration: none;
		font-weight: 500;
	}

	.view-more-link:hover {
		text-decoration: underline;
		color: #01579b;
	}
</style>
<?php include_once './templates/login-check.php';
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.css">
<div class="breadcrumb-bar">
	<div class="container-fluid">
		<div class="row align-items-center">
			<div class="col-md-8 col-12">
				<nav aria-label="breadcrumb" class="page-breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
						<li class="breadcrumb-item active" aria-current="page">Search</li>
					</ol>
				</nav>
				<h2 class="breadcrumb-title"><?php echo $matchesFound; ?> matches found for Doctors In
					<?php echo htmlspecialchars(trim($selectedCity . ', ' . $selectedState, ', ') ?: 'All Locations'); ?></h2>
			</div>
			<div class="col-md-4 col-12 d-md-block d-none">
				<!-- <div class="sort-by">
					<span class="sort-title">Sort by</span>
					<span class="sortby-fliter">
						<select class="select">
							<option>Select</option>
							<option class="sorting">Rating</option>
							<option class="sorting">Popular</option>
							<option class="sorting">Latest</option>
							<option class="sorting">Free</option>
						</select>
					</span>
				</div> -->
			</div>
		</div>
	</div>
</div>
<!-- /Breadcrumb -->

<!-- Page Content -->
<div class="content">
	<div class="container-fluid">

		<div class="row">
			<div class="col-md-12 col-lg-4 col-xl-3 theiaStickySidebar">

				<!-- Search Filter -->
				<div class="card search-filter">
					<div class="card-header">
						<h4 class="card-title mb-0">Smart Filter - Doctor</h4>
					</div>
					<div class="card-body">
						<div class="filter-widget">

							<div class="input-group">

								<input type="text" class="form-control" id="inlineFormInputGroupUsername"
									placeholder="Search by name, services, speciality or category"
									value="<?php echo htmlspecialchars($searchTerm); ?>">


							</div>
						</div>

						<div class="filter-widget">
							<h4>Doctor View</h4>
							<select class="form-control" id="doctorViewType">
								<option value="all">All Doctors</option>
								<option value="live">Live Doctors</option>
							</select>
						</div>

						<div class="filter-widget">
							<h4>Select Category</h4>
							<div>
								<label class="custom_check">
									<input type="checkbox" name="category[]" value="allopathy" <?php echo in_array('allopathy', $selectedCategories, true) ? 'checked' : ''; ?>>
									<span class="checkmark"></span> Allopathy
								</label>
							</div>
							<div>
								<label class="custom_check">
									<input type="checkbox" name="category[]" value="homeopathy" <?php echo in_array('homeopathy', $selectedCategories, true) ? 'checked' : ''; ?>>
									<span class="checkmark"></span> Homeopathy
								</label>
							</div>
							<div>
								<label class="custom_check">
									<input type="checkbox" name="category[]" value="ayurvedic" <?php echo in_array('ayurvedic', $selectedCategories, true) ? 'checked' : ''; ?>>
									<span class="checkmark"></span>Ayurvedic
								</label>
							</div>
						</div>

						<div class="filter-widget">
							<h4>Select State</h4>
							<select class="form-control mb-2" id="state" required="">
								<option value="">Select state</option>
								<?php foreach ($locationsByState as $stateName => $cities): ?>
									<option value="<?php echo htmlspecialchars($stateName); ?>" <?php echo $selectedState === $stateName ? 'selected' : ''; ?>>
										<?php echo htmlspecialchars($stateName); ?>
									</option>
								<?php endforeach; ?>
							</select>
							<h4>Select City</h4>
							<select class="form-control" id="area" required=""></select>
						</div>

						<!-- <div class="filter-widget">
							<h4>Ratings</h4>
							<div>
								<label class="custom_check">
									<input type="checkbox" name="gender_type" checked>
									<span class="checkmark"></span> ⭐⭐⭐⭐⭐
								</label>
							</div>
							<div>
								<label class="custom_check">
									<input type="checkbox" name="gender_type">
									<span class="checkmark"></span> ⭐⭐⭐⭐
								</label>
							</div>
							<div>
								<label class="custom_check">
									<input type="checkbox" name="gender_type" checked>
									<span class="checkmark"></span> ⭐⭐⭐
								</label>
							</div>
							<div>
								<label class="custom_check">
									<input type="checkbox" name="gender_type">
									<span class="checkmark"></span> ⭐⭐
								</label>
							</div>
							<div>
								<label class="custom_check">
									<input type="checkbox" name="gender_type" checked>
									<span class="checkmark"></span> ⭐
								</label>
							</div>

						</div> -->
						<div class="btn-search">
							<button type="button" id="doctorSearchSubmitBtn" class="btn btn-block">Search</button>
							<button type="button" id="doctorSearchResetBtn" class="btn btn-block btn-outline-secondary mt-2">Reset</button>
						</div>
					</div>
				</div>
				<!-- /Search Filter -->

				<div class="ads-wrapper">
					<?php if (!empty($ads)) : ?>
						<?php foreach ($ads as $ad) : ?>
							<a href="<?= htmlspecialchars($ad['ad_link']) ?>" target="_blank" class="ad-box">

								<?php if ($ad['ad_format'] === 'video') : ?>
									<video
										src="admin_panel/advertisement/inc/<?= htmlspecialchars($ad['file_path']) ?>"
										muted
										autoplay
										loop
										playsinline></video>
								<?php else : ?>
									<img
										src="admin_panel/advertisement/inc/<?= htmlspecialchars($ad['file_path']) ?>"
										alt="Advertisement">
								<?php endif; ?>

							</a>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>

			</div>

			<div class="col-md-12 col-lg-8 col-xl-9" id="clinic-container">

				<?php
				date_default_timezone_set('Asia/Kolkata');
				$currentDate = date('Y-m-d');
				$currentTs   = time();

				if ($user_search_results && mysqli_num_rows($user_search_results) > 0) {

					while ($row = mysqli_fetch_assoc($user_search_results)) {

						/* ===============================
           FINAL LIVE CHECK
        ================================ */
						$isLive     = false;
						$liveClinic = '';

						$liveConsultRaw = strtolower(trim($row['liveConsult'] ?? 'off'));

						if ($liveConsultRaw === 'on') {

							// 1️⃣ clinic_mapping check
							$mapSql = "
                SELECT clinic_id
                FROM clinic_mapping
                WHERE doctor_id = {$row['id']}
                LIMIT 1
            ";
							$mapRes = mysqli_query($conn, $mapSql);

							if ($mapRes && mysqli_num_rows($mapRes) > 0) {

								// 2️⃣ schedule + time check
								$scheduleSql = "
                    SELECT ds.time_slots, c.clinic_name
                    FROM doctor_scheduling ds
                    INNER JOIN clinics c ON c.id = ds.clinic_id
                    WHERE ds.doctor_id = {$row['id']}
                      AND ds.schedule_date = '$currentDate'
                ";

								$scheduleRes = mysqli_query($conn, $scheduleSql);

								if ($scheduleRes && mysqli_num_rows($scheduleRes) > 0) {
									while ($sch = mysqli_fetch_assoc($scheduleRes)) {

										$times = json_decode($sch['time_slots'], true);
										if (!is_array($times)) continue;

										foreach ($times as $t) {
											$slotStart = strtotime("$currentDate $t");
											$slotEnd   = $slotStart + 3600;

											if ($currentTs >= $slotStart && $currentTs <= $slotEnd) {
												$isLive     = true;
												$liveClinic = $sch['clinic_name'];
												break 2;
											}
										}
									}
								}
							}
						}

						/* ===============================
           BASIC DATA
        ================================ */
						$doctorCode = base64_encode($row['doctorCode']);
						$services   = array_filter(array_map('trim', explode(',', $row['services'] ?? '')));
						$specialists = array_filter(array_map('trim', explode(',', $row['specialist'] ?? '')));

						$whatsappNumber = preg_replace('/\D/', '', $row['whatsappNumber'] ?? '');
						$message = urlencode("Hello Dr. {$row['firstName']} {$row['lastName']}, I got your contact from Clinomart. I want to talk with you about something professional.");
						$waLink  = $whatsappNumber ? "https://wa.me/$whatsappNumber?text=$message" : '#';
				?>

						<div class="card">
							<div class="card-body">
								<div class="doctor-widget">

									<div class="doc-info-left">
										<div class="doctor-img">
											<a href="doctor-profile.php?dl=<?php echo $doctorCode; ?>">
												<img src="./admin_panel/doctor/inc/<?php echo htmlspecialchars($row['doctorImg']); ?>" class="img-fluid" alt="Doctor">
											</a>
										</div>

										<div class="doc-info-cont">
											<h4 class="doc-name">
												<a href="doctor-profile.php?dl=<?php echo $doctorCode; ?>">
													<?php echo htmlspecialchars($row['doctorName']); ?>
												</a>

												<?php if ($isLive) { ?>
													<span class="live-text-badge">LIVE</span>
												<?php } ?>

												<?php if (!empty($row['verified']) && strtolower($row['verified']) === 'yes') { ?>
													<img src="https://cdn-icons-png.flaticon.com/128/6784/6784655.png"
														style="height:25px;" title="Top Doctor">
												<?php } ?>
											</h4>

											<p><strong>Doctor Code:</strong> <?php echo htmlspecialchars($row['doctorCode']); ?></p>

											<p class="doc-speciality">
												<?php echo strip_tags(
													$row['bio'],
													'<p><a><b><i><strong><em><u><br><ul><ol><li><h1><h2><h3><h4><h5><h6><span>'
												); ?>
											</p>

											<?php if ($isLive && $liveClinic) { ?>
												<p class="doc-availability">
													<span class="live-text">Live at:</span>
													<strong><?php echo htmlspecialchars($liveClinic); ?></strong>
												</p>
											<?php } ?>

											<p class="doc-location">
												<i class="fas fa-map-marker-alt"></i>
												<?php echo htmlspecialchars($row['addressLine1']); ?>
												<?php echo htmlspecialchars($row['city']); ?>
												<?php echo htmlspecialchars($row['state']); ?>
												<?php echo htmlspecialchars($row['postalCode']); ?>
											</p>

											<?php if ($services) { ?>
												<div class="clinic-section mb-3">
													<span class="section-title">Services</span>
													<div>
														<?php foreach ($services as $service) { ?>
															<span class="tag-badge"><?php echo htmlspecialchars($service); ?></span>
														<?php } ?>
													</div>
												</div>
											<?php } ?>

											<?php if ($specialists) { ?>
												<div class="clinic-section">
													<span class="section-title">Specialists</span>
													<div>
														<?php foreach ($specialists as $sp) { ?>
															<span class="tag-badge"><?php echo htmlspecialchars($sp); ?></span>
														<?php } ?>
													</div>
												</div>
											<?php } ?>

										</div>
									</div>

									<div class="doc-info-right">
										<div class="clinic-booking">
											<a class="view-pro-btn" href="doctor-profile.php?dl=<?php echo $doctorCode; ?>">View Profile</a>

											<a href="javascript:void(0);"
												class="apt-btn associated-clinics-btn"
												data-doctor-id="<?php echo (int)$row['id']; ?>">
												Associated Clinics
											</a>

											<?php if ($waLink !== '#') { ?>
												<a href="<?php echo $waLink; ?>" target="_blank"
													class="apt-btn whatsapp-btn"
													style="background:#25D366;color:#fff;margin-top:10px;">
													<i class="fab fa-whatsapp"></i> Contact
												</a>
											<?php } ?>
										</div>
									</div>

								</div>
							</div>
						</div>

					<?php
					}
				} else {
					?>
					<div class="text-center">
						<img style="height:350px;"
							src="https://img.freepik.com/premium-vector/result-found-flat-style-design-vector-stock-illustrations_848977-514.jpg"
							alt="">
					</div>
				<?php } ?>

			</div>

		</div>

	</div>

</div>
<div id="cardTemplate" class="d-none">
	<div class="card">
		<div class="card-body">
			<div class="doctor-widget">
				<div class="doc-info-left">
					<div class="doctor-img">
						<a href="doctor-profile.php">
							<img src="./admin_panel/doctor/inc/<?php echo $row['doctorImg']; ?>" class="img-fluid"
								alt="User Image">
						</a>
					</div>
					<div class="doc-info-cont">
						<h4 class="doc-name">
							<a href="doctor-profile.php"><?php echo $row['doctorName']; ?></a>
							<?php
							// Assuming you have fetched the doctor's data into $row
							$verified = $row['verified']; // Get the value of the 'verified' column

							// Check if 'verified' column is not null and is 'yes'
							if ($verified !== null && strtolower($verified) === 'yes') {
								// Display the verified image if the condition is met
								echo '<img src="https://cdn-icons-png.flaticon.com/128/6784/6784655.png" style="height:25px;" title="Top Doctor" class="img-fluid" alt="Speciality">';
							}
							?>

						</h4>
						<p><strong>Doctor Code:</strong> <?php echo htmlspecialchars($row['doctorCode']); ?></p>
						<p class="doc-speciality">
							<?php
							// Display bio with HTML tags but strip out JavaScript
							echo strip_tags($row['bio'], '<p><a><b><i><strong><em><u><br><ul><ol><li><h1><h2><h3><h4><h5><h6><span>');
							?>
						</p>



						<h5 class="doc-department"><img src="https://cdn-icons-png.flaticon.com/128/1328/1328653.png"
								class="img-fluid" alt="Speciality"><?php echo $row['category']; ?></h5>
						<div class="rating">
							<i class="fas fa-star filled"></i>
							<i class="fas fa-star filled"></i>
							<i class="fas fa-star filled"></i>
							<i class="fas fa-star filled"></i>
							<i class="fas fa-star"></i>
							<span class="d-inline-block average-rating">(17)</span>
						</div>
						<div class="clinic-details">
							<p class="doc-location"><i class="fas fa-map-marker-alt"></i>
								<?php echo $row['addressLine1']; ?> <?php echo $row['city']; ?>
								<?php echo $row['state']; ?> <?php echo $row['postalCode']; ?>
								<!-- <a href="">Get Directions</a> -->
							</p>

						</div>

						<div class="clinic-services">
							<?php
							$services = array_filter(array_map('trim', explode(',', $row['services']))); // Clean & filter services
							$specialists = array_filter(array_map('trim', explode(',', $row['specialist']))); // Clean & filter specialists
							?>

							<?php if (!empty($services)) { ?>

								<?php foreach ($services as $service) { ?>
									<span><?php echo $service; ?></span>
								<?php } ?>
							<?php } ?>

							<?php if (!empty($specialists)) { ?>

								<?php foreach ($specialists as $specialist) { ?>
									<span><?php echo $specialist; ?></span>
								<?php } ?>
							<?php } ?>
						</div>
					</div>
				</div>
				<div class="doc-info-right">
					<div class="clini-infos">
						<ul>
							<li><i class="far fa-thumbs-up"></i> 92% <i class="fas fa-info-circle" data-toggle="tooltip"
									title="Likes Ratio"></i> </li>
							<li><i class="far fa-comment"></i> 3 Comments</li>
							<li><i class="fas fa-map-marker-alt"></i> <?php echo $row['addressLine1']; ?></li>
							<li><i class="fas fa-user"></i> Individual Doctor</li>
						</ul>
					</div>
					<div class="clinic-booking">
						<a class="view-pro-btn" href="clinic-profile.php">View Profile</a>
						<a href="javascript:void(0);" class="apt-btn associated-clinics-btn"
							data-doctor-id="<?php echo $row['id']; ?>">Associated Clinics</a>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>




<?php
include 'footer.php';
?>

<div class="modal fade" id="associatedClinicsModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Associated Clinics</h5>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>

			<div class="modal-body">
				<table class="table table-hover">
					<thead>
						<tr>
							<th>Clinic</th>
							<th>Address</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody id="clinicDataBody">
						<!-- Loaded dynamically -->
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.min.js"></script>
<script>
	// Use event delegation with document selector
	// $(document).on('click', '.associated-clinics-btn', function() {
	// 	var doctorId = $(this).data('doctor-id'); // Get the doctor ID

	// 	// Make an AJAX call or check if the doctor has any associated clinics
	// 	// For demonstration purposes, we simulate that the doctor has no clinics associated.
	// 	var hasAssociatedClinics = false; // Simulate no clinics associated.

	// 	if (!hasAssociatedClinics) {
	// 		// Show SweetAlert if no clinics are associated
	// 		Swal.fire({
	// 			icon: 'info',
	// 			title: 'No Clinic Associated',
	// 			html: 'No Clinic is associated with this doctor.',
	// 			showConfirmButton: true,
	// 			confirmButtonText: 'Okay'
	// 		});
	// 	} else {
	// 		// If clinics are associated, proceed to the clinics page (replace this with actual logic)
	// 		window.location.href = './doctors-list.php?id=' + doctorId;
	// 	}
	// });

	$(document).on('click', '.associated-clinics-btn', function() {
		var doctorId = $(this).data('doctor-id'); // doctor id

		$.ajax({
			url: "ajax/fetch_associated_clinics.php",
			type: "POST",
			data: {
				doctorId: doctorId
			}, // SEND ID INSTEAD OF doctorCode
			beforeSend: function() {
				$("#clinicDataBody").html("<tr><td colspan='3'>Loading...</td></tr>");
			},
			success: function(response) {

				if (response.includes("No clinics found") ||
					response.includes("Invalid") ||
					response.includes("not found")) {

					Swal.fire({
						icon: 'info',
						title: 'No Clinic Associated',
						html: 'No clinic is associated with this doctor.',
						confirmButtonText: 'Okay'
					});

					return;
				}

				$("#clinicDataBody").html(response);
				$("#associatedClinicsModal").modal('show');
			},
			error: function() {
				Swal.fire({
					icon: 'error',
					title: 'Error',
					text: 'Something went wrong. Try again!'
				});
			}
		});
	});


	$(document).ready(function() {
		const locationsByState = <?php echo json_encode($locationsByState, JSON_UNESCAPED_UNICODE); ?>;
		const cityToState = <?php echo json_encode($cityToState, JSON_UNESCAPED_UNICODE); ?>;
		const initialState = <?php echo json_encode($selectedState, JSON_UNESCAPED_UNICODE); ?>;
		const initialCity = <?php echo json_encode($selectedCity, JSON_UNESCAPED_UNICODE); ?>;
		const isDirectOpen = <?php echo $isDirectOpen ? 'true' : 'false'; ?>;
		const stateSelect = $('#state');
		const citySelect = $('#area');
		const viewTypeSelect = $('#doctorViewType');
		const allCities = Object.keys(cityToState).sort((a, b) => a.localeCompare(b));
		let typingTimer = null;

		function populateCities(stateName, selectedCity = '') {
			citySelect.empty().append('<option value="">Select city</option>');
			const cities = (!stateName || !locationsByState[stateName]) ? allCities : locationsByState[stateName];
			cities.forEach(function(city) {
				const isSelected = selectedCity === city ? 'selected' : '';
				citySelect.append(`<option value="${city}" ${isSelected}>${city}</option>`);
			});
		}

		if (initialCity && cityToState[initialCity]) {
			stateSelect.val(cityToState[initialCity]);
		}
		populateCities(stateSelect.val() || initialState, initialCity);
		if (!citySelect.val() && initialCity) {
			citySelect.val(initialCity);
		}
		if (isDirectOpen) {
			stateSelect.val('');
			populateCities('');
			citySelect.val('');
		}

		stateSelect.on('change', function() {
			populateCities($(this).val());
			if ($('input[name="category[]"]:checked').length > 0) {
				performSearch(false);
			}
		});

		citySelect.on('change', function() {
			const city = $(this).val();
			if (city && cityToState[city]) {
				stateSelect.val(cityToState[city]);
				populateCities(stateSelect.val(), city);
			}
			if ($('input[name="category[]"]:checked').length > 0) {
				performSearch(false);
			}
		});

		// Trigger search when the button is clicked
		$('#doctorSearchSubmitBtn').on('click', function() {
			performSearch();
		});

		$('#doctorSearchResetBtn').on('click', function() {
			window.location.href = './doctor_search.php';
		});

		// Trigger search when the "Enter" key is pressed in the search input field
		$('#inlineFormInputGroupUsername').on('keypress', function(event) {
			if (event.which === 13) { // 13 is the key code for the "Enter" key
				event.preventDefault(); // Prevent default form submission
				performSearch(false);
			}
		});
		$('#inlineFormInputGroupUsername').on('input', function() {
			clearTimeout(typingTimer);
			typingTimer = setTimeout(function() {
				if ($('input[name="category[]"]:checked').length > 0 && (stateSelect.val().trim() !== '' || citySelect.val().trim() !== '')) {
					performSearch(false);
				}
			}, 500);
		});
		$('input[name="category[]"]').on('change', function() {
			if ($('input[name="category[]"]:checked').length > 0 && (stateSelect.val().trim() !== '' || citySelect.val().trim() !== '' || $('#inlineFormInputGroupUsername').val().trim() !== '')) {
				performSearch(false);
			}
		});
		viewTypeSelect.on('change', function() {
			if ($('input[name="category[]"]:checked').length > 0 && (stateSelect.val().trim() !== '' || citySelect.val().trim() !== '' || $('#inlineFormInputGroupUsername').val().trim() !== '')) {
				performSearch(false);
			}
		});

		// Function to perform the search
		function performSearch(randomize = false) {
			let selectedCategories = [];
			$('input[name="category[]"]:checked').each(function() {
				selectedCategories.push($(this).val().trim());
			});

			let searchTerm = $('#inlineFormInputGroupUsername').val().trim();
			let state = $('#state').val().trim();
			let area = $('#area').val().trim();
			let viewType = viewTypeSelect.val().trim();

			if (!randomize && selectedCategories.length === 0) {
				$.notify("Please select at least one category", "error");
				return;
			}
			if (!randomize && state === '') {
				$.notify("Please select state", "error");
				return;
			}

			let requestData = {
				categories: selectedCategories,
				search: searchTerm,
				state: state,
				city: area,
				area: area,
				view_type: viewType,
				randomize: randomize ? 1 : 0
			};

			$.ajax({
				url: 'ajax/filterData.php',
				type: 'POST',
				data: requestData,
				beforeSend: function() {
					$('#clinic-container').html(`
				<div class="text-center">
					<img src="loading.gif" alt="Loading..." style="margin-top: 150px; height: 150px;">
				</div>
			`).show();
					$('#doctorSearchSubmitBtn').text('Searching...').attr('disabled', true);
				},
				success: function(response) {
					let jsonResponse = JSON.parse(response);

					setTimeout(function() {
						if (jsonResponse.found) {
							$('#clinic-container').html(jsonResponse.html).show();
						} else {
							$('#clinic-container').html(`
						<div class="text-center">
							<img style="height:350px;" src="https://img.freepik.com/premium-vector/result-found-flat-style-design-vector-stock-illustrations_848977-514.jpg?ga=GA1.1.857499716.1701782999&semt=ais_hybrid" alt="No Results Found">
						</div>
					`).show();
						}

						// Update breadcrumb with total matches and location
						const locLabel = [jsonResponse.area, jsonResponse.state].filter(Boolean).join(', ') || 'All Locations';
						$(".breadcrumb-title").html(`${jsonResponse.totalDoctors} matches found for Doctors in ${locLabel}`);
					}, 2000);
				},
				error: function(xhr, status, error) {
					$.notify("An error occurred while fetching clinics. Please try again.", "error");
				},
				complete: function() {
					$('#doctorSearchSubmitBtn').text('Search').attr('disabled', false);
				}
			});
		}

		if (isDirectOpen && navigator.geolocation) {
			navigator.geolocation.getCurrentPosition(function(position) {
				const lat = position.coords.latitude;
				const lon = position.coords.longitude;
				fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&zoom=10&addressdetails=1`)
					.then(res => res.json())
					.then(data => {
						const addr = data && data.address ? data.address : {};
						const state = (addr.state || '').trim();
						const city = (addr.city || addr.town || addr.county || '').trim();
						if (state) {
							stateSelect.val(state);
							populateCities(state, city);
							if (city) {
								citySelect.val(city);
							}
						}
						performSearch(true);
					})
					.catch(() => {
						performSearch(true);
					});
			}, function() {
				// Permission denied / unavailable -> keep server-side random initial results.
			});
		}

	});
</script>
