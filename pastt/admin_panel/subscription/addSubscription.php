<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
    header("Location: ../dashboard.php");
    exit();
}
?>
<style>
    .img-thumbnail {
        max-width: 70%;
        margin: 10px;
    }
</style>

<!-- Bootstrap Toggle CSS -->

<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css"
    rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Bootstrap Toggle JS -->


<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Add Subscription</h3>

                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <form>
                            <div class="form-row">
                                <div class="col-md-4 mb-4">
                                    <label for="" id="toggleLabel">Name </label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="name" value="" id="name"
                                        placeholder="Name">
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="" id="">Time</label>
                                    <input type="text" class="form-control" name="time" value="" id="time"
                                        placeholder="Time">
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="" id="">Amount</label>
                                    <input type="text" class="form-control" name="amount" value="" id="amount"
                                        placeholder="Amount">
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="" id="">Trial Period</label>
                                    <input type="text" class="form-control" name="trialPeriod" value="" id="trialPeriod"
                                        placeholder="Trial Period">
                                </div>
                                <div class="col-md-4 mb-4 mt-4">
                                    <label for="" id="toggleLabel">Status</label><span style="color:red;">*</span>
                                    <input type="checkbox" name="status" id="status" checked data-toggle="toggle"
                                        data-on="Active" data-off="Inactive">
                                </div>
                                <div class="col-md-4 mb-4 mt-4">
                                    <label for="" id="toggleLabel">Custom</label><span style="color:red;">*</span>
                                    <input type="checkbox" name="custom" id="custom" data-toggle="toggle"
                                        data-on="Active" data-off="Inactive">
                                </div>
                                <div class="col-md-12 mb-4" id="customDiv" hidden>
                                    <label for="" id="">Clinic</label>
                                    <select class="form-multi-select form-control" id="clinic" name="clinic[]"
                                        multiple="multiple">
                                    </select>
                                </div>
                            </div>

                            <!-- Move the button inside the form -->
                            <div class="form-row">
                                <div class="col-md-4">
                                    <button class="btn btn-primary" type="button" onclick="addSubscription()"
                                        id="addButton">Add</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>
<?php
include('../footer.php');
?>
<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">

    $(document).ready(function () {
        // Initially show or hide the div based on the checkbox status
        toggleTrialPeriod();

        // On change of the checkbox
        $('#trial').change(function () {
            toggleTrialPeriod();
        });

        $(document).ready(function () {
            $('#clinic').select2({
                placeholder: "Select clinic",
                allowClear: true
            });
        });

        function toggleTrialPeriod() {
            if ($('#trial').is(':checked')) {
                // Remove the 'hidden' attribute when checkbox is checked

            } else {
                // Add the 'hidden' attribute when checkbox is unchecked
                $('#trialPeriodDiv').attr('hidden', true);
            }
        }
    });

    $(document).ready(function () {
        // Listen to the change event of the checkbox
        $('#custom').change(function () {
            if ($(this).prop('checked')) {
                // If checked, make an AJAX call to fetchClinic.php
                $.ajax({
                    url: 'inc/fetchClinic.php',
                    type: 'GET',
                    success: function (data) {
                        const selectElement = $('#clinic');
                        data.forEach(doctor => {
                            const option = $('<option>').val(doctor.id).text(doctor.name);
                            selectElement.append(option);
                        });
                        $('#customDiv').removeAttr('hidden');
                    },
                    error: function (xhr, status, error) {
                        // Handle error
                        console.error("Error: " + error);
                    }
                });
            }
        });
    });

    $(document).ready(function () {
        $('#status').bootstrapToggle();
    });

    function addSubscription() {
        const fields = [
            { id: '#name', name: 'Name' },
            { id: '#time', name: 'Time' },
            { id: '#amount', name: 'Amount' },
            { id: '#status', name: 'Status' },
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

        // Gather the selected values from the multi-select
        let selectedClinics = $('#clinic').val();  // This will be an array of selected values

        $.ajax({
            type: "POST",
            url: "inc/insert.php",
            dataType: "json",
            data: {
                name: $("#name").val(),
                time: $("#time").val(),
                amount: $("#amount").val(),
                trialPeriod: $("#trialPeriod").val(),
                status: $('#status').is(':checked') ? 'active' : 'inactive',
                custom: $('#custom').is(':checked') ? 'true' : 'false',
                clinic: selectedClinics,  // Send the multi-select array to the server
            },
            beforeSend: function () {
                Swal.fire({
                    title: 'Please wait...',
                    text: 'Processing your request',
                    icon: 'info',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                $("#addButton").addClass("loading");
            },
            success: function (response) {
                Swal.close(); // Close the loading modal
                if (response.status === "success") {
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                    Swal.fire({
                        title: 'Success!',
                        text: 'Subscription added successfully!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
                $("#addButton").removeClass("loading");
            },
            error: function (xhr, status, error) {
                Swal.fire({
                    title: 'Error!',
                    text: error,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            },
            complete: function () {
                $("#addButton").val("Create");
            },
        });
    }




</script>