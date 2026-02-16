<?php
include 'header.php';
include_once './templates/login-check.php';
if (!isset($_GET['dl']) || empty($_GET['dl'])) {
	// Redirect back to the previous page if 'dl' is not found
	header('Location: ' . $_SERVER['HTTP_REFERER']);
	exit(); // Stop further script execution
}

// Decode the base64 encoded 'dl' value
$doctorCode = base64_decode($_GET['dl']);

// Sanitize the decoded doctorCode to prevent SQL injection
$doctorCode = mysqli_real_escape_string($conn, $doctorCode); // Assuming you're using MySQLi

// Check if the decoded doctorCode exists in the database
$query = "SELECT *,CONCAT('Dr. ', firstName, ' ', lastName) AS doctorName, id  FROM doctors WHERE doctorCode = '$doctorCode'";
$result = mysqli_query($conn, $query);

// Check if the query was successful and if any doctor is found

$row = mysqli_fetch_assoc($result);
?>
<div class="content">
	<div class="container">

		<!-- Doctor Widget -->
		<div class="card">
			<div class="card-body">
				<div class="doctor-widget">
					<div class="doc-info-left">
						<div class="doctor-img">
							<img src="./admin_panel/doctor/inc/<?php echo $row['doctorImg']; ?>"
								class="img-fluid" alt="User Image">
						</div>
						<div class="doc-info-cont">
							<h4 class="doc-name"><?php echo $row['doctorName']; ?></h4>
							<h5> <?php echo htmlspecialchars($row['doctorCode']); ?><?php
																					// Assuming you have fetched the doctor's data into $row
																					$verified = $row['verified']; // Get the value of the 'verified' column

																					// Check if 'verified' column is not null and is 'yes'
																					if ($verified !== null && strtolower($verified) === 'yes') {
																						// Display the verified image if the condition is met
																						echo '<img src="https://cdn-icons-png.flaticon.com/128/6784/6784655.png" style="height:25px;" title="Verified" class="img-fluid" alt="Speciality">';
																					}
																					?></h5>
							<p class="doc-speciality"><?php echo $row['specialist']; ?></p>
							<p class="doc-department"><img src="https://cdn-icons-png.flaticon.com/128/1328/1328653.png" class="img-fluid" alt="Speciality"><?php echo $row['category']; ?></p>
							<div class="rating d-none">
								<i class="fas fa-star filled"></i>
								<i class="fas fa-star filled"></i>
								<i class="fas fa-star filled"></i>
								<i class="fas fa-star filled"></i>
								<i class="fas fa-star"></i>
								<span class="d-inline-block average-rating">(17)</span>
							</div>

						</div>
					</div>
					<div class="doc-info-right">
						<div class="clini-infos">
							<ul>

								<li><i class="fas fa-map-marker-alt"></i> <?php echo $row['addressLine1']; ?> <?php echo $row['city']; ?> <?php echo $row['state']; ?> <?php echo $row['postalCode']; ?></li>
							</ul>
						</div>

						<div class="clinic-booking">
							<?php
							$doctorName = "Dr. {$row['firstName']} {$row['lastName']}";
							$whatsappNumber = $row['whatsappNumber']; // DB column (must be full intl format)
							$message = urlencode("Hello $doctorName, I got your contact from Clinomart. I want to talk with you about something professional.");
							$waLink = "https://wa.me/$whatsappNumber?text=$message";

							$chkclimics = $conn->query("SELECT * FROM clinic_mapping LEFT JOIN clinics ON clinics.id=clinic_mapping.clinic_id WHERE clinic_mapping.doctor_id='" . $row['id'] . "' AND clinic_mapping.discontinuestatus='N' AND clinics.clinic_status='active'")->num_rows;
							?>
							<?php
							if ($chkclimics > 0) {
							?>
								<a href="view_clinics_list.php?doctorid=<?php echo $row['id']; ?>" class="apt-btn d-none">Book Now</a>
							<?php
							} else {
							?>
								<a href="javascript:void(0);" class="apt-btn associated-clinics-bt d-none" data-doctor-id="<?php echo $row['id']; ?>">Associated Clinics</a>
							<?php
							}
							?>
							<a href="<?php echo $waLink; ?>"
								target="_blank"
								class="apt-btn whatsapp-btn"
								style="background:#25D366; color:#fff; margin-top:0px; display:inline-block;">
								<i class="fab fa-whatsapp"></i> Contact
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- /Doctor Widget -->

		<!-- Doctor Details Tab -->
		<div class="card">
			<div class="card-body pt-0">

				<!-- Tab Menu -->
				<nav class="user-tabs mb-4">
					<ul class="nav nav-tabs nav-tabs-bottom nav-justified">
						<li class="nav-item">
							<a class="nav-link active" href="#doc_overview" data-toggle="tab">Overview</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#doc_locations" data-toggle="tab">Locations</a>
						</li>
						<li class="nav-item d-none">
							<a class="nav-link" href="#doc_reviews" data-toggle="tab">Reviews</a>
						</li>
						<!-- <li class="nav-item">
							<a class="nav-link" href="#doc_business_hours" data-toggle="tab">Associated Clinics</a>
						</li> -->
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
									<p><?php
										// Display bio with HTML tags but strip out JavaScript
										echo strip_tags($row['bio'], '<p><a><b><i><strong><em><u><br><ul><ol><li><h1><h2><h3><h4><h5><h6><span>');
										?></p>
								</div>
								<!-- /About Details -->

								<?php
								// Decode education and experience JSON data
								$educationData = json_decode($row['education'], true);
								$experienceData = json_decode($row['experience'], true);
								?>

								<!-- Education Details -->
								<?php if (!empty($educationData) && is_array($educationData)) : ?>
									<div class="widget education-widget">
										<h4 class="widget-title">Education</h4>
										<div class="experience-box">
											<ul class="experience-list">
												<?php foreach ($educationData as $edu) : ?>
													<li>
														<div class="experience-user">
															<div class="before-circle"></div>
														</div>
														<div class="experience-content">
															<div class="timeline-content">
																<a href="#/" class="name"><?= htmlspecialchars($edu['college']) ?></a>
																<div><?= htmlspecialchars($edu['degree']) ?></div>
																<span class="time"><?= htmlspecialchars($edu['year']) ?></span>
															</div>
														</div>
													</li>
												<?php endforeach; ?>
											</ul>
										</div>
									</div>
								<?php endif; ?>
								<!-- /Education Details -->

								<!-- Experience Details -->
								<?php if (!empty($experienceData) && is_array($experienceData)) : ?>
									<div class="widget experience-widget">
										<h4 class="widget-title">Work & Experience</h4>
										<div class="experience-box">
											<ul class="experience-list">
												<?php foreach ($experienceData as $exp) : ?>
													<li>
														<div class="experience-user">
															<div class="before-circle"></div>
														</div>
														<div class="experience-content">
															<div class="timeline-content">
																<a href="#/" class="name"><?= htmlspecialchars($exp['hospital']) ?></a>
																<span class="time"><?= htmlspecialchars($exp['from']) ?> - <?= htmlspecialchars($exp['to']) ?> (<?= htmlspecialchars($exp['designation']) ?>)</span>
															</div>
														</div>
													</li>
												<?php endforeach; ?>
											</ul>
										</div>
									</div>
								<?php endif; ?>
								<!-- /Experience Details -->



								<!-- Services List -->
								<div class="service-list">
									<h4>Services</h4>
									<ul class="clearfix">
										<?php
										// Assuming $row['services'] contains a comma-separated list of services
										$services = explode(',', $row['services']);
										foreach ($services as $service) {
											echo '<li>' . htmlspecialchars(trim($service)) . '</li>';
										}
										?>
									</ul>
								</div>
								<!-- /Services List -->

								<!-- Specializations List -->
								<div class="service-list">
									<h4>Specializations</h4>
									<ul class="clearfix">
										<?php
										// Assuming $row['specialist'] contains a comma-separated list of specializations
										$specializations = explode(',', $row['specialist']);
										foreach ($specializations as $specialization) {
											echo '<li>' . htmlspecialchars(trim($specialization)) . '</li>';
										}
										?>
									</ul>
								</div>
								<!-- /Specializations List -->

								<!-- /Specializations List -->

							</div>
						</div>
					</div>
					<!-- /Overview Content -->

					<!-- Locations Content -->
					<div role="tabpanel" id="doc_locations" class="tab-pane fade">
						<!-- Location List -->
						<div class="location-list">
							<?php
							$sqlclinic = "SELECT clinic_mapping.* FROM clinic_mapping 
                      LEFT JOIN clinics ON clinics.id = clinic_mapping.clinic_id 
                      WHERE clinic_mapping.doctor_id='" . $row['id'] . "' 
                      AND clinics.clinic_status = 'active'";

							$queryclinic = $conn->query($sqlclinic);

							if ($queryclinic->num_rows > 0) {
								while ($rowclinic = $queryclinic->fetch_assoc()) {
									$clinic = $conn->query("SELECT * FROM clinics WHERE id='" . $rowclinic['clinic_id'] . "'")->fetch_assoc();
							?>
									<div class="row">
										<!-- Clinic Content -->
										<div class="col-md-6">
											<div class="clinic-content">
												<h4 class="clinic-name"><a href="#"><?php echo $clinic['clinic_name']; ?></a></h4>
												<p class="doc-speciality"><?php echo $clinic['specialist']; ?></p>
												<div class="rating">
													<i class="fas fa-star filled"></i>
													<i class="fas fa-star filled"></i>
													<i class="fas fa-star filled"></i>
													<i class="fas fa-star filled"></i>
													<i class="fas fa-star"></i>
													<span class="d-inline-block average-rating">(4)</span>
												</div>
												<div class="clinic-details mb-0">
													<h5 class="clinic-direction"> <i class="fas fa-map-marker-alt"></i> <?php echo $clinic['addressLine1']; ?></h5>
													<ul>
														<li><a href="assets/img/features/feature-01.jpg" data-fancybox="gallery2"><img src="assets/img/features/feature-01.jpg" alt="Feature Image"></a></li>
														<li><a href="assets/img/features/feature-02.jpg" data-fancybox="gallery2"><img src="assets/img/features/feature-02.jpg" alt="Feature Image"></a></li>
														<li><a href="assets/img/features/feature-03.jpg" data-fancybox="gallery2"><img src="assets/img/features/feature-03.jpg" alt="Feature Image"></a></li>
														<li><a href="assets/img/features/feature-04.jpg" data-fancybox="gallery2"><img src="assets/img/features/feature-04.jpg" alt="Feature Image"></a></li>
													</ul>
												</div>
											</div>
										</div>



										<!-- /Clinic Content -->

										<!-- Clinic Timing (Dynamic) -->
										<div class="col-md-4">
											<div class="clinic-timing">
												<?php
												$today = date('Y-m-d');
												$sqlschedule = "SELECT * FROM doctor_scheduling 
                                            WHERE doctor_id='" . $row['id'] . "' 
                                            AND clinic_id='" . $rowclinic['clinic_id'] . "' 
                                            AND schedule_date >= '$today' 
                                            ORDER BY schedule_date ASC 
                                            LIMIT 5";
												$queryschedule = $conn->query($sqlschedule);
												if ($queryschedule->num_rows > 0) {
													while ($rowschedule = $queryschedule->fetch_assoc()) {
														$timeslots = json_decode($rowschedule['time_slots'], true);
														echo '<div>';
														echo '<p class="timings-days"><span>' . date("D, d M Y", strtotime($rowschedule['schedule_date'])) . '</span></p>';
														echo '<p class="timings-times">';
														if (!empty($timeslots)) {
															foreach ($timeslots as $slot) {
																echo '<span>' . date("h:i A", strtotime($slot)) . '</span>';
															}
														} else {
															echo '<span>No slots available</span>';
														}
														echo '</p></div>';
													}
												} else {
													echo '<p class="timings-days"><span>No Upcoming Schedules</span></p>';
												}
												?>
											</div>
										</div>
										<!-- /Clinic Timing -->

										<div class="col-md-2">
											<div class="consult-price text-center">

												<!-- Fee Display -->
												<h4 class="clinic-fee mb-2">
													₹<?php echo number_format($rowclinic['fees']); ?>
												</h4>
												<small class="text-muted">Consultation Fee</small>

												<div class="appointment-action mt-2">
													<?php if ($rowclinic['discontinuestatus'] == 'N') { ?>
														<a href="#" class="btn btn-sm bg-info-light appoint-btn">
															<i class="far fa-eye"></i> Appoint Now
														</a>
													<?php } else { ?>
														<span class="badge badge-danger">
															<i class="far fa-eye"></i> Not Available
														</span>
													<?php } ?>
												</div>

											</div>
										</div>

										<div class="col-md-2">
											<div class="consult-price">
												<div class="appointment-action">
													<?php if ($rowclinic['discontinuestatus'] == 'N') { ?>
														<a href="#" class="btn btn-sm bg-info-light appoint-btn">
															<i class="far fa-eye"></i> Appoint Now
														</a>

													<?php } else { ?>
														<a href="#" class="badge badge-danger">
															<i class="far fa-eye"></i> Not Available
														</a>
													<?php } ?>
												</div>
											</div>
										</div>
									</div>
							<?php
								}
							} else {
								echo '<div class="no-doctors-found"><p class="text-danger text-center"><strong>No Chambers found</strong></p></div>';
							}
							?>
						</div>
						<!-- /Location List -->
					</div>

					<!-- /Locations Content -->

					<!-- Reviews Content -->
					<div role="tabpanel" id="doc_reviews" class="tab-pane fade">

						<!-- Review Listing -->
						<div class="widget review-listing">
							<ul class="comments-list">

								<!-- Comment List -->
								<li>
									<div class="comment">
										<img class="avatar avatar-sm rounded-circle" alt="User Image" src="assets/img/patients/patient.jpg">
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
											<p class="recommended"><i class="far fa-thumbs-up"></i> I recommend the doctor</p>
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
												<img class="avatar avatar-sm rounded-circle" alt="User Image" src="assets/img/patients/patient1.jpg">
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
														sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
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
										<img class="avatar avatar-sm rounded-circle" alt="User Image" src="assets/img/patients/patient2.jpg">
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
									<input class="form-control" type="text" placeholder="If you could say it in one sentence, what would you say?">
								</div>
								<div class="form-group">
									<label>Your review</label>
									<textarea id="review_desc" maxlength="100" class="form-control"></textarea>

									<div class="d-flex justify-content-between mt-3"><small class="text-muted"><span id="chars">100</span> characters remaining</small></div>
								</div>
								<hr>
								<div class="form-group">
									<div class="terms-accept">
										<div class="custom-checkbox">
											<input type="checkbox" id="terms_accept">
											<label for="terms_accept">I have read and accept <a href="#">Terms &amp; Conditions</a></label>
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

					<!-- Business Hours Content -->
					<div role="tabpanel" id="doc_business_hours" class="tab-pane fade">
						<div class="row">
							<div class="col-md-6 offset-md-3">

								<!-- Business Hours Widget -->
								<div class="widget business-widget">
									<div class="widget-content">
										<div class="listing-hours">
											<div class="listing-day current">
												<div class="day">Today <span>5 Nov 2019</span></div>
												<div class="time-items">
													<span class="open-status"><span class="badge bg-success-light">Open Now</span></span>
													<span class="time">07:00 AM - 09:00 PM</span>
												</div>
											</div>
											<div class="listing-day">
												<div class="day">Monday</div>
												<div class="time-items">
													<span class="time">07:00 AM - 09:00 PM</span>
												</div>
											</div>
											<div class="listing-day">
												<div class="day">Tuesday</div>
												<div class="time-items">
													<span class="time">07:00 AM - 09:00 PM</span>
												</div>
											</div>
											<div class="listing-day">
												<div class="day">Wednesday</div>
												<div class="time-items">
													<span class="time">07:00 AM - 09:00 PM</span>
												</div>
											</div>
											<div class="listing-day">
												<div class="day">Thursday</div>
												<div class="time-items">
													<span class="time">07:00 AM - 09:00 PM</span>
												</div>
											</div>
											<div class="listing-day">
												<div class="day">Friday</div>
												<div class="time-items">
													<span class="time">07:00 AM - 09:00 PM</span>
												</div>
											</div>
											<div class="listing-day">
												<div class="day">Saturday</div>
												<div class="time-items">
													<span class="time">07:00 AM - 09:00 PM</span>
												</div>
											</div>
											<div class="listing-day closed">
												<div class="day">Sunday</div>
												<div class="time-items">
													<span class="time"><span class="badge bg-danger-light">Closed</span></span>
												</div>
											</div>
										</div>
									</div>
								</div>
								<!-- /Business Hours Widget -->

							</div>
						</div>
					</div>
					<!-- /Business Hours Content -->

				</div>
			</div>
		</div>
		<!-- /Doctor Details Tab -->

	</div>
</div>

<?php
include 'footer.php';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
	$(document).on('click', '.associated-clinics-btn', function() {
		Swal.fire({
			icon: 'info',
			title: 'No Clinic Associated',
			html: 'No Clinic is associated with this doctor.',
			showConfirmButton: true,
			confirmButtonText: 'Okay'
		});
	});

	$(document).on('click', '.appoint-btn', function() {

		Swal.fire({
			icon: 'info',
			title: 'Service Unavailable',
			text: 'This service is not available right now.',
			confirmButtonText: 'OK',
			confirmButtonColor: '#17a2b8'
		});
	});
</script>
