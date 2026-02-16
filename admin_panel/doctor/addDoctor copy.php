<?php
session_start();
include ('../header.php');
include_once ("../config/config.php");
include_once ("../sessionValidation.php");
$usertype = $_SESSION["inv_usertype"];
if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
    header("Location: ../dashboard-executive.php");
    exit();
}
$userId = $_SESSION["inv_executiveId"];
?>
<style>
    .calendar {
        margin: 20px 0;
    }

    .calendar th,
    .calendar td {
        width: 150px;
        padding: 10px;
        text-align: center;
        vertical-align: middle;
    }

    .calendar th {
        background-color: #f8f9fa;
    }

    .calendar td {
        height: 100px;
        border: 1px solid #dee2e6;
    }

    .calendar .today {
        background-color: #d4edda;
    }

    .calendar td:hover {
        background-color: #e2e6ea;
        cursor: pointer;
    }

    .calendar-nav {
        margin-bottom: 10px;
        text-align: center;
    }

    /* Style for selected dates */
    .selected-date {
        background-color: #007bff;
        color: white;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Add Doctor</h3>

                </div>
            </div>
        </div>
        <div class="card">

            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <form id="#doctorForm">

                        <input type="text" class="form-control" name="id" id="id" value="<?php echo $row1['id']; ?>" hidden>

                            <div class="form-row">
                                <div class="col-md-4 mb-3">
                                    <label for="" id="toggleLabel"> Name</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="name" id="name" value="">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="" id="">Registration Id</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="regId" id="regId" placeholder=""
                                        value="">
                                </div>

                                <div class="col-md-4">
                                    <label for="" id="">Qualification</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="qualification" id="qualification"
                                        placeholder="" value="">
                                </div>


                            </div>
                            <div class="form-row">
                                <div class="col-md-4 mb-3">
                                    <label for="" id="">Contact Number</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="mobile" id="mobile" placeholder=""
                                        value="">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="" id="">Username</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="username" id="username" placeholder=""
                                        value="">
                                </div>

                                <div class="col-md-4">
                                    <label for="" id="">Password</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="password" id="password" placeholder=""
                                        value="">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-md-4 mb-3">
                                    <label for="" id="toggleLabel">Contact Email</label><span
                                        style="color:red;">*</span>
                                    <input type="text" class="form-control" name="email" id="email" placeholder=""
                                        value="">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="address">Address</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="address" id="address" placeholder=""
                                        value="">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label for="address">Speciality</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="speciality" id="speciality"
                                        placeholder="" value="">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label for="address">Block Time</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="blockTime" id="blockTime"
                                        placeholder="" value="">
                                </div>


                                <div class="col-md-4 mb-4">
                                    <label for="address">Image</label><span style="color:red;">*</span>
                                    <input type="file" class="form-control" name="image" id="image"
                                        placeholder="Upload image" value="">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label for="address">Clinic</label><span style="color:red;">*</span>
                                    <select class="form-multi-select form-control" id="clinic" name="clinic[]"
                                        multiple="multiple">


                                    </select>
                                </div>
                                <div class="col-md-4 mb-4" style="margin-top:31px;">
                                    <button class="btn btn-primary" type="button" onclick="validateForm()"
                                        id="addButton">Add</button>
                                </div>
                            </div>


                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
        include ('../footer.php');
        ?>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script type="text/javascript">

            $.ajax({
                url: 'inc/fetchClinic.php',
                method: 'GET',
                dataType: 'json',
                success: function (data) {
                    const selectElement = $('#clinic');

                    // Populate the dropdown with options from the server
                    data.forEach(doctor => {
                        const option = $('<option>').val(doctor.id).text(doctor.name);
                        selectElement.append(option);
                    });
                },
                error: function (error) {
                    tostr.error('Error fetching product options:', error);
                }
            });


            $(document).ready(function () {
                $('#clinic').select2({
                    placeholder: "Select clinic",
                    allowClear: true
                });
            });


            $('#username').on('input', function () {
                // Get the value of the invoice number input
                var username = $(this).val();

                // Make an AJAX request to check if the invoice number exists
                $.ajax({
                    url: 'inc/check_username.php', // Replace with your server-side script
                    type: 'POST',
                    data: {
                        username: username
                    },
                    success: function (response) {
                        try {
                            var jsonResponse = JSON.parse(response);

                            if (jsonResponse.status === 'error') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Error checking username. Please try again.',
                                });
                            } else if (jsonResponse.exists) {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Username Exists',
                                    text: 'Username already exists. Please use a different one.',
                                });
                                // Clear the value of the input
                                $('#username').val('');
                            } else {
                                // Invoice number is unique, do nothing
                            }
                        } catch (error) {
                            console.error('Error parsing server response', error);
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error. Please try again.',
                        });
                    }
                });
            });

            $('#mobile').on('input', function () {
                // Get the value of the invoice number input
                var mobile = $(this).val();

                // Make an AJAX request to check if the invoice number exists
                $.ajax({
                    url: 'inc/check_mobile.php', // Replace with your server-side script
                    type: 'POST',
                    data: {
                        mobile: mobile
                    },
                    success: function (response) {
                        try {
                            var jsonResponse = JSON.parse(response);

                            if (jsonResponse.status === 'error') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Error checking username. Please try again.',
                                });
                            } else if (jsonResponse.exists) {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Mobile Number Exists',
                                    text: 'Mobile number already exists. Please use a different one.',
                                });
                                // Clear the value of the input
                                $('#mobile').val('');
                            } else {
                                // Invoice number is unique, do nothing
                            }
                        } catch (error) {
                            console.error('Error parsing server response', error);
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error checking username. Please try again.',
                        });
                    }
                });
            });


            function checkCount() {
                var id = $("#userId").val();
                $.ajax({
                    type: "POST",
                    url: "inc/checkLimit.php",
                    dataType: "json",
                    data: {
                        id: id,
                    },
                    beforeSend: function () {
                        //$('#addButton').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...').prop('disabled', true);
                    },
                    success: function (response) {
                        if (response.status === "success") {
                            validateForm();
                        } else if (response.status === "reached") {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Clinic Limit Reached!',
                                confirmButtonText: 'Ok',
                                cancelButtonText: 'No'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        toastr.error(error);
                    },
                    complete: function () {
                        $("#addbutton").val("Edit");
                    },
                });
            }

            function validateForm() {
                const fields = [
                    { id: '#name', name: 'Name' },
                    { id: '#regId', name: 'Registration Id' },
                    { id: '#mobile', name: 'Mobile' },
                    { id: '#email', name: 'Email' },
                    { id: '#username', name: 'Username' },
                    { id: '#password', name: 'Password' },
                    { id: '#address', name: 'Address' },
                    { id: '#qualification', name: 'Qualification' },
                    { id: '#speciality', name: 'Speciality' }

                ];

                let allFieldsFilled = true;
                fields.forEach(field => {
                    const value = $(field.id).val().trim();

                    if (value.length === 0 || value === '0') {
                        toastr.error(`${field.name} is required`);
                        allFieldsFilled = false;
                    }
                });

                if (allFieldsFilled) {
                    otpSend();
                }
            }



            function otpSend() {

                Swal.fire({
                    title: "Sending OTP",
                    text: "Please wait...",
                    allowOutsideClick: false,
                    onBeforeOpen: () => {
                        Swal.showLoading();
                    },
                });
                var email = $("#email").val();
                $.ajax({
                    type: "POST",
                    url: "inc/otp_send.php",
                    dataType: "json",
                    data: {
                        email: email,
                    },
                    beforeSend: function () {
                        $("#otpButton").addClass("loading");
                    },
                    success: function (response) {
                        Swal.close();
                        $("#otpButton").removeClass("loading");
                        toastr.success("OTP sent successfully");
                        //response = JSON.parse(response);
                        var returnedOtp = response.otp;

                        Swal.fire({
                            title: 'Enter OTP',
                            input: 'text',
                            showCancelButton: true,
                            confirmButtonText: 'Submit',
                            cancelButtonText: 'Cancel',
                            inputValidator: (value) => {
                                if (!value) {
                                    return 'You need to enter the OTP!';
                                }
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                var enteredOTP = result.value;
                                if (enteredOTP == returnedOtp) {
                                    addDoctor();
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Incorrect OTP',
                                        text: 'Please try again with the correct OTP.',
                                        confirmButtonText: 'OK',
                                    });
                                }
                            }
                        });
                    },
                    error: function (xhr, status, error) {
                        Swal.close();
                        toastr.error("Error sending OTP: " + error);
                    }
                });
            }

            function addDoctor() {
                const form = $('#doctorForm')[0];
                const formData = new FormData(form);
                $.ajax({
                    type: "POST",
                    url: "inc/add.php",
                    dataType: "json",
                    data: formData,
                    processData: false, // Prevents jQuery from converting the data into a query string
                    contentType: false, // Sets the content type to false so that jQuery doesn't set it
                    beforeSend: function () {
                        $('#addButton').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...').prop('disabled', true);
                    },
                    success: function (response) {
                        if (response.status === "Success") {
                            Swal.fire({
                                icon: 'success',
                                title: 'Registration successful!',
                                showCancelButton: false,
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload(); // Reload the page
                                }
                            });
                        } else {
                            alert("Error: " + response.message, "Error");
                        }
                    },
                    error: function (xhr, status, error) {
                        toastr.error(error);
                    },
                    complete: function () {
                        $("#addButton").html("Add").prop('disabled', false);
                    },
                });
            }

        </script>