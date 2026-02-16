<?php
include 'header.php';
include('config/config.php');
?>

<!-- /Breadcrumb -->

<!-- Page Content -->
<div class="content">
	<div class="container-fluid">
		<div class="row">

			<?php
			include 'templates/sidebar.php';
			?>

			<div class="col-md-7 col-lg-8 col-xl-9">
				<div class="card">
					<div class="card-body">
						<div class="alert alert-warning text-center" role="alert" style="margin-bottom: 20px;">
							<small> <strong>Notice:</strong> Profile scores between 0-20 are considered poor. Accounts with such scores may be permanently blocked.</small>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="card dash-card">
									<div class="card-body">

										<div class="row">
											<div class="col-md-12 col-lg-4">
												<div class="dash-widget dct-border-rht">
													<div class="circle-bar circle-bar1">
														<div class="circle-graph1" data-percent="90">
															<img src="assets/img/icon-01.png" class="img-fluid" alt="patient">
														</div>
													</div>
													<div class="dash-widget-info">
														<h6>Profile Score</h6>
														<h3><?= $usercontent['profile_score']; ?></h3>

													</div>
												</div>
											</div>

											<div class="col-md-12 col-lg-4">
												<div class="dash-widget dct-border-rht">
													<div class="circle-bar circle-bar2">
														<div class="circle-graph2" data-percent="65">
															<img src="assets/img/icon-02.png" class="img-fluid" alt="Patient">
														</div>
													</div>
													<div class="dash-widget-info">
														<h6>Visited Clinics</h6>
														<h3>30</h3>

													</div>
												</div>
											</div>

											<div class="col-md-12 col-lg-4">
												<div class="dash-widget">
													<div class="circle-bar circle-bar3">
														<div class="circle-graph3" data-percent="50">
															<img src="assets/img/icon-03.png" class="img-fluid" alt="Patient">
														</div>
													</div>
													<div class="dash-widget-info">
														<h6>Success Booking</h6>
														<h3>210</h3>

													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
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