<?php
include 'header.php';
include('config/config.php');
include_once './templates/login-check.php';

$encodedData = $_GET['dl'] ?? '';
$decodedData = base64_decode($encodedData);

// Decode JSON data
$data = json_decode($decodedData, true);
$area = $data['area'] ?? 'Bankura'; // Get the area from the decoded data
$searchTerm = $data['term'] ?? ''; // Get the search term (e.g., "doc")

// Print the decoded data for debugging
// print_r($data);

// Get the logged-in user's pincode
$user_id = $_SESSION['user_id'] ?? 0;
$user_pincode_query = "SELECT zipcode FROM patients WHERE patient_id = '$user_id'";
$user_pincode_result = mysqli_query($conn, $user_pincode_query);

if ($user_pincode_result && mysqli_num_rows($user_pincode_result) > 0) {
	$user_pincode = mysqli_fetch_assoc($user_pincode_result)['zipcode'];
} else {
	$user_pincode = null; // Default in case no pincode is found
}
if (empty($user_pincode)) {
	echo '<script>
        window.location.href = "profile-settings.php?missingData=pincode";
    </script>';
	exit;
}

// Base query to fetch doctor details based on the area
$query = "
    SELECT *, ABS(postalCode - $user_pincode) AS pincode_distance 
    FROM clinics 
    WHERE city = '$area' AND status = 'approved'
";

// If search term is provided, add a dynamic search condition
if (!empty($searchTerm)) {
	$query .= "
        AND (
            clinic_name LIKE '%$searchTerm%' OR
            bio LIKE '%$searchTerm%' OR
            services LIKE '%$searchTerm%' OR
            specialist LIKE '%$searchTerm%' OR
            category LIKE '%$searchTerm%'
        )
    ";
}

// Order the results by pincode proximity
$query .= "
    ORDER BY (postalCode = $user_pincode) DESC, pincode_distance ASC
";

$user_search_results = mysqli_query($conn, $query);

// Fetch and display the results

$result = mysqli_query($conn, $query);
$matchesFound = mysqli_num_rows($user_search_results);

?>
<?php include_once './templates/login-check.php';
?>
<style>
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
				<h2 class="breadcrumb-title"><?php echo $matchesFound; ?> matches found for Clinics In <?php echo $area; ?></h2>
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

								<input type="text" class="form-control" id="inlineFormInputGroupUsername" placeholder="Search Clinic Or Doctor Or Speciality">
								<!-- <div class="input-group-prepend">
									<div class="input-group-text"><i class="fa fa-search" aria-hidden="true"></i></div>
								</div> -->

							</div>
						</div>

						<div class="filter-widget">
							<h4>Select Category</h4>
							<div>
								<label class="custom_check">
									<input type="checkbox" name="select_specialist" checked>
									<span class="checkmark"></span> Allopathy
								</label>
							</div>
							<div>
								<label class="custom_check">
									<input type="checkbox" name="select_specialist" checked>
									<span class="checkmark"></span> Homeopathy
								</label>
							</div>
							<div>
								<label class="custom_check">
									<input type="checkbox" name="select_specialist" checked>
									<span class="checkmark"></span>Ayurvedic
								</label>
							</div>
						</div>

						<div class="filter-widget">
							<h4>Select City</h4>
							<select class="form-control" id="area" required="">
								<option value="Alipurduar">Alipurduar</option>
								<option value="Bankura" selected>Bankura</option>
								<option value="Birbhum">Birbhum</option>
								<option value="Cooch Behar">Cooch Behar</option>
								<option value="Dakshin Dinajpur">Dakshin Dinajpur</option>
								<option value="Darjeeling">Darjeeling</option>
								<option value="Hooghly">Hooghly</option>
								<option value="Howrah">Howrah</option>
								<option value="Jalpaiguri">Jalpaiguri</option>
								<option value="Jhargram">Jhargram</option>
								<option value="Kalimpong">Kalimpong</option>
								<option value="Kolkata">Kolkata</option>
								<option value="Malda">Malda</option>
								<option value="Murshidabad">Murshidabad</option>
								<option value="Nadia">Nadia</option>
								<option value="North 24 Parganas">North 24 Parganas</option>
								<option value="Paschim Bardhaman">Paschim Bardhaman</option>
								<option value="Paschim Medinipur">Paschim Medinipur</option>
								<option value="Purba Bardhaman">Purba Bardhaman</option>
								<option value="Purba Medinipur">Purba Medinipur</option>
								<option value="Purulia">Purulia</option>
								<option value="South 24 Parganas">South 24 Parganas</option>
								<option value="Uttar Dinajpur">Uttar Dinajpur</option>
							</select>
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
							<button type="button" class="btn btn-block">Search</button>
						</div>
					</div>
				</div>
				<!-- /Search Filter -->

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
												<img src="./admin_panel/onboardings/inc/<?php echo $row['clinicImg']; ?>"
													class="img-fluid" alt="User Image">
											</a>
											
										</div>
										<div class="doc-info-cont">
											<h4 class="doc-name">
												<a href="clinic-profile.php?dl=<?php echo base64_encode($row['clinicCode']); ?>"><?php echo $row['clinic_name']; ?></a>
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
											<p><strong>Clinic Code:</strong> <?php echo htmlspecialchars($row['clinicCode']); ?></p>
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
													<a href="<?php echo $clinicLink; ?>" class="view-more-link mt-2 d-inline-block">View More</a>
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
													<?php echo $row['addressLine1']; ?> <?php echo $row['city']; ?> <?php echo $row['state']; ?> <?php echo $row['postalCode']; ?>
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
																<span class="tag-badge"><?php echo htmlspecialchars(stripslashes($service)); ?></span>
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
																<span class="tag-badge"><?php echo htmlspecialchars(stripslashes($specialist)); ?></span>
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
												<li><img style="height: 20px;" src="https://cdn-icons-png.flaticon.com/128/1328/1328653.png"
														class="img-fluid" alt="Speciality">&nbsp;<?php echo $row['category']; ?> </li>
												<li><?php echo $row['addressLine1']; ?> <?php echo $row['city']; ?> <?php echo $row['state']; ?> <?php echo $row['postalCode']; ?></li>
											</ul>
										</div>
										<div class="clinic-booking">
											<a class="view-pro-btn" target="_blank" href="clinic-profile.php?dl=<?php echo base64_encode($row['clinicCode']); ?>">View Profile</a>
											<?php if (!empty($row['latitude']) && !empty($row['longitude'])): ?>
												<a class="apt-btn " target="_blank"
													href="https://www.google.com/maps?q=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>">
													<i class="fa fa-map-marker" aria-hidden="true"></i> Address
												</a>
											<?php endif; ?>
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
						<img style="height:350px;" src="https://img.freepik.com/premium-vector/result-found-flat-style-design-vector-stock-illustrations_848977-514.jpg?ga=GA1.1.857499716.1701782999&semt=ais_hybrid" alt="">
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
							<img src="./admin_panel/onboardings/inc/<?php echo $row['doctorImg']; ?>"
								class="img-fluid" alt="User Image">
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
								<?php echo $row['addressLine1']; ?> <?php echo $row['city']; ?> <?php echo $row['state']; ?> <?php echo $row['postalCode']; ?>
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
							<li><i class="far fa-thumbs-up"></i> 92% <i class="fas fa-info-circle"
									data-toggle="tooltip" title="Likes Ratio"></i> </li>
							<li><i class="far fa-comment"></i> 3 Comments</li>
							<li><i class="fas fa-map-marker-alt"></i> <?php echo $row['addressLine1']; ?></li>
							<li><i class="fas fa-user"></i> Individual Doctor</li>
						</ul>
					</div>
					<div class="clinic-booking">
						<a class="view-pro-btn" href="clinic-profile.php">View Profile</a>
						<a href="javascript:void(0);" class="apt-btn associated-clinics-btn" data-doctor-id="<?php echo $row['id']; ?>">Associated Clinics</a>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>

<?php
include 'footer.php';
?>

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
	$(document).ready(function() {
		// Trigger search when the button is clicked
		$('.btn-search').on('click', function() {
			performSearch();
		});

		// Trigger search when the "Enter" key is pressed in the search input field
		$('#inlineFormInputGroupUsername').on('keypress', function(event) {
			if (event.which === 13) { // 13 is the key code for the "Enter" key
				event.preventDefault(); // Prevent default form submission
				performSearch();
			}
		});

		// Function to perform the search
		function performSearch() {
			// Collect selected categories
			let selectedCategories = [];
			$('input[name="select_specialist"]:checked').each(function() {
				selectedCategories.push($(this).parent().text().trim());
			});

			// Get the search term
			let searchTerm = $('#inlineFormInputGroupUsername').val().trim();

			// Get the area from PHP variable
			let area = $('#area').val().trim();

			// Validate category selection
			if (selectedCategories.length === 0) {
				$.notify("Please select at least one category", "error");
				return; // Stop further execution
			}
			if (area == '') {
				$.notify("Please select area", "error");
				return; // Stop further execution
			}

			// Prepare data for AJAX request
			let requestData = {
				categories: selectedCategories,
				search: searchTerm,
				area: area
			};

			// Make the AJAX request
			$.ajax({
				url: 'ajax/ClinicfilterData.php',
				type: 'POST',
				data: requestData,
				beforeSend: function() {
					// Show the loader GIF before the request
					$('#clinic-container').html(`
                    <div class="text-center">
                        <img src="loading.gif" alt="Loading..." style="    margin-top: 150px;
    height: 150px;">
                    </div>
                `).show();
					// Optional: Show a loading spinner or message
					$('.btn-search button').text('Searching...').attr('disabled', true);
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
						$(".breadcrumb-title").html(`${jsonResponse.totalDoctors} matches found for Clinics in ${jsonResponse.area}`);
					}, 2000);
				},
				error: function(xhr, status, error) {
					// Notify error
					$.notify("An error occurred while fetching clinics. Please try again.", "error");
				},
				complete: function() {
					// Reset the button
					$('.btn-search button').text('Search').attr('disabled', false);
				}
			});
		}
	});
</script>