<?php
error_reporting(0);
session_start();
include ('header.php');
include_once ("../config/config.php");
include_once ("sessionValidation.php");
if (isset($_SESSION["clinic_usertype"]) && $_SESSION["clinic_usertype"] != "clinic" && $_SESSION["clinic_usertype"] != "doctor") {
    // Redirect the user to the dashboard or another appropriate page
    echo "Redirecting to dashboard...";
    header("Location: ../dashboard.php");
    exit();
}
$userId = null;
$usertype = $_SESSION["clinic_usertype"];
if (isset($usertype)) {
    switch ($usertype) {
        case 'doctor':
            $userId = $_SESSION['doctorId'] ?? null;
            break;
        case 'clinic':
            $userId = $_SESSION['doctorId'] ?? null;
            break;
    }
}


$sql_qry = "SELECT * FROM onboardings WHERE id = '$userId' AND boardType = '$usertype'";
$res1 = $conn->query($sql_qry);
if ($res1->num_rows > 0) {
    $row1 = $res1->fetch_assoc();
}
?>
<div class="page-wrapper">

    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Clinic Profile</h3>

                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="row">
            <div class="col-md-12">
                <div class="profile-header">
                    <div class="row align-items-center">
                        <div class="col-auto profile-image">
                            <a href="#">
                                <img src="./<?php echo $row1['logo']; ?>" alt="" height="100px" width="100px"
                                    alt="Image">
                            </a>
                        </div>
                        <div class="col ml-md-n2 profile-user-info">
                            <h4 class="user-name mb-0"><?php echo $row1['name']; ?></h4>
                            <h6 class="text-muted"><?php echo $row1['email']; ?></h6>
                            <div class="user-Location"><i class="fa fa-map-marker"></i> <?php echo $row1['address']; ?>
                            </div>

                        </div>

                    </div>
                </div>
                <div class="profile-menu">
                    <ul class="nav nav-tabs nav-tabs-solid">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#per_details_tab">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#password_tab">Password</a>
                        </li>
                    </ul>
                </div>
                <div class="tab-content profile-tab-cont">

                    <!-- Personal Details Tab -->
                    <div class="tab-pane fade show active" id="per_details_tab">

                        <!-- Personal Details -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title d-flex justify-content-between">
                                            <span>Clinic Details</span>
                                            <a class="edit-link" data-toggle="modal" href="#edit_personal_details"><i
                                                    class="fa fa-edit mr-1"></i>Edit</a>
                                        </h5>
                                        <div class="row">
                                            <p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Name</p>
                                            <p class="col-sm-10"><?php echo $row1['name']; ?></p>
                                        </div>
                                        <div class="row">
                                            <p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Joining Date</p>
                                            <p class="col-sm-10"><?php echo $row1['joiningDate']; ?></p>
                                        </div>
                                        <div class="row">
                                            <p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Email ID</p>
                                            <p class="col-sm-10"><?php echo $row1['email']; ?></p>
                                        </div>
                                        <div class="row">
                                            <p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Mobile</p>
                                            <p class="col-sm-10"><?php echo $row1['contact']; ?></p>
                                        </div>
                                        <div class="row">
                                            <p class="col-sm-2 text-muted text-sm-right mb-0">Address</p>
                                            <p class="col-sm-10 mb-0"><?php echo $row1['address']; ?></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Edit Details Modal -->
                                <div class="modal fade" id="edit_personal_details" aria-hidden="true" role="dialog">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Personal Details</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="clinicDetails">
                                                    <input type="hidden" value="<?php echo $row1['id']; ?>" name="id"
                                                        id="id">
                                                    <div class="row form-row">
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <label>Name</label>
                                                                <input type="text" class="form-control"
                                                                    value="<?php echo $row1['name']; ?>" name="name" id="name">
                                                            </div>
                                                        </div>

                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <label>Joining Date</label>
                                                                <div class="cal-icon">
                                                                    <input type="text" class="form-control" name="joiningDate" id="joiningDate"
                                                                        value="<?php echo $row1['joiningDate']; ?>" readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label>Email ID</label>
                                                                <input type="email" class="form-control" name="email" id="email"
                                                                    value="<?php echo $row1['email']; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label>Mobile</label>
                                                                <input type="text" class="form-control" name="contact" id="contact"
                                                                    value="<?php echo $row1['contact']; ?>">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label>Registration Id</label>
                                                                <input type="text" class="form-control" name="regId" id="regId"
                                                                    value="<?php echo $row1['registrationId']; ?>">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label>Address</label>
                                                                <input type="text" class="form-control" name="address" id="address"
                                                                    value="<?php echo $row1['address']; ?>">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label>Username</label>
                                                                <input type="text" class="form-control" name="username" id="username"
                                                                    value="<?php echo $row1['username']; ?>">
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label>Logo</label>
                                                            <input type="file" class="form-control" placeholder=""
                                                                name="logo" id="logo" value="">
                                                            <img src="./<?php echo $row1['logo']; ?>" alt=""
                                                                height="100px" width="100px">
                                                        </div>

                                                    </div>
                                                    <button type="button" onclick="editDetails()" class="btn btn-primary btn-block">Save
                                                        Changes</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Edit Details Modal -->

                            </div>


                        </div>
                        <!-- /Personal Details -->

                    </div>
                    <!-- /Personal Details Tab -->

                    <!-- Change Password Tab -->
                    <div id="password_tab" class="tab-pane fade">

                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Change Password</h5>
                                <div class="row">
                                    <div class="col-md-10 col-lg-6">
                                        <form>
                                            
                                            <div class="form-group">
                                                <label>New Password</label>
                                                <input type="password" class="form-control" name="newPassword" id="newPassword">
                                            </div>
                                            <div class="form-group">
                                                <label>Confirm Password</label> 
                                                <input type="password" class="form-control" name="confirmPassword" id="confirmPassword">
                                            </div>
                                            <button class="btn btn-primary" type="button" onclick="changePassword()">Save Changes</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Change Password Tab -->

                </div>
            </div>
        </div>


    </div>
</div>
<!-- /Page Wrapper -->

</div>
<?php
include ('./footer.php');
?>

<script type="text/javascript">

    

    function changePassword() {
        var id = <?php echo $_SESSION['doctorId']; ?>;
		var usertype = '<?php echo $_SESSION["clinic_usertype"]; ?>';
        var newPassword = $("#newPassword").val();
        var confirmPassword = $("#confirmPassword").val();
		 if (newPassword=='') {
            toastr.error("Please enter password", "Error");
            return;
        }
        if (newPassword !== confirmPassword) {
            toastr.error("New and confirm passwords do not match", "Error");
            return;
        }
        $.ajax({
            type: "POST",
            url: "changePassword.php",
            data: { id: id, newPassword: newPassword },
            success: function (response) {
                var jsonData = JSON.parse(response);
                if (jsonData.status === "success") {
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                    toastr.success("Password changed successfully!");
                } else {
                    toastr.error("Error: " + response.message, "Error");
                }
            },
            error: function (error) {
                // Handle error
                toastr.error("Error changing password");
            }
        });
        closeChangePasswordModal();
    }


    



    function editDetails() {
        // Ensure jQuery is loaded
        if (typeof $ === 'undefined') {
            console.error("jQuery is not loaded. Please include jQuery.");
            return;
        }

        // Create FormData object from the form
        const formElement = document.getElementById("clinicDetails");
        if (!formElement) {
            console.error("Form element not found.");
            return;
        }
        const formData = new FormData(formElement);

        $.ajax({
            type: "POST",
            url: "edit.php",
            dataType: "json",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                $("#addButton").addClass("loading");
            },
            success: function (response) {
                if (response.status === "success") {
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                    toastr.success("Clinic edited successfully!");
                } else {
                    toastr.error("Error: " + response.message, "Error");
                }
                $("#addButton").removeClass("loading");
            },
            error: function (xhr, status, error) {
                toastr.error(error);
            },
            complete: function () {
                $("#addButton").removeClass("loading");
                $("#addButton").val("Edit");
            },
        });
    }

</script>