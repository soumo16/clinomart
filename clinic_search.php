<?php
include 'header.php';
include('config/config.php');
include_once './templates/login-check.php';
include_once './templates/search-helpers.php';






// Check if clinic_order column exists, if not add it
$checkColumn = "SHOW COLUMNS FROM clinics LIKE 'clinic_order'";
$columnResult = mysqli_query($conn, $checkColumn);
if (mysqli_num_rows($columnResult) == 0) {
	$addColumn = "ALTER TABLE clinics ADD COLUMN clinic_order INT DEFAULT 999 AFTER id";
	if (mysqli_query($conn, $addColumn)) {
		$initOrder = "UPDATE clinics SET clinic_order = 999 WHERE status = 'approved' AND clinic_order IS NULL";
		mysqli_query($conn, $initOrder);
	}
}

/* ===================== READ URL PARAMS ===================== */
$type = isset($_GET['type']) ? strtolower(trim($_GET['type'])) : '';

/* ===================== DECODE SEARCH DATA ===================== */
$encodedData = $_GET['dl'] ?? '';
$decodedData = base64_decode($encodedData);
$data = json_decode($decodedData, true);
if (!is_array($data)) {
	$data = [];
}

$locationData = build_serviceable_locations($conn);
$locationsByState = $locationData['states'];
$cityToState = $locationData['city_to_state'];

$searchTerm = trim((string)($_GET['q'] ?? $_GET['search'] ?? $data['q'] ?? $data['term'] ?? ''));
$selectedState = trim((string)($_GET['state'] ?? $data['state'] ?? ''));
$selectedCity = trim((string)($_GET['city'] ?? $_GET['area'] ?? $data['area'] ?? $data['city'] ?? ''));

if ($selectedCity !== '' && isset($cityToState[$selectedCity])) {
	$selectedState = $cityToState[$selectedCity];
}

/* ===================== USER PINCODE ===================== */
$user_id = $_SESSION['user_id'] ?? 0;
$user_pincode = null;

$speciality = '';

if (isset($_GET['speciality']) && $_GET['speciality'] !== '') {
	// URL-safe → normal text
	$speciality = strtolower(trim($_GET['speciality']));
}

$incomingCategories = $data['categories'] ?? [];
$hasCategoryInput = is_array($incomingCategories) && !empty($incomingCategories);
$hasCategoryHints = ($type !== '' || $searchTerm !== '' || $speciality !== '' || $hasCategoryInput);
$selectedCategories = $hasCategoryHints ? infer_categories_from_inputs($type, $searchTerm . ' ' . $speciality, $incomingCategories) : [];
$isDirectOpen = ($searchTerm === '' && $selectedState === '' && $selectedCity === '' && !$hasCategoryInput && $type === '' && $speciality === '');


$pincodeRes = mysqli_query(
	$conn,
	"SELECT zipcode FROM patients WHERE patient_id = '$user_id'"
);

if ($pincodeRes && mysqli_num_rows($pincodeRes) > 0) {
	$user_pincode = mysqli_fetch_assoc($pincodeRes)['zipcode'];
}

if (empty($user_pincode)) {
	echo '<script>window.location.href="profile-settings.php?missingData=pincode";</script>';
	exit;
}

/* ===================== BASE QUERY ===================== */
$query = "
    SELECT *,
           ABS(
               (CASE
                    WHEN postalCode REGEXP '^[0-9]+$' THEN CAST(postalCode AS SIGNED)
                    ELSE $user_pincode
                END) - $user_pincode
           ) AS pincode_distance
    FROM clinics
    WHERE status = 'approved'
";

/* ===================== CATEGORY FILTER ===================== */
if (!empty($selectedCategories)) {
	$catFilters = [];
	foreach ($selectedCategories as $cat) {
		$safeCat = mysqli_real_escape_string($conn, $cat);
		if ($safeCat === 'ayurvedic' || $safeCat === 'ayurveda') {
			$catFilters[] = "(LOWER(category) LIKE '%ayurvedic%' OR LOWER(category) LIKE '%ayurveda%')";
		} else {
			$catFilters[] = "LOWER(category) LIKE '%$safeCat%'";
		}
	}
	$query .= " AND (" . implode(" OR ", $catFilters) . ")";
}


/* ===================== SEARCH FILTER ===================== */
/* ===============================
   TEXT SEARCH FILTER
================================ */
if (!empty($searchTerm)) {
	$safeSearch = mysqli_real_escape_string($conn, $searchTerm);
	$query .= "
        AND (
            clinic_name LIKE '%$safeSearch%' OR
            services LIKE '%$safeSearch%' OR
            specialist LIKE '%$safeSearch%' OR
            category LIKE '%$safeSearch%'
        )
    ";
}

/* ===============================
   SPECIALITY FILTER (FROM URL)
================================ */
if (!empty($speciality)) {
	$safeSpeciality = mysqli_real_escape_string($conn, strtolower($speciality));
	$query .= "
        AND (
            LOWER(specialist) LIKE '%$safeSpeciality%' OR
            LOWER(category) LIKE '%$safeSpeciality%'
        )
    ";
}

/* ===================== ORDER ===================== */
if ($isDirectOpen) {
	$query .= " ORDER BY RAND() ";
} else {
	$query .= "
    ORDER BY
      CASE
        WHEN '" . mysqli_real_escape_string($conn, $selectedState) . "' != '' AND '" . mysqli_real_escape_string($conn, $selectedCity) . "' != '' AND city = '" . mysqli_real_escape_string($conn, $selectedCity) . "' AND state = '" . mysqli_real_escape_string($conn, $selectedState) . "' THEN 0
        WHEN '" . mysqli_real_escape_string($conn, $selectedState) . "' != '' AND state = '" . mysqli_real_escape_string($conn, $selectedState) . "' AND ABS((CASE WHEN postalCode REGEXP '^[0-9]+$' THEN CAST(postalCode AS SIGNED) ELSE $user_pincode END) - $user_pincode) <= 20 THEN 1
        WHEN '" . mysqli_real_escape_string($conn, $selectedState) . "' != '' AND state = '" . mysqli_real_escape_string($conn, $selectedState) . "' THEN 2
        ELSE 3
      END ASC,
      CASE
        WHEN clinic_order REGEXP '^[0-9]+$' AND CAST(clinic_order AS UNSIGNED) > 0 AND CAST(clinic_order AS UNSIGNED) <= 20 THEN 0
        ELSE 1
      END ASC,
      CASE
        WHEN clinic_order REGEXP '^[0-9]+$' AND CAST(clinic_order AS UNSIGNED) > 0 AND CAST(clinic_order AS UNSIGNED) <= 20 THEN CAST(clinic_order AS UNSIGNED)
        ELSE 999999
      END ASC,
      pincode_distance ASC,
      clinic_name ASC
";
}

/* ===================== EXECUTE ===================== */
$user_search_results = mysqli_query($conn, $query);
$matchesFound = $user_search_results ? mysqli_num_rows($user_search_results) : 0;
?>

<?php include_once './templates/login-check.php';
?>

<?php
$banner = null;

$sql = "
    SELECT file_path, ad_link 
    FROM advertisements 
    WHERE ad_type = 'banner' 
      AND status = 'active'
    ORDER BY created_at DESC 
    LIMIT 1
";

$res = mysqli_query($conn, $sql);
if ($res && mysqli_num_rows($res) > 0) {
	$banner = mysqli_fetch_assoc($res);
}


?>

<?php

$ads = [];

// detect current page
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
//
$currentPage = ($currentPage === 'clinic_search') ? 'clinic_list' : $currentPage;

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
		padding: 2px 6px;
		font-size: 11px;
		font-weight: 700;
		color: #dc3545;
		border: 1px solid #dc3545;
		border-radius: 4px;
		text-transform: uppercase;
		vertical-align: middle;
		width: 38px;
		color: #dc3545;
	}





	.clinic-gallery img {
		width: 65px;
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
</style>
<style>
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


	.banner-img {
		width: 100%;
		object-fit: cover;
		border-radius: 10px;
		cursor: pointer;
		margin: 25px 0;
		/* top & bottom gap */
	}
</style>


</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />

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
				<h2 class="breadcrumb-title"><?php echo $matchesFound; ?> matches found for Clinics In
					<?php echo htmlspecialchars(trim($selectedCity . ', ' . $selectedState, ', ') ?: 'All Locations'); ?>
				</h2>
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
						<h4 class="card-title mb-0">Smart Filter - Clinics</h4>
					</div>
					<div class="card-body">
						<div class="filter-widget">

							<div class="input-group">

								<input type="text" class="form-control" id="inlineFormInputGroupUsername"
									placeholder="Search Clinic Or Doctor Or Speciality"
									value="<?php echo htmlspecialchars($searchTerm); ?>">
								<!-- <div class="input-group-prepend">
									<div class="input-group-text"><i class="fa fa-search" aria-hidden="true"></i></div>
								</div> -->

							</div>
						</div>

						<div class="filter-widget">
							<h4>Select Category</h4>
							<div>
								<label class="custom_check">
									<input type="checkbox" name="category[]" value="allopathy"
										<?php echo in_array('allopathy', $selectedCategories, true) ? 'checked' : ''; ?>>
									<span class="checkmark"></span> Allopathy
								</label>
							</div>

							<div>
								<label class="custom_check">
									<input type="checkbox" name="category[]" value="homeopathy"
										<?php echo in_array('homeopathy', $selectedCategories, true) ? 'checked' : ''; ?>>
									<span class="checkmark"></span> Homeopathy
								</label>
							</div>

							<div>
								<label class="custom_check">
									<input type="checkbox" name="category[]" value="ayurvedic"
										<?php echo in_array('ayurvedic', $selectedCategories, true) ? 'checked' : ''; ?>>
									<span class="checkmark"></span> Ayurvedic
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


						<div class="btn-search">
							<button type="button" class="btn btn-block">Search</button>
							<button type="button" id="clinicSearchResetBtn" class="btn btn-block btn-outline-secondary mt-2">Reset</button>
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

			<div class="col-md-12 col-lg-8 col-xl-9 " id="clinic-container">

				<!-- Doctor Widget -->
				<?php
				if ($user_search_results && mysqli_num_rows($user_search_results) > 0) {
					$matchesFound = mysqli_num_rows($user_search_results);

					// Iterate over results to calculate match percentages
					while ($row = mysqli_fetch_assoc($user_search_results)) {
						// Calculate the match percentage for each result
						$match_percentage = 0;

						if (!empty($searchTerm)) {
							// Check matching percentage based on occurrences of the search term in key fields
							$fields_to_check = ['clinic_name', 'bio', 'services', 'specialist', 'category'];
							$total_match_score = 0;

							foreach ($fields_to_check as $field) {
								$field_value = strtolower($row[$field]);
								$searchTermLower = strtolower($searchTerm);
								similar_text($field_value, $searchTermLower, $match);
								$total_match_score += $match; // Add the match score
							}

							// Average match percentage across all fields
							$match_percentage = $total_match_score / count($fields_to_check);
						}

						// Only display doctors who have a match percentage of 80% or more

				?>
						<div class="card">
							<div class="card-body">
								<div class="doctor-widget">
									<div class="doc-info-left">
										<div class="doctor-img">
											<a href="clinic-profile.php?dl=<?php echo base64_encode($row['clinicCode']); ?>">
												<img src="./admin_panel/onboardings/inc/<?php echo htmlspecialchars($row['clinicImg']); ?>"
													class="img-fluid main-clinic-img" alt="Clinic Image">
											</a>

											<?php
											// Unique Fancybox gallery ID for each clinic
											$galleryId = "clinicGallery_" . $row['clinicCode'];

											// Fetch extra images from DB
											$extraImages = [];

											if (!empty($row['additional_images'])) {
												$decoded = json_decode($row['additional_images'], true);

												if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
													$extraImages = array_map('trim', $decoded);
												}
											}
											?>

											<div class="row clinic-gallery mt-2">
												<!-- Main Image -->
												<div class="col-6">
													<a href="./admin_panel/onboardings/inc/<?php echo htmlspecialchars($row['clinicImg']); ?>"
														data-fancybox="<?php echo $galleryId; ?>">
														<img src="./admin_panel/onboardings/inc/<?php echo htmlspecialchars($row['clinicImg']); ?>"
															class="gallery-thumb" alt="Clinic Image">
													</a>
												</div>

												<!-- Additional Images -->
												<?php foreach ($extraImages as $img): ?>
													<div class="col-6 mt-2">
														<a href="./admin_panel/onboardings/inc/<?php echo htmlspecialchars($img); ?>"
															data-fancybox="<?php echo $galleryId; ?>">
															<img src="./admin_panel/onboardings/inc/<?php echo htmlspecialchars($img); ?>"
																class="gallery-thumb" alt="Additional Image">
														</a>
													</div>
												<?php endforeach; ?>
											</div>
										</div>

										<div class="doc-info-cont">
											<h4 class="doc-name">
												<a
													href="clinic-profile.php?dl=<?php echo base64_encode($row['clinicCode']); ?>"><?php echo $row['clinic_name']; ?></a>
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
											<p><strong>Clinic Code:</strong> <?php echo htmlspecialchars($row['clinicCode']); ?>
											</p>
											<?php
											$clinicLink = "clinic-profile.php?dl=" . base64_encode($row['clinicCode']);
											$bio = strip_tags($row['bio'], '<p><a><b><i><strong><em><u><br><ul><ol><li><h1><h2><h3><h4><h5><h6><span>');
											?>

											<div class="doc-bio">
												<div class="bio-preview">
													<?php echo $bio; ?>
												</div>
												<?php if (str_word_count(strip_tags($bio)) > 30) { // show 'View More' if bio is long 
												?>
													<a href="<?php echo $clinicLink; ?>"
														class="view-more-link mt-2 d-inline-block">View More</a>
												<?php } ?>
											</div>





											<div class="rating d-none">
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

											<?php
											$services = array_filter(array_map('trim', explode(',', $row['services'] ?? '')));
											$specialists = array_filter(array_map('trim', explode(',', $row['specialist'] ?? '')));
											$clinicLink = "clinic-profile.php?dl=" . base64_encode($row['clinicCode']);
											?>

											<div class="clinic-info-sections mt-0">

												<!-- Services Section -->
												<?php if (!empty($services)) { ?>
													<div class="clinic-section mb-3">
														<div class="section-header">
															<span class="section-title">Services</span>
														</div>
														<div class="section-content">
															<?php foreach ($services as $service) { ?>
																<span
																	class="tag-badge"><?php echo htmlspecialchars(stripslashes($service)); ?></span>
															<?php } ?>
														</div>
													</div>
												<?php } ?>

												<!-- Specialists Section -->
												<?php if (!empty($specialists)) { ?>
													<div class="clinic-section">
														<div class="section-header">
															<span class="section-title">Specialists</span>
														</div>
														<div class="section-content">
															<?php foreach ($specialists as $specialist) { ?>
																<span
																	class="tag-badge"><?php echo htmlspecialchars(stripslashes($specialist)); ?></span>
															<?php } ?>
														</div>
													</div>
												<?php } ?>

											</div>




										</div>

									</div>
									<div class="doc-info-right">
										<div class="clini-infos">
											<ul>
												<!-- <li><i class="far fa-thumbs-up"></i> 92% <i class="fas fa-info-circle"
														data-toggle="tooltip" title="Likes Ratio"></i> </li>
												<li><i class="far fa-comment"></i> 3 Comments</li> -->
												<li><img style="height: 20px;"
														src="https://cdn-icons-png.flaticon.com/128/1328/1328653.png"
														class="img-fluid" alt="Speciality">&nbsp;<?php echo $row['category']; ?>
												</li>
												<li><?php echo $row['addressLine1']; ?> <?php echo $row['city']; ?>
													<?php echo $row['state']; ?> <?php echo $row['postalCode']; ?>
												</li>
											</ul>
										</div>
										<div class="clinic-booking">
											<a class="view-pro-btn" target="_blank"
												href="clinic-profile.php?dl=<?php echo base64_encode($row['clinicCode']); ?>">View
												Profile</a>
											<?php if (!empty($row['latitude']) && !empty($row['longitude'])): ?>
												<a class="apt-btn " target="_blank"
													href="https://www.google.com/maps?q=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>">
													<i class="fa fa-map-marker" aria-hidden="true"></i> Address
												</a>
											<?php endif; ?>

											<a class="view-pro-btn view-doctors" type="button"
												data-code="<?php echo base64_encode($row['clinicCode']); ?>">
												View Doctors
											</a>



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
							src="https://img.freepik.com/premium-vector/result-found-flat-style-design-vector-stock-illustrations_848977-514.jpg?ga=GA1.1.857499716.1701782999&semt=ais_hybrid"
							alt="">
					</div>
				<?php
				}
				?>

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
							<img src="./admin_panel/onboardings/inc/<?php echo $row['doctorImg']; ?>" class="img-fluid"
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
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>

<div class="modal fade" id="doctorsModal" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">

			<div class="modal-header">
				<h5 class="modal-title">Doctors List</h5>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>

			<div class="modal-body">
				<table class="table table-hover">
					<thead>
						<tr>
							<th>Doctor</th>
							<th>Category</th>
							<th>Fees</th>
							<th>Schedule</th>


							<th>Action</th>
						</tr>
					</thead>
					<tbody id="doctorListBody"></tbody>
				</table>
			</div>

		</div>
	</div>
</div>

<div class="modal fade" id="scheduleModal" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">

			<div class="modal-header bg-info text-white">
				<h5 class="modal-title" id="scheduleDoctorName"></h5>
				<button type="button" class="close text-white" data-dismiss="modal">×</button>
			</div>

			<div class="modal-body">

				<div id="scheduleContainer" class="p-2">
					<!-- Dynamic schedule here -->
				</div>

			</div>

		</div>
	</div>
</div>



<script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.min.js"></script>
<script>
	// Use event delegation with document selector
	$(document).on('click', '.associated-clinics-btn', function() {
		var doctorId = $(this).data('doctor-id'); // Get the doctor ID

		// Make an AJAX call or check if the doctor has any associated clinics
		// For demonstration purposes, we simulate that the doctor has no clinics associated.
		var hasAssociatedClinics = false; // Simulate no clinics associated.

		if (!hasAssociatedClinics) {
			// Show SweetAlert if no clinics are associated
			Swal.fire({
				icon: 'info',
				title: 'No Clinic Associated',
				html: 'No Clinic is associated with this doctor.',
				showConfirmButton: true,
				confirmButtonText: 'Okay'
			});
		} else {
			// If clinics are associated, proceed to the clinics page (replace this with actual logic)
			window.location.href = './doctors-list.php?id=' + doctorId;
		}
	});

	$(document).on("click", ".view-schedule-btn", function() {

		const doctorName = $(this).data("name");
		let schedule = {};

		try {
			schedule = JSON.parse($(this).attr("data-schedule"));
		} catch (e) {
			console.error("Invalid JSON:", e);
		}

		$("#scheduleDoctorName").text(doctorName);

		let html = "";

		if (Object.keys(schedule).length === 0) {

			html = `
			<div class="alert alert-warning text-center">
				No schedule available.
			</div>
		`;

		} else {

			Object.entries(schedule)
				.sort((a, b) => {
					const [d1, m1, y1] = a[0].split("-").map(Number);
					const [d2, m2, y2] = b[0].split("-").map(Number);
					return new Date(y1, m1 - 1, d1) - new Date(y2, m2 - 1, d2);
				})
				.forEach(([date, slots]) => {

					html += `
					<div class="mb-3">
						<h6 class="font-weight-bold mb-2">
							<i class="far fa-calendar-alt mr-1 text-primary"></i> ${date}
						</h6>
						<div>
				`;

					slots.forEach(slot => {
						html += `<span class="badge badge-success m-1">${slot}</span>`;
					});

					html += `
						</div>
					</div>
					<hr>
				`;
				});
		}

		$("#scheduleContainer").html(html);
		$("#scheduleModal").modal("show");
	});


	$(document).ready(function() {
		const locationsByState = <?php echo json_encode($locationsByState, JSON_UNESCAPED_UNICODE); ?>;
		const cityToState = <?php echo json_encode($cityToState, JSON_UNESCAPED_UNICODE); ?>;
		const initialState = <?php echo json_encode($selectedState, JSON_UNESCAPED_UNICODE); ?>;
		const initialCity = <?php echo json_encode($selectedCity, JSON_UNESCAPED_UNICODE); ?>;
		const isDirectOpen = <?php echo $isDirectOpen ? 'true' : 'false'; ?>;
		const stateSelect = $('#state');
		const citySelect = $('#area');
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

		$('.btn-search button').on('click', function() {
			performSearch(false);
		});

		$('#clinicSearchResetBtn').on('click', function() {
			window.location.href = './clinic_search.php';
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

		function performSearch(randomize = false) {

			let selectedCategories = [];

			$('input[name="category[]"]:checked').each(function() {
				selectedCategories.push($(this).val());
			});

			let searchTerm = $('#inlineFormInputGroupUsername').val()?.trim() || '';
			let state = $('#state').val()?.trim() || '';
			let area = $('#area').val()?.trim() || '';

			if (!randomize && selectedCategories.length === 0) {
				$.notify("Please select at least one category", "error");
				return;
			}

			if (!randomize && state === '') {
				$.notify("Please select state", "error");
				return;
			}

			$.ajax({
				url: 'ajax/ClinicfilterData.php',
				type: 'POST',
				data: {
					categories: selectedCategories,
					search: searchTerm,
					state: state,
					city: area,
					area: area,
					randomize: randomize ? 1 : 0
				},
				beforeSend: function() {
					$('#clinic-container').html(`
                    <div class="text-center">
                        <img src="loading.gif" style="margin-top:150px;height:150px;">
                    </div>
                `);

					$('.btn-search button').text('Searching...').prop('disabled', true);
				},
				success: function(response) {
					let jsonResponse = JSON.parse(response);

					setTimeout(function() {
						if (jsonResponse.found) {
							$('#clinic-container').html(jsonResponse.html);
						} else {
							$('#clinic-container').html(`
                            <div class="text-center">
                                <img style="height:350px;" src="https://img.freepik.com/premium-vector/result-found-flat-style-design-vector-stock-illustrations_848977-514.jpg">
                            </div>
                        `);
						}

						const locLabel = [jsonResponse.area, jsonResponse.state].filter(Boolean).join(', ') || 'All Locations';
						$(".breadcrumb-title").html(
							`${jsonResponse.totalDoctors} matches found for Clinics in ${locLabel}`
						);
					}, 1000);
				},
				error: function() {
					$.notify("An error occurred while fetching clinics.", "error");
				},
				complete: function() {
					$('.btn-search button').text('Search').prop('disabled', false);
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
				// Permission denied/unavailable: keep server-side random results.
			});
		}
	});




	$(document).on("click", ".view-doctors", function() {

		var clinicCode = $(this).data("code");

		$.ajax({
			url: "ajax/fetch_doctors.php",
			type: "POST",
			data: {
				clinicCode: clinicCode
			},

			success: function(response) {

				// Insert rows into modal table
				$("#doctorListBody").html(response);

				// Show modal
				$("#doctorsModal").modal("show");
			}
		});

	});
</script>

<script>
	document.addEventListener('click', function(e) {
		if (e.target.closest('.book-btn')) {
			e.preventDefault();

			const btn = e.target.closest('.book-btn');
			const doctorName = btn.getAttribute('data-name') || 'This service';

			Swal.fire({
				icon: 'info',
				title: 'Service Unavailable',
				text: doctorName + ' booking is not available right now.',
				confirmButtonText: 'OK',
				confirmButtonColor: '#3085d6'
			});
		}
	});
</script>
