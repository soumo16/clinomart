<?php
include 'header.php';
include('config/config.php');
include_once './templates/login-check.php';
if (isset($_GET['dl']) && !empty($_GET['dl'])) {
	$clinicCode = base64_decode($_GET['dl']);

	if (!$clinicCode) {
		header("Location: " . $_SERVER['HTTP_REFERER']);
		exit;
	}

	// Query to fetch clinic details
	$stmt = $conn->prepare("SELECT username, email, clinic_name, altphoneNumber, phoneNumber, bio, 
                                   addressLine1, addressLine2, city, state, country, longitude, latitude, 
                                   postalCode, services, specialist,id, category, clinicImg, additional_images 
                            FROM clinics WHERE clinicCode = ?");
	$stmt->bind_param("s", $clinicCode);
	$stmt->execute();
	$result = $stmt->get_result();

	if ($result->num_rows === 0) {
		header("Location: " . $_SERVER['HTTP_REFERER']);
		exit;
	}

	$clinic = $result->fetch_assoc();
} else {
	header("Location: " . $_SERVER['HTTP_REFERER']);
	exit;
}

// Function to show only the first two lines of bio
function getShortBio($bio)
{
	$bio = strip_tags($bio, '<b><i><strong><em><u><br><p>'); // Allow some HTML tags
	$bio_lines = explode("\n", $bio);
	return implode(" ", array_slice($bio_lines, 0, 2)); // Show first 2 lines only
}

// Convert services and specializations into an array
$services = array_filter(array_map('trim', explode(",", $clinic['services'])));
$specialists = array_filter(array_map('trim', explode(",", $clinic['specialist'])));

?>
<div class="breadcrumb-bar">
	<div class="container-fluid">
		<div class="row align-items-center">
			<div class="col-md-12 col-12">
				<nav aria-label="breadcrumb" class="page-breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
						<li class="breadcrumb-item active" aria-current="page">Clinic Profile</li>
					</ol>
				</nav>
				<h2 class="breadcrumb-title">Clinic Profile</h2>
			</div>
		</div>
	</div>
</div>
<!-- /Breadcrumb -->

<!-- Page Content -->
<div class="content">
	<div class="container-fluid">

		<div class="row">
			<div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">

				<!-- Profile Sidebar -->
				<div class="profile-sidebar">
					<div class="widget-profile pro-widget-content">
						<div class="doctor-img text-center" style="width:100% !important;">
							<img src="./admin_panel/onboardings/inc/<?php echo htmlspecialchars($clinic['clinicImg'] ?: 'default-image.jpg'); ?>"
								class="img-fluid" alt="Clinic Image">
						</div>
						<br>
						<div class="doc-info-cont">
							<h4 class="doc-name"><?php echo htmlspecialchars($clinic['clinic_name']); ?>
								<img src="https://cdn-icons-png.flaticon.com/128/6784/6784655.png" style="height:25px;"
									title="Top Clinic" class="img-fluid" alt="Speciality">
							</h4>
							<p class="doc-speciality">
								<span id="short-bio"><?php echo getShortBio($clinic['bio']); ?>...</span>

							</p>
							<a href="#" class="btn btn-sm bg-success-light view-details" data-toggle="modal" data-target="#detailsModal" data-description="This is the description for the item.">
								<i class="fa fa-info-circle" aria-hidden="true"></i> &nbsp;View Details
							</a>
							<h5 class="doc-department">
								<img src="https://cdn-icons-png.flaticon.com/128/1328/1328653.png" class="img-fluid" alt="Speciality">
								<?php echo htmlspecialchars($clinic['specialist']); ?>
							</h5>
							<div class="clinic-details">
								<p class="doc-location"><i class="fas fa-map-marker-alt"></i>
									<?php echo htmlspecialchars($clinic['addressLine1'] . ', ' . $clinic['city'] . ', ' . $clinic['state']); ?>
								</p>
								<?php if (!empty($clinic['latitude']) && !empty($clinic['longitude'])): ?>
    <a href="https://www.google.com/maps?q=<?php echo $clinic['latitude']; ?>,<?php echo $clinic['longitude']; ?>" 
       target="_blank" 
       class="text-primary" 
       style="display:inline-block; margin-top:0px;">
        <i class="fa fa-map-marker" aria-hidden="true"></i> View on Map
    </a>
<?php endif; ?>

							</div>
							<div class="clinic-services">
								<span><?php echo htmlspecialchars($clinic['services']); ?></span>
							</div>
						</div>
					</div>
				</div>
				<!-- /Profile Sidebar -->

			</div>

			<div class="col-md-7 col-lg-8 col-xl-9">



				<div class="row">
					<div class="col-md-12">
						<!-- <h4 class="mb-4">Clinic Name</h4> -->
						<div class="appointment-tab">



							<div class="tab-content">
								<?php
								// Get today's date in IST (Indian Standard Time)
								date_default_timezone_set('Asia/Kolkata');
								$todayDate = date('Y-m-d');

								$clinic_id = $clinic['id'];

								$query23 = "
SELECT d.id AS doctor_id, d.firstName, d.lastName, d.category, d.specialist, cm.fees, d.education, d.username, 
       d.email, d.phoneNumber, d.gender, d.dob, d.regNumber, d.doctorCode, d.bio, d.addressLine1, d.doctorImg,
       cm.discontinuestatus, cm.discontinuetype, d.liveConsult, ds.time_slots
FROM doctors d
INNER JOIN clinic_mapping cm ON d.id = cm.doctor_id
LEFT JOIN doctor_scheduling ds 
    ON d.id = ds.doctor_id 
    AND ds.clinic_id = '$clinic_id' 
    AND ds.schedule_date = '$todayDate'
WHERE cm.clinic_id = '$clinic_id' 
AND cm.discontinuetype != 'Permanently'
";

								$result23 = mysqli_query($conn, $query23);

								if (!$result23) {
									die("Query Failed: " . mysqli_error($conn));
								}

								$doctors = [];

								while ($row23 = mysqli_fetch_assoc($result23)) {
									$doctors[] = $row23;
								}


								?>
								<!-- Upcoming Appointment Tab -->
								<div class="tab-pane show active" id="upcoming-appointments">
									<div class="card card-table mb-0">
										<div class="card-body">
											<div class="table-responsive">
												<table class="table table-hover table-center mb-0">
													<thead>
														<tr>
															<th>Doctor</th>
															<th class="d-none">Ratings</th>
															<th >Category</th>
															<th class="d-none">Fees</th>

															<th class="d-none">Status</th>
															<th></th>
														</tr>
													</thead>
													<tbody>
														<?php
														foreach ($doctors as $doctor) {
															$doctorProfileLink = "doctor-profile.php?dl=" . base64_encode($doctor['doctorCode']);

															$availability = ($doctor['discontinuestatus'] == 'Y') ?
																'<span class="badge badge-pill bg-danger-light">Not Available</span>' :
																'<span class="badge badge-pill bg-success-light">Available</span>';

															$buttonDisabled = ($doctor['discontinuestatus'] == 'Y') ? 'disabled' : '';

															// Check if doctor is live
															$isLive = false;
															$liveBadge = '';

															if ($doctor['liveConsult'] == 'yes' && !empty($doctor['time_slots'])) {
																$currentDateTime = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
																$currentTime = $currentDateTime->format('H:i');

																$timeSlots = json_decode($doctor['time_slots'], true);

																if (is_array($timeSlots)) {
																	foreach ($timeSlots as $slot) {
																		$slotTime = DateTime::createFromFormat('H:i', $slot, new DateTimeZone('Asia/Kolkata'));

																		if ($slotTime) {
																			$minutesDiff = abs((strtotime($currentTime) - strtotime($slot)));

																			if ($minutesDiff <= 30 * 60) { // 30 minutes in seconds
																				$isLive = true;
																				break;
																			}
																		}
																	}
																}
															}

															if ($isLive) {
																$liveBadge = "<span class='badge badge-pill bg-primary-light' style=''>
                        <i class='fa fa-video-camera' style='color:#007bff;'></i> 🔴 Live
                      </span>";
															}

															echo "<tr>
        <td>
            <h2 class='table-avatar'>
                <a href='$doctorProfileLink' class='avatar avatar-sm mr-2'>
                    <img class='avatar-img rounded-circle' src='./admin_panel/doctor/inc/{$doctor['doctorImg']}' alt='User Image'>
                </a>
                <a href='$doctorProfileLink'>  $liveBadge Dr. {$doctor['firstName']} {$doctor['lastName']} <span>{$doctor['specialist']}</span> 
                  
                </a>
            </h2>
        </td>
        <td class='d-none'>
            <div class='rating'>
                <i class='fas fa-star filled'></i>
                <i class='fas fa-star filled'></i>
                <i class='fas fa-star filled'></i>
                <i class='fas fa-star'></i>
                <i class='fas fa-star'></i>
                <span class='d-inline-block average-rating'>(10)</span>
            </div>
        </td>
        <td>{$doctor['category']}</td>
        <td class='d-none'>₹{$doctor['fees']}</td>
        <td class='d-none'>{$availability}</td>
        <td class='text-left'>
            <div class='table-action d-none'>
                <button class='btn btn-sm bg-success-light book-now' 
                    data-doctor-id='{$doctor['doctor_id']}' 
                    data-clinic-id='{$clinic_id}' 
                    {$buttonDisabled}>
                    <i class='fa fa-plus' aria-hidden='true'></i> &nbsp;Book
                </button>
            </div>
        </td>
    </tr>";
														}
														?>



													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
								<!-- /Upcoming Appointment Tab -->


							</div>
						</div>
					</div>
				</div>

			</div>
		</div>

	</div>

</div>

<?php
include 'footer.php';
?>
<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel"
	aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="detailsModalLabel">Additional Details</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<nav class="user-tabs mb-4">
					<ul class="nav nav-tabs nav-tabs-bottom nav-justified">
						<li class="nav-item">
							<a class="nav-link active" href="#doc_overview" data-toggle="tab">Overview</a>
						</li>

						<li class="nav-item d-none">
							<a class="nav-link" href="#doc_reviews" data-toggle="tab">Reviews</a>
						</li>

					</ul>
				</nav>
				<!-- /Tab Menu -->

				<!-- Tab Content -->
				<div class="tab-content pt-0">

					<!-- Overview Content -->
					<div role="tabpanel" id="doc_overview" class="tab-pane fade show active">
						<div class="row">
							<div class="col-md-12 col-lg-9">
								<!-- About Details -->
								<div class="widget about-widget">
									<h4 class="widget-title">About Me</h4>
									<p><?php echo $clinic['bio']; ?></p>
								</div>

								<!-- Services List -->
								<div class="service-list">
									<h4>Services</h4>
									<ul class="clearfix">
										<?php foreach ($services as $service): ?>
											<li><?php echo htmlspecialchars($service); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>

								<!-- Specializations List -->
								<div class="service-list">
									<h4>Specializations</h4>
									<ul class="clearfix">
										<?php foreach ($specialists as $specialization): ?>
											<li><?php echo htmlspecialchars($specialization); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							</div>
						</div>
					</div>
					<!-- /Overview Content -->


					<!-- Reviews Content -->
					<div role="tabpanel" id="doc_reviews" class="tab-pane fade">

						<!-- Review Listing -->
						<div class="widget review-listing">
							<ul class="comments-list">

								<!-- Comment List -->
								<li>
									<div class="comment">
										<img class="avatar avatar-sm rounded-circle" alt="User Image"
											src="assets/img/patients/patient.jpg">
										<div class="comment-body">
											<div class="meta-data">
												<span class="comment-author">Richard Wilson</span>
												<span class="comment-date">Reviewed 2 Days ago</span>
												<div class="review-count rating">
													<i class="fas fa-star filled"></i>
													<i class="fas fa-star filled"></i>
													<i class="fas fa-star filled"></i>
													<i class="fas fa-star filled"></i>
													<i class="fas fa-star"></i>
												</div>
											</div>
											<p class="recommended"><i class="far fa-thumbs-up"></i> I recommend the
												doctor</p>
											<p class="comment-content">
												Lorem ipsum dolor sit amet, consectetur adipisicing elit,
												sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
												Ut enim ad minim veniam, quis nostrud exercitation.
												Curabitur non nulla sit amet nisl tempus
											</p>
											<div class="comment-reply">
												<a class="comment-btn" href="#">
													<i class="fas fa-reply"></i> Reply
												</a>
												<p class="recommend-btn">
													<span>Recommend?</span>
													<a href="#" class="like-btn">
														<i class="far fa-thumbs-up"></i> Yes
													</a>
													<a href="#" class="dislike-btn">
														<i class="far fa-thumbs-down"></i> No
													</a>
												</p>
											</div>
										</div>
									</div>

									<!-- Comment Reply -->
									<ul class="comments-reply">
										<li>
											<div class="comment">
												<img class="avatar avatar-sm rounded-circle" alt="User Image"
													src="assets/img/patients/patient1.jpg">
												<div class="comment-body">
													<div class="meta-data">
														<span class="comment-author">Charlene Reed</span>
														<span class="comment-date">Reviewed 3 Days ago</span>
														<div class="review-count rating">
															<i class="fas fa-star filled"></i>
															<i class="fas fa-star filled"></i>
															<i class="fas fa-star filled"></i>
															<i class="fas fa-star filled"></i>
															<i class="fas fa-star"></i>
														</div>
													</div>
													<p class="comment-content">
														Lorem ipsum dolor sit amet, consectetur adipisicing elit,
														sed do eiusmod tempor incididunt ut labore et dolore magna
														aliqua.
														Ut enim ad minim veniam.
														Curabitur non nulla sit amet nisl tempus
													</p>
													<div class="comment-reply">
														<a class="comment-btn" href="#">
															<i class="fas fa-reply"></i> Reply
														</a>
														<p class="recommend-btn">
															<span>Recommend?</span>
															<a href="#" class="like-btn">
																<i class="far fa-thumbs-up"></i> Yes
															</a>
															<a href="#" class="dislike-btn">
																<i class="far fa-thumbs-down"></i> No
															</a>
														</p>
													</div>
												</div>
											</div>
										</li>
									</ul>
									<!-- /Comment Reply -->

								</li>
								<!-- /Comment List -->

								<!-- Comment List -->
								<li>
									<div class="comment">
										<img class="avatar avatar-sm rounded-circle" alt="User Image"
											src="assets/img/patients/patient2.jpg">
										<div class="comment-body">
											<div class="meta-data">
												<span class="comment-author">Travis Trimble</span>
												<span class="comment-date">Reviewed 4 Days ago</span>
												<div class="review-count rating">
													<i class="fas fa-star filled"></i>
													<i class="fas fa-star filled"></i>
													<i class="fas fa-star filled"></i>
													<i class="fas fa-star filled"></i>
													<i class="fas fa-star"></i>
												</div>
											</div>
											<p class="comment-content">
												Lorem ipsum dolor sit amet, consectetur adipisicing elit,
												sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
												Ut enim ad minim veniam, quis nostrud exercitation.
												Curabitur non nulla sit amet nisl tempus
											</p>
											<div class="comment-reply">
												<a class="comment-btn" href="#">
													<i class="fas fa-reply"></i> Reply
												</a>
												<p class="recommend-btn">
													<span>Recommend?</span>
													<a href="#" class="like-btn">
														<i class="far fa-thumbs-up"></i> Yes
													</a>
													<a href="#" class="dislike-btn">
														<i class="far fa-thumbs-down"></i> No
													</a>
												</p>
											</div>
										</div>
									</div>
								</li>
								<!-- /Comment List -->

							</ul>

							<!-- Show All -->
							<div class="all-feedback text-center">
								<a href="#" class="btn btn-primary btn-sm">
									Show all feedback <strong>(167)</strong>
								</a>
							</div>
							<!-- /Show All -->

						</div>
						<!-- /Review Listing -->

						<!-- Write Review -->
						<div class="write-review">
							<h4>Write a review for <strong>Dr. Darren Elder</strong></h4>

							<!-- Write Review Form -->
							<form>
								<div class="form-group">
									<label>Review</label>
									<div class="star-rating">
										<input id="star-5" type="radio" name="rating" value="star-5">
										<label for="star-5" title="5 stars">
											<i class="active fa fa-star"></i>
										</label>
										<input id="star-4" type="radio" name="rating" value="star-4">
										<label for="star-4" title="4 stars">
											<i class="active fa fa-star"></i>
										</label>
										<input id="star-3" type="radio" name="rating" value="star-3">
										<label for="star-3" title="3 stars">
											<i class="active fa fa-star"></i>
										</label>
										<input id="star-2" type="radio" name="rating" value="star-2">
										<label for="star-2" title="2 stars">
											<i class="active fa fa-star"></i>
										</label>
										<input id="star-1" type="radio" name="rating" value="star-1">
										<label for="star-1" title="1 star">
											<i class="active fa fa-star"></i>
										</label>
									</div>
								</div>
								<div class="form-group">
									<label>Title of your review</label>
									<input class="form-control" type="text"
										placeholder="If you could say it in one sentence, what would you say?">
								</div>
								<div class="form-group">
									<label>Your review</label>
									<textarea id="review_desc" maxlength="100" class="form-control"></textarea>

									<div class="d-flex justify-content-between mt-3"><small class="text-muted"><span
												id="chars">100</span> characters remaining</small></div>
								</div>
								<hr>
								<div class="form-group">
									<div class="terms-accept">
										<div class="custom-checkbox">
											<input type="checkbox" id="terms_accept">
											<label for="terms_accept">I have read and accept <a href="#">Terms &amp;
													Conditions</a></label>
										</div>
									</div>
								</div>
								<div class="submit-section">
									<button type="submit" class="btn btn-primary submit-btn">Add Review</button>
								</div>
							</form>
							<!-- /Write Review Form -->

						</div>
						<!-- /Write Review -->

					</div>
					<!-- /Reviews Content -->


				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
<script>
	$(document).ready(function() {
		$("#read-more").click(function(e) {
			e.preventDefault();
			$("#short-bio").hide();
			$("#full-bio").show();
			$(this).hide();
		});
	});
	$(document).ready(function() {
		$('.book-now').on('click', function() {
			let doctorId = $(this).data('doctor-id');
			let clinicId = $(this).data('clinic-id');

			$.ajax({
				url: 'ajax/setBooking.php',
				type: 'POST',
				data: {
					doctor_id: doctorId,
					clinic_id: clinicId
				},
				dataType: 'json',
				success: function(response) {
					if (response.success) {
						Swal.fire({
							title: "Success!",
							text: "Redirecting you to the booking gateway...",
							icon: "success",
							timer: 3000,
							showConfirmButton: false
						});

						setTimeout(function() {
							window.location.href = 'booking_new.php';
						}, 3000);
					} else {
						Swal.fire({
							title: "Error!",
							text: response.message,
							icon: "error"
						});
					}
				},
				error: function() {
					Swal.fire({
						title: "Error!",
						text: "Something went wrong. Please try again.",
						icon: "error"
					});
				}
			});
		});
	});
</script>