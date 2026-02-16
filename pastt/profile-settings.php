<?php
include 'header.php';
include('config/config.php');
?>
<!-- <div class="breadcrumb-bar">
	<div class="container-fluid">
		<div class="row align-items-center">
			<div class="col-md-8 col-12">
				<nav aria-label="breadcrumb" class="page-breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
						<li class="breadcrumb-item active" aria-current="page">Search</li>
					</ol>
				</nav>
				<h2 class="breadcrumb-title">12 matches found for : Dentist In Kolkata</h2>
			</div>
			<div class="col-md-4 col-12 d-md-block d-none">
				<div class="sort-by">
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
				</div>
			</div>
		</div>
	</div>
</div> -->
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
<?php if (isset($_GET['missingData']) && $_GET['missingData'] === 'pincode'): ?>
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <strong>Notice!</strong> Please update your pincode first to continue.
  
</div>
<?php endif; ?>
						<!-- Profile Settings Form -->
						<form id="updateForm">
							<div class="row form-row">
								<!-- <div class="col-12 col-md-12">
												<div class="form-group">
													<div class="change-avatar">
														<div class="profile-img">
															<img src="assets/img/patients/patient.jpg" alt="User Image">
														</div>
														<div class="upload-img">
															<div class="change-photo-btn">
																<span><i class="fa fa-upload"></i> Upload Photo</span>
																<input type="file" class="upload">
															</div>
															<small class="form-text text-muted">Allowed JPG, GIF or PNG. Max size of 2MB</small>
														</div>
													</div>
												</div>
											</div> -->
								<div class="col-12 col-md-6">
									<div class="form-group">
										<label for="first_name">First Name</label>
										<input type="text" class="form-control" id="first_name" name="first_name"
											value="<?= !empty($usercontent['fname']) ? htmlspecialchars($usercontent['fname']) : ''; ?>">
									</div>
								</div>
								<div class="col-12 col-md-6">
									<div class="form-group">
										<label for="last_name">Last Name</label>
										<input type="text" class="form-control" id="last_name" name="last_name"
											value="<?= !empty($usercontent['lname']) ? htmlspecialchars($usercontent['lname']) : ''; ?>">
									</div>
								</div>
								<div class="col-12 col-md-6">
									<div class="form-group">
										<label for="dob">Date of Birth</label>
										<div class="cal-icon">
											<input type="text" class="form-control datetimepicker" id="dob" name="dob"
												value="<?= !empty($usercontent['dob']) ? htmlspecialchars(date('d-m-Y', strtotime($usercontent['dob']))) : ''; ?>">
										</div>
									</div>
								</div>
								<div class="col-12 col-md-6">
									<div class="form-group">
										<label for="blood_group">Blood Group</label>
										<select class="form-control select" id="blood_group" name="blood_group">
											<?php
											$bloodGroups = ['A-', 'A+', 'B-', 'B+', 'AB-', 'AB+', 'O-', 'O+'];
											foreach ($bloodGroups as $group) {
												$selected = (!empty($usercontent['blood_group']) && $usercontent['blood_group'] === $group) ? 'selected' : '';
												echo "<option value='$group' $selected>$group</option>";
											}
											?>
										</select>
									</div>
								</div>

								<div class="col-12 col-md-6">
									<div class="form-group">
										<label for="address">Address</label>
										<input type="text" class="form-control" id="address" name="address"
											value="<?= !empty($usercontent['address']) ? htmlspecialchars($usercontent['address']) : ''; ?>">
									</div>
								</div>
								<div class="col-12 col-md-6">
									<div class="form-group">
										<label for="city">City</label>
										<input type="text" class="form-control" id="city" name="city"
											value="<?= !empty($usercontent['city']) ? htmlspecialchars($usercontent['city']) : ''; ?>">
									</div>
								</div>
								<div class="col-12 col-md-6">
									<div class="form-group">
										<label for="state">State</label>
										<input type="text" class="form-control" id="state" name="state"
											value="<?= !empty($usercontent['state']) ? htmlspecialchars($usercontent['state']) : ''; ?>">
									</div>
								</div>
								<div class="col-12 col-md-6">
									<div class="form-group">
										<label for="pincode">Pin Code</label>
										<input type="text" class="form-control" id="pincode" name="pincode"
											value="<?= !empty($usercontent['zipcode']) ? htmlspecialchars($usercontent['zipcode']) : ''; ?>">
									</div>
								</div>
								<div class="col-12 col-md-6 d-none">
									<div class="form-group">
										<label for="email">Email ID</label>
										<input type="email" class="form-control" id="email" name="email"
											value="<?= !empty($usercontent['email']) ? htmlspecialchars($usercontent['email']) : ''; ?>">
									</div>
								</div>


							</div>
							<div class="submit-section">
								<button type="submit" class="btn btn-primary submit-btn">Save Changes</button>
							</div>
						</form>
						<!-- /Profile Settings Form -->

					</div>
				</div>
			</div>
		</div>
	</div>

</div>
<?php
include 'footer.php';
?>
<script>
	$(document).ready(function() {
		$('#updateForm .submit-btn').on('click', function(e) {
			e.preventDefault(); // Prevent default form submission

			let isValid = true; // Validation flag
			let formData = {}; // Object to store form data

			// Loop through each input and select within the form
			$('#updateForm input, #updateForm select').each(function() {
				let inputName = $(this).prev('label').text(); // Get label for field name
				let inputValue = $(this).val().trim(); // Get input value

				// Check if the field is empty
				if (!inputValue) {
					isValid = false;
					Swal.fire({
						icon: 'error',
						title: 'Validation Error',
						text: `${inputName} cannot be empty.`,
					});
					return false; // Exit loop on first error
				}

				// Add valid fields to formData
				let fieldName = $(this).attr('name') ||
					inputName.toLowerCase().replace(/\s+/g, '_'); // Fallback to field name
				formData[fieldName] = inputValue;
			});

			// Stop further execution if validation fails
			if (!isValid) return;

			// Send data via AJAX
			$.ajax({
				url: 'ajax/updateAllDetails.php', // Endpoint URL
				method: 'POST',
				data: formData,
				success: function(response) {
					try {
						let res = JSON.parse(response); // Parse JSON response
						if (res.success) {
							Swal.fire({
    icon: 'success',
    title: 'Updated Successfully',
    text: res.message || 'Your details have been updated.',
}).then(() => {
    // Reload page without query parameters
    window.location.href = window.location.origin + window.location.pathname;
});

						} else {
							Swal.fire({
								icon: 'error',
								title: 'Update Failed',
								text: res.message || 'Something went wrong. Please try again.',
							});
						}
					} catch (error) {
						Swal.fire({
							icon: 'error',
							title: 'Error',
							text: 'Invalid server response.',
						});
					}
				},
				error: function() {
					Swal.fire({
						icon: 'error',
						title: 'Server Error',
						text: 'Unable to update details at this moment. Please try again later.',
					});
				},
			});
		});

	});
</script>