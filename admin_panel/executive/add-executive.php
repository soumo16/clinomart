<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
    header("Location: ../dashboard-executive.php");
    exit();
}

?>

<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Add Executive</h3>

                </div>
            </div>
        </div>
        <div class="card">

            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <form>
                            <div class="form-row">
                                <div class="col-md-4">
                                    <label for="name" id="toggleLabel">Executive Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" id="name" value="">
                                </div>

                                <div class="col-md-4">
                                    <label for="aadhar">Aadhar <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="aadhar" id="aadhar" placeholder="" value="">
                                </div>
                                <div class="col-md-4">
                                    <label for="mobile">Contact Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="mobile" id="mobile" placeholder="" value="">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-4">
                                    <label for="username">Username <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="username" id="username" placeholder="" value="">
                                </div>
                                <div class="col-md-4">
                                    <label for="password">Password <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="password" id="password" placeholder="" value="">
                                </div>
                                <div class="col-md-4">
                                    <label for="email" id="toggleLabel">Contact Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" id="email" placeholder="" value="">
                                </div>
                            </div>

                            <!-- Address Line 1, City, State, Pincode -->
                            <div class="form-row">
                                <div class="col-md-4">
                                    <label for="address_line1">Address Line 1 <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="address_line1" id="address_line1" placeholder="" value="">
                                </div>
                                <div class="col-md-3">
                                    <label for="city">City <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="city" id="city" placeholder="" value="">
                                </div>
                                <div class="col-md-3">
                                    <label for="state">State <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="state" id="state" placeholder="" value="">
                                </div>
                                <div class="col-md-2">
                                    <label for="pincode">Pincode <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="pincode" id="pincode" placeholder="" value="">
                                </div>
                            </div>

                            <!-- Address Line 2 -->
                            <div class="form-row">
                                <div class="col-md-4">
                                    <label for="address_line2">Address Line 2 </label>
                                    <input type="text" class="form-control" name="address_line2" id="address_line2" placeholder="" value="">
                                </div>
                                <div class="col-md-3">
                                    <label for="city2">City </label>
                                    <input type="text" class="form-control" name="city2" id="city2" placeholder="" value="">
                                </div>
                                <div class="col-md-3">
                                    <label for="state2">State </label>
                                    <input type="text" class="form-control" name="state2" id="state2" placeholder="" value="">
                                </div>
                                <div class="col-md-2">
                                    <label for="pincode2">Pincode </label>
                                    <input type="text" class="form-control" name="pincode2" id="pincode2" placeholder="" value="">
                                </div>
                            </div>

                            <div class="row col-md-12 mt-3 text-center" style="">
                                <button type="button" class="btn btn-info w-25" onclick="addExecutive()" id="addButton">
                                    <i class="check icon"></i> Add Executive
                                </button>
                            </div>
                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
include('../footer.php');
?>
<script type="text/javascript">
 
    $(document).ready(function() {
        function checkField(field, value) {
            if (value !== "") {
                $.ajax({
                    url: "inc/checkEntry.php",
                    type: "POST",
                    data: {
                        field: field,
                        value: value
                    },
                    success: function(response) {
                        if (response.exists) {
                            Swal.fire({
                                icon: "error",
                                title: `${field.charAt(0).toUpperCase() + field.slice(1)} already exists!`,
                                text: "Please use a different value.",
                            });
                            $("#" + field).addClass("is-invalid");
                        } else {
                            $("#" + field).removeClass("is-invalid").addClass("is-valid");
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: "An error occurred while checking the " + field + ".",
                        });
                    }
                });
            }
        }

        // Blur events for fields
        $("#username").blur(function() {
            const username = $(this).val();
            checkField("username", username);
        });

        $("#mobile").blur(function() {
            const mobile = $(this).val();
            checkField("mobile", mobile);
        });

        $("#aadhar").blur(function() {
            const aadhar = $(this).val();
            checkField("aadhar", aadhar);
        });

        $("#email").blur(function() {
            const email = $(this).val();
            checkField("email", email);
        });
    });

    function addExecutive() {
        const fields = [{
                id: '#name',
                name: 'Name'
            },
            {
                id: '#aadhar',
                name: 'Aadhar'
            },
            {
                id: '#mobile',
                name: 'Mobile'
            },
            {
                id: '#email',
                name: 'Email'
            },
            {
                id: '#username',
                name: 'Username'
            },
            {
                id: '#password',
                name: 'Password'
            },
            {
                id: '#address',
                name: 'Address'
            }
        ];

        let allFieldsFilled = true;

        // Iterate over each field
        fields.forEach(field => {
            const value = $(field.id).val().trim();

            if (value.length === 0 || value === '0') {
                toastr.error(`${field.name} is required`);
                allFieldsFilled = false;
            }
        });

        if (!allFieldsFilled) {
            return;
        }

        $.ajax({
            type: "POST",
            url: "inc/add.php",
            dataType: "json",
            data: {
                name: $("#name").val(),
                email: $("#email").val(),
                address: $("#address").val(),
                mobile: $("#mobile").val(),
                aadhar: $("#aadhar").val(),
                username: $("#username").val(),
                password: $("#password").val(),

            },
            beforeSend: function() {
                $('#addButton').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...').prop('disabled', true);
            },
            success: function(response) {
                if (response.status === "Success") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Registration succesfull!',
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
            error: function(xhr, status, error) {
                toastr.error(error);
            },
            complete: function() {
                $("#addbutton").val("Edit");
            },
        });

    }
</script>