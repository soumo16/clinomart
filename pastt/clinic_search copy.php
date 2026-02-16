<?php
include 'header.php';
include('config/config.php');

$encodedData = $_GET['dl'] ?? '';
$decodedData = base64_decode($encodedData);

// Decode JSON data
$data = json_decode($decodedData, true);
$area = $data['area'] ?? 'Kolkata'; // Get the area from the decoded data

// Get the logged-in user's pincode
$user_id = $_SESSION['user_id'] ?? 0;
$user_pincode_query = "SELECT zipcode FROM patients WHERE patient_id = '$user_id'";
// echo $user_pincode_query;
$user_pincode_result = mysqli_query($conn, $user_pincode_query);

if ($user_pincode_result && mysqli_num_rows($user_pincode_result) > 0) {
	$user_pincode = mysqli_fetch_assoc($user_pincode_result)['zipcode'];
} else {
	$user_pincode = null; // Default in case no pincode is found
}

// Query to fetch details from onboardings table sorted by pincode proximity
$query = "
    SELECT *, 
           ABS(pincode - $user_pincode) AS pincode_distance 
    FROM onboardings 
    WHERE area = '$area' AND status = 'active' 
    ORDER BY (pincode = $user_pincode) DESC, pincode_distance ASC
";

$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
	$matchesFound = mysqli_num_rows($result);
} else {
	$matchesFound = 0;
}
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
				<h2 class="breadcrumb-title"><?php echo $matchesFound; ?> matches found for : Clinics In <?php echo $area; ?></h2>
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
						<h4 class="card-title mb-0">Smart Filter</h4>
					</div>
					<div class="card-body">
						<div class="filter-widget">

							<div class="input-group">

								<input type="text" class="form-control" id="inlineFormInputGroupUsername" placeholder="Search Clinic Or Doctor">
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
								<option value="Bankura">Bankura</option>
								<option value="Birbhum">Birbhum</option>
								<option value="Cooch Behar">Cooch Behar</option>
								<option value="Dakshin Dinajpur">Dakshin Dinajpur</option>
								<option value="Darjeeling">Darjeeling</option>
								<option value="Hooghly">Hooghly</option>
								<option value="Howrah">Howrah</option>
								<option value="Jalpaiguri">Jalpaiguri</option>
								<option value="Jhargram">Jhargram</option>
								<option value="Kalimpong">Kalimpong</option>
								<option value="Kolkata" selected>Kolkata</option>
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
				if ($matchesFound > 0) {
					while ($row = mysqli_fetch_assoc($result)) {
				?>
						<div class="card">
							<div class="card-body">
								<div class="doctor-widget">
									<div class="doc-info-left">
										<div class="doctor-img">
											<a href="doctor-profile.php">
												<img src="https://img.freepik.com/premium-photo/world-health-day-medical-banner-doctors-patients-modern-clinic-illustration_1037362-37576.jpg?ga=GA1.1.857499716.1701782999&semt=ais_user"
													class="img-fluid" alt="User Image">
											</a>
										</div>
										<div class="doc-info-cont">
											<h4 class="doc-name">
												<a href="doctor-profile.php"><?php echo $row['name']; ?></a>
												<img src="https://cdn-icons-png.flaticon.com/128/6784/6784655.png"
													style="height:25px;" title="Top Clinic" class="img-fluid" alt="Speciality">
											</h4>
											<p class="doc-speciality">We are giving world-class homoeopathic treatment for.....</p>
											<h5 class="doc-department"><img src="https://cdn-icons-png.flaticon.com/128/1328/1328653.png"
													class="img-fluid" alt="Speciality"><?php echo $row['category']; ?></h5>
											<div class="rating">
												<!-- Rating stars can be added here if necessary -->
											</div>
											<div class="clinic-details">
												<p class="doc-location"><i class="fas fa-map-marker-alt"></i>
													<?php echo $row['address']; ?> - <a href="">Get Directions</a></p>
												<ul class="clinic-gallery">
													<li>
														<a href="assets/img/features/feature-01.jpg" data-fancybox="gallery">
															<img src="assets/img/features/feature-01.jpg" alt="Feature">
														</a>
													</li>
													<li>
														<a href="assets/img/features/feature-02.jpg" data-fancybox="gallery">
															<img src="assets/img/features/feature-02.jpg" alt="Feature">
														</a>
													</li>
													<li>
														<a href="assets/img/features/feature-03.jpg" data-fancybox="gallery">
															<img src="assets/img/features/feature-03.jpg" alt="Feature">
														</a>
													</li>
													<li>
														<a href="assets/img/features/feature-04.jpg" data-fancybox="gallery">
															<img src="assets/img/features/feature-04.jpg" alt="Feature">
														</a>
													</li>
												</ul>
											</div>
											<div class="clinic-services">
												<span>Easy Booking</span>
												<span>Minimum Waiting</span>
											</div>
										</div>
									</div>
									<div class="doc-info-right">
										<div class="clini-infos">
											<ul>
												<li><i class="far fa-thumbs-up"></i> 92% <i class="fas fa-info-circle"
														data-toggle="tooltip" title="Likes Ratio"></i> </li>
												<li><i class="far fa-comment"></i> 17 Comments</li>
												<li><i class="fas fa-map-marker-alt"></i> <?php echo $row['location']; ?></li>
												<li><i class="fas fa-user"></i> Individual Doctor</li>
											</ul>
										</div>
										<div class="clinic-booking">
											<a class="view-pro-btn" href="clinic-profile.php">View Profile</a>
											<a class="apt-btn" href="./doctors-list.php?id=<?php echo $row['id']; ?>">Book Appointment</a>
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
							<img src="https://img.freepik.com/premium-photo/world-health-day-medical-banner-doctors-patients-modern-clinic-illustration_1037362-37576.jpg?ga=GA1.1.857499716.1701782999&semt=ais_user"
								class="img-fluid" alt="User Image">
						</a>
					</div>
					<div class="doc-info-cont">
						<h4 class="doc-name">
							<a href="doctor-profile.php"><?php echo $row['name']; ?></a>
							<img src="https://cdn-icons-png.flaticon.com/128/6784/6784655.png"
								style="height:25px;" title="Top Clinic" class="img-fluid" alt="Speciality">
						</h4>
						<p class="doc-speciality">We are giving world-class homoeopathic treatment for.....</p>
						<h5 class="doc-department"><img src="https://cdn-icons-png.flaticon.com/128/1328/1328653.png"
								class="img-fluid" alt="Speciality"><?php echo $row['category']; ?></h5>
						<div class="rating">
							<!-- Rating stars can be added here if necessary -->
						</div>
						<div class="clinic-details">
							<p class="doc-location"><i class="fas fa-map-marker-alt"></i>
								<?php echo $row['address']; ?> - <a href="">Get Directions</a></p>
							<ul class="clinic-gallery">
								<li>
									<a href="assets/img/features/feature-01.jpg" data-fancybox="gallery">
										<img src="assets/img/features/feature-01.jpg" alt="Feature">
									</a>
								</li>
								<li>
									<a href="assets/img/features/feature-02.jpg" data-fancybox="gallery">
										<img src="assets/img/features/feature-02.jpg" alt="Feature">
									</a>
								</li>
								<li>
									<a href="assets/img/features/feature-03.jpg" data-fancybox="gallery">
										<img src="assets/img/features/feature-03.jpg" alt="Feature">
									</a>
								</li>
								<li>
									<a href="assets/img/features/feature-04.jpg" data-fancybox="gallery">
										<img src="assets/img/features/feature-04.jpg" alt="Feature">
									</a>
								</li>
							</ul>
						</div>
						<div class="clinic-services">
							<span>Easy Booking</span>
							<span>Minimum Waiting</span>
						</div>
					</div>
				</div>
				<div class="doc-info-right">
					<div class="clini-infos">
						<ul>
							<li><i class="far fa-thumbs-up"></i> 92% <i class="fas fa-info-circle"
									data-toggle="tooltip" title="Likes Ratio"></i> </li>
							<li><i class="far fa-comment"></i> 17 Comments</li>
							<li><i class="fas fa-map-marker-alt"></i> <?php echo $row['location']; ?></li>
							<li><i class="fas fa-user"></i> Individual Doctor</li>
						</ul>
					</div>
					<div class="clinic-booking">
						<a class="view-pro-btn" href="clinic-profile.php">View Profile</a>
						<a class="apt-btn" href="./doctors-list.php?id=<?php echo $row['id']; ?>">Book Appointment</a>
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
	$(document).ready(function() {
		$('.btn-search').on('click', function() {
			// Collect selected categories
			let selectedCategories = [];
			$('input[name="select_specialist"]:checked').each(function() {
				selectedCategories.push($(this).parent().text().trim());
			});

			// Get the search term
			let searchTerm = $('#inlineFormInputGroupUsername').val().trim();

			// Get the area from PHP variable
			let area = $('#area').val().trim();;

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
				url: 'ajax/fetchClinics.php',
				type: 'POST',
				data: requestData,
				beforeSend: function() {
					// Optional: Show a loading spinner or message
					$('.btn-search button').text('Searching...').attr('disabled', true);
				},
				success: function(response) {
					response = JSON.parse(response);
					if (response.status === 'success') {
						let clinics = response.data;

						// Find the template card inside the container
						let $template = $('#cardTemplate .card').clone();

						// Clear the container but keep the first template card
						$('#clinic-container').empty();

						clinics.forEach(clinic => {
							// Clone the template
							let $newCard = $template.clone();

							// Update the cloned card with clinic data
							$newCard.find('.doc-name a').text(clinic.name); // Clinic name
							$newCard.find('.doc-location').html(`<i class="fas fa-map-marker-alt"></i> ${clinic.address} - <a href="">Get Directions</a>`); // Address
							$newCard.find('.doc-department').html(`<img src="https://cdn-icons-png.flaticon.com/128/1328/1328653.png" class="img-fluid" alt="Speciality"> ${clinic.category}`); // Category
							// You can update other fields similarly if needed.

							// Append the updated card to the container
							$('#clinic-container').append($newCard);
						});
					} else {
						// Show no results message
						$('#clinic-container').html(`
                <div class="text-center">
                    <img style="height:350px;" src="https://img.freepik.com/premium-vector/result-found-flat-style-design-vector-stock-illustrations_848977-514.jpg?ga=GA1.1.857499716.1701782999&semt=ais_hybrid" alt="">
                </div>
            `);
					}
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
		});
	});
</script>