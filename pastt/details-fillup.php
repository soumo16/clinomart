<?php
include 'header.php';
?>
<div class="content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-md-8 offset-md-2">

                <!-- Register Content -->
                <div class="account-content">
                    <div class="row align-items-center justify-content-center">

                        <div class="col-md-12 col-lg-6 login-left">
                            <div class="login-header">
                                <h3>Filll up More Details <a class="d-none" href="doctor-register.html">Are you a Doctor?</a></h3>
                            </div>

                            <!-- Register Form -->
                            <form id="updateDetailsForm">
                                <div class="row form-row">
                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="dob">Date of Birth</label>
                                            <div class="cal-icon">
                                                <input type="text" id="dob" name="dob" class="form-control datetimepicker" value="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="bloodGroup">Blood Group</label>
                                            <select id="bloodGroup" name="bloodGroup" class="form-control select">
                                                <option>A-</option>
                                                <option>A+</option>
                                                <option>B-</option>
                                                <option>B+</option>
                                                <option>AB-</option>
                                                <option>AB+</option>
                                                <option>O-</option>
                                                <option>O+</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="address">Address</label>
                                            <input type="text" id="address" name="address" class="form-control" value="">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="city">City</label>
                                            <input type="text" id="city" name="city" class="form-control" value="">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="state">State</label>
                                            <input type="text" id="state" name="state" class="form-control" value="West Bengal">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="zipCode">Zip Code</label>
                                            <input type="text" id="zipCode" name="zipCode" class="form-control" value="">
                                        </div>
                                    </div>
                                </div>
                                <div class="submit-section">
                                    <button type="button" id="submitDetails" class="btn btn-primary submit-btn w-100">Proceed</button>
                                </div>
                                <!-- /Register Form -->

                        </div>
                        <div class="col-md-7 col-lg-6 login-right">
                            <img src="https://img.freepik.com/free-vector/hr-department-responsibilities-candidate-employment-applicants-recruitment-vacancy-filling-recruiter-choosing-suitable-worker-personnel_335657-2683.jpg?ga=GA1.1.857499716.1701782999&semt=ais_hybrid" class="img-fluid" alt="Doccure Register">
                        </div>
                    </div>
                </div>
                <!-- /Register Content -->

            </div>
        </div>

    </div>

</div>
<?php
include 'footer.php';

?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        if($('.datetimepicker').length > 0) {
		$('.datetimepicker').datetimepicker({
			format: 'DD/MM/YYYY',
			icons: {
				up: "fas fa-chevron-up",
				down: "fas fa-chevron-down",
				next: 'fas fa-chevron-right',
				previous: 'fas fa-chevron-left'
			}
		});
	}
        $('#submitDetails').click(function() {
            var formData = {
                dob: $('#dob').val(),
                bloodGroup: $('#bloodGroup').val(),
                address: $('#address').val(),
                city: $('#city').val(),
                state: $('#state').val(),
                zipCode: $('#zipCode').val(),
                pid: new URLSearchParams(window.location.search).get('pid') // Get pid from URL
            };

            $.ajax({
                url: 'ajax/updateDetails.php',
                type: 'POST',
                data: formData,
                success: function(response) {
                    try {
                        var parsedResponse = typeof response === 'object' ? response : JSON.parse(response);
                        if (parsedResponse.success) {
                            Swal.fire({
                                title: 'Success',
                                text: 'Details updated successfully!',
                                icon: 'success',
                                confirmButtonText: 'OK',
                                allowOutsideClick: false
                            }).then(() => {
                                // window.location.href = 'details-fillup.php?pid=' + formData.pid;
                                  window.location.href = './index.php';
                            });
                        } else {
                            Swal.fire('Error', parsedResponse.message, 'error');
                        }
                    } catch (e) {
                        Swal.fire('Error', 'Invalid response format.', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'There was an issue processing your request.', 'error');
                }
            });
        });
    });
</script>