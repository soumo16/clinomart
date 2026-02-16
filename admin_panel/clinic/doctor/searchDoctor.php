<?php
session_start();
error_reporting(0);
include('../header.php');
include_once("../config.php");
include_once("../sessionValidation.php");
?>

<style>
    #dropdownMenu {
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 1000;
        display: none;
        float: left;
        min-width: 100%;
        padding: 0;
        margin: 0;
        font-size: 1rem;
        color: #212529;
        text-align: left;
        list-style: none;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0, 0, 0, 0.15);
        border-radius: 0.25rem;
    }

    /* Ensure the input group and span do not affect the dropdown menu */
    .input-group-prepend .input-group-text {
        display: flex;
        align-items: center;
    }

    .input-group {
        position: relative;
    }

    .form-control {
        width: 100%;
    }

    /* Show the dropdown menu */
    #dropdownMenu.show {
        display: block;
    }
</style>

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
                                <a href="#">Doctors</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Search Doctor</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <form action="#">
            <div class="form-group row">
                <div class="col-lg-12">
                    <div class="input-group container">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon1"><i class="fa fa-search" aria-hidden="true"></i></span>
                        </div>
                        <input type="text" class="form-control" id="searchInput" name="search" placeholder="Search by doctor name, ID, contact, or email">
                        <ul id="dropdownMenu" class="dropdown-menu"></ul>
                    </div>
                    <!-- Default UI Before Searching -->
                    <div class="col-md-12 col-lg-12 col-xl-12 mt-3 row" id="clinic-container">
                        <div class="text-center p-4 border rounded shadow-sm" style="background: #f8f9fa;">
                            <img src="https://img.freepik.com/free-vector/man-looking-building-through-magnifier_778687-1170.jpg?ga=GA1.1.2046630838.1734788459&semt=ais_hybrid" alt="Search Doctor" class="img-fluid" width="150">
                            <h4 class="mt-3 text-muted">Search for Doctors</h4>
                            <p class="text-secondary">Find doctors by their name, ID, contact number, or email.</p>
                        </div>
                    </div>
                </div>
            </div>
        </form>




    </div>
</div>

</div>
</div>

<?php
include('../footer.php');
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    function viewProfile(doctorId) {
        // Redirect to the profile page with doctor ID
        window.location.href = 'http://clinomart.com/admin_panel/clinic/doctor-profile.php?id=' + btoa(doctorId);
    }

    $(document).ready(function() {
        let searchTimeout; // Declare a timeout variable for debounce

        $("#searchInput").on("keyup", function() {
            clearTimeout(searchTimeout); // Clear any previous timeout

            let searchTerm = $(this).val().trim();

            if (searchTerm.length > 2) {
                // Show the searching loader
                $("#clinic-container").html(`
            <div class="text-center">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-2"><strong>We are searching, please wait...</strong></p>
            </div>
        `).show();

                // Debounce the AJAX request by setting a timeout
                searchTimeout = setTimeout(function() {
                    $.ajax({
                        url: "inc/fetchDoctors.php",
                        type: "POST",
                        data: {
                            search: searchTerm
                        },
                        success: function(response) {
                            let jsonResponse = JSON.parse(response);

                            // Simulate a 3-second delay before showing results
                            setTimeout(function() {
                                if (jsonResponse.found) {
                                    $('#clinic-container').html(jsonResponse.html).show();
                                } else {
                                    $('#clinic-container').html(`
                                <div class="text-center">
                                    <img style="height:350px;" src="https://img.freepik.com/premium-vector/result-found-flat-style-design-vector-stock-illustrations_848977-514.jpg" alt="">
                                </div>
                            `).show();
                                }
                            }, 3000); // 3-second delay
                        },
                        error: function() {
                            $("#clinic-container").html('<p class="text-danger">Error fetching results. Try again.</p>');
                        }
                    });
                }, 500); // 500ms debounce time
            } else {
                $("#clinic-container").hide(); // Hide the results when search term is too short
            }
        });

    });
    $(document).on("click", ".map-doctor-btn", function(e) {
        e.preventDefault();
        let doctorId = $(this).data("doctor-id");

        Swal.fire({
            title: "Enter the consultation fee",
            input: "number",
            inputAttributes: {
                min: 0,
                step: 1
            },
            showCancelButton: true,
            confirmButtonText: "Proceed",
            cancelButtonText: "Cancel",
            confirmButtonColor: "#28a745",
            cancelButtonColor: "#d33",
            inputValidator: (value) => {
                if (!value || value <= 0) {
                    return "Please enter a valid fee amount!";
                }
            }
        }).then((feeResult) => {
            if (feeResult.isConfirmed) {
                let feeAmount = feeResult.value;

                Swal.fire({
                    title: "Are you sure?",
                    text: `You want to map this doctor profile with your clinic for ₹${feeAmount}.`,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, Map it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "inc/mapClinic.php",
                            type: "POST",
                            data: {
                                doctor_id: doctorId,
                                fee_amount: feeAmount
                            },
                            dataType: "json",
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        title: "Approval request sent!",
                                        text: "Doctor profile has been successfully sent for approval.",
                                        icon: "success",
                                        timer: 2000,
                                        showConfirmButton: false
                                    });
                                    setTimeout(() => {
                                        location.reload(); // Reload to update UI
                                    }, 2000);
                                } else {
                                    Swal.fire("Error!", "Something went wrong. Please try again.", "error");
                                }
                            },
                            error: function() {
                                Swal.fire("Error!", "Unable to process your request. Try again.", "error");
                            }
                        });
                    }
                });
            }
        });
    });
</script>