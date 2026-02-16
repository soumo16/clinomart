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
<style>
    .img-thumbnail {
        max-width: 70%;
        margin: 10px;
    }

    .toggle-off {
        background: red;
        color: white;

    }
</style>
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">



<!-- Bootstrap Toggle CSS -->



<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="/dashboard">
                                    <i class="fas fa-home"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="#">Executive</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Add Executive</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>



        <form class="p-4 rounded bg-white shadow-lg">

            <h5 class="mb-3 fw-bold text-primary">Add New Executive</h5>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Executive Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Aadhar <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="aadhar">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Contact Number <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="mobile">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="username">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="password">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Address Line 1 <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="address_line1">
                </div>

                <div class="col-md-3">
                    <label class="form-label">City <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="city">
                </div>

                <div class="col-md-3">
                    <label class="form-label">State <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="state">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Pincode <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="pincode">
                </div>

                <div class="col-md-12 text-center pt-3">
                    <button class="btn btn-primary px-5" type="button" id="addButton" onclick="addExecutive()">Add Executive</button>
                </div>

            </div>
        </form>


    </div>

</div>

<?php
include('../footer.php');
?>

<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.tiny.cloud/1/hrwjbctjyqabcbkyjn5vpdxg5ssfacuass8i3pf1ussse12h/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>

<script src='src/jquery-customselect.js'></script>

<link href='src/jquery-customselect.css' rel='stylesheet' />

<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/themes/smoothness/jquery-ui.min.css"
    rel="stylesheet" type="text/css" />

<script type="text/javascript">
    function markInvalid(id, msg) {
        $(id).addClass("is-invalid").removeClass("is-valid");
        toastr.error(msg);
    }

    function markValid(id) {
        $(id).addClass("is-valid").removeClass("is-invalid");
    }

    function checkField(field, value) {
        if (value === "") return;
        $.post("inc/checkEntry.php", {
            field,
            value
        }, function(res) {
            if (res.exists) {
                markInvalid("#" + field, field + " already exists");
            } else {
                markValid("#" + field);
            }
        }, "json");
    }

    $("#username,#mobile,#aadhar,#email").blur(function() {
        checkField($(this).attr("id"), $(this).val());
    });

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
                id: '#address_line1',
                name: 'Address Line 1'
            },
            {
                id: '#city',
                name: 'City'
            },
            {
                id: '#state',
                name: 'State'
            },
            {
                id: '#pincode',
                name: 'Pincode'
            }
        ];

        let valid = true;

        // EMPTY check first
        fields.forEach(f => {
            const val = $(f.id).val().trim();
            if (!val) {
                markInvalid(f.id, `${f.name} is required`);
                valid = false;
            } else {
                markValid(f.id);
            }
        });

        // --- EXTRA VALIDATIONS ---

        // AADHAR
        const aadhar = $("#aadhar").val().trim();
        if (!/^\d{12}$/.test(aadhar)) {
            markInvalid("#aadhar", "Aadhar must be 12 digits");
            valid = false;
        } else {
            markValid("#aadhar");
        }

        // MOBILE
        const mobile = $("#mobile").val().trim();
        if (!/^\d{10}$/.test(mobile)) {
            markInvalid("#mobile", "Mobile must be 10 digits");
            valid = false;
        } else {
            markValid("#mobile");
        }

        // EMAIL
        const email = $("#email").val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            markInvalid("#email", "Enter a valid email");
            valid = false;
        } else {
            markValid("#email");
        }

        if (!valid) return;

        // AJAX
        $.ajax({
            type: "POST",
            url: "inc/add.php",
            dataType: "json",
          data: {
    name: $("#name").val(),
    aadhar: $("#aadhar").val(),
    mobile: $("#mobile").val(),
    email: $("#email").val(),
    username: $("#username").val(),
    password: $("#password").val(),
    address: $("#address_line1").val(),
    address_line1: $("#address_line1").val(),
    city: $("#city").val(),
    state: $("#state").val(),
    pincode: $("#pincode").val()
},


            beforeSend: function() {
                $('#addButton')
                    .html('<span class="spinner-border spinner-border-sm"></span> Processing...')
                    .prop('disabled', true);
            },
            success: function(res) {
                if (res.status === "Success") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Registration successful!',
                    }).then(() => location.reload());
                } else {
                    alert("Error: " + res.message);
                }
            },
            error: function(xhr, s, e) {
                toastr.error(e);
            },
            complete: function() {
                $("#addbutton").val("Edit");
            }
        });
    }
</script>