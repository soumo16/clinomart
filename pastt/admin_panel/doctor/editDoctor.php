<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
$usertype = $_SESSION["inv_usertype"];
$name = $_SESSION["inv_username"];
if (isset($_SESSION["inv_executiveId"])) {
    $userId = $_SESSION["inv_executiveId"];
}
$sql_qry = "select * from doctor where id='" . $_GET['doctorId'] . "'";
$res1 = $conn->query($sql_qry);
if ($res1->num_rows > 0) {
    $row1 = $res1->fetch_assoc();
}
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Edit Doctor</h3>

                </div>
            </div>
        </div>
        <div class="card">

            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <form id="#doctorForm">

                            <input type="text" class="form-control" name="userId" id="userId"
                                value="<?php echo $userId; ?>" hidden>
                            <div class="form-row">
                                <div class="col-md-4 mb-3">
                                    <label for="" id="toggleLabel"> Name</label>
                                    <input type="text" class="form-control" name="name" id="name"
                                        value="<?php echo $row1['name']; ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="" id="">Registration Id</label>
                                    <input type="text" class="form-control" name="regId" id="regId" placeholder=""
                                        value="<?php echo $row1['regId']; ?>">
                                </div>

                                <div class="col-md-4">
                                    <label for="" id="">Qualification</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="qualification" id="qualification"
                                        placeholder="" value="<?php echo $row1['qualification']; ?>">
                                </div>


                            </div>
                            <div class="form-row">
                                <div class="col-md-4 mb-3">
                                    <label for="" id="">Contact Number</label>
                                    <input type="text" class="form-control" name="mobile" id="mobile" placeholder=""
                                        value="<?php echo $row1['mobile']; ?>">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="" id="">Username</label>
                                    <input type="text" class="form-control" name="username" id="username" placeholder=""
                                        value="<?php echo $row1['username']; ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="" id="toggleLabel">Contact Email</label>
                                    <input type="text" class="form-control" name="email" id="email" placeholder=""
                                        value="<?php echo $row1['email']; ?>">
                                </div>

                            </div>
                            <div class="form-row">

                                <div class="col-md-4 mb-3">
                                    <label for="address">Address</label>
                                    <input type="text" class="form-control" name="address" id="address" placeholder=""
                                        value="<?php echo $row1['address']; ?>">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label for="address">Speciality</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="speciality" id="speciality"
                                        placeholder="" value="<?php echo $row1['speciality']; ?>">
                                </div>


                                <div class="col-md-4 mb-4">
                                    <label for="address">Clinic</label><span style="color:red;">*</span>
                                    <select class="form-multi-select form-control" id="clinic" name="clinic[]"
                                        multiple="multiple">
                                        <?php
                                        $zoneQuery = "SELECT id, name FROM onboardings WHERE boardType = 'clinic'";
                                        $result = $conn->query($zoneQuery);

                                        // Assuming $row1['clinicId'] contains a comma-separated string of selected clinic IDs
                                        $selectedClinics = explode(',', $row1['clinicId']); // Convert the comma-separated string to an array
                                        
                                        // Check if there are clinics
                                        if ($result->num_rows > 0) {
                                            echo '<option value="" disabled>Select clinic</option>';

                                            // Output data of each row
                                            while ($row = $result->fetch_assoc()) {
                                                $zoneId = $row['id'];
                                                $zoneName = $row['name'];
                                                $selected = in_array($zoneId, $selectedClinics) ? 'selected' : ''; // Check if zoneId matches any selected clinic ID
                                        
                                                echo "<option value='$zoneId' $selected>$zoneName</option>";
                                            }
                                        } else {
                                            echo '<option value="" disabled selected>No clinic available</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-4" style="">
                                    <!--<button type="button" class="btn btn-info " onclick="editDoctor()" id="addButton">Edit</button> -->

                                    <button type="button" onclick="viewImage(<?php echo $row1['id']; ?>)"
                                        class="btn btn-info">View
                                        Image</button>
                                </div>
                            </div>


                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="imageModal" aria-hidden="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <!--	<div class="modal-header">
                            <h5 class="modal-title">Delete</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>-->
                    <div class="modal-body">
                        <div class="form-content p-2">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <?php
        include('../footer.php');
        ?>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

        <script type="text/javascript">

            // $.ajax({
            //     url: 'inc/fetchClinic.php',
            //     method: 'GET',
            //     dataType: 'json',
            //     success: function (data) {
            //       const selectElement = $('#clinic');

            //       // Populate the dropdown with options from the server
            //       data.forEach(doctor => {
            //         const option = $('<option>').val(doctor.id).text(doctor.name);
            //         selectElement.append(option);
            //       });
            //     },
            //     error: function (error) {
            //       toastr.error('Error fetching product options:', error);
            //     }
            //   });

            $(document).ready(function () {
                $('#clinic').select2({
                    placeholder: "Select clinic",
                    allowClear: true
                });
            });


            function editDoctor() {
                const fields = [
                    { id: '#name', name: 'Name' },
                    { id: '#regId', name: 'Registration Id' },
                    { id: '#mobile', name: 'Mobile' },
                    { id: '#email', name: 'Email' },
                    { id: '#username', name: 'Username' },
                    { id: '#address', name: 'Address' }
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
                    url: "inc/edit.php",
                    dataType: "json",
                    data: {
                        id: $("#id").val(),
                        name: $("#name").val(),
                        email: $("#email").val(),
                        address: $("#address").val(),
                        mobile: $("#mobile").val(),
                        regId: $("#regId").val(),
                        username: $("#username").val(),
                    },
                    beforeSend: function () {
                        $("#addButton").addClass("loading");
                    },
                    success: function (response) {
                        if (response.status === "success") {
                            setTimeout(function () {
                                location.reload();
                            }, 1000);
                            toastr.success("Doctor edited successfully!");
                        } else {
                            toastr.error("Error: " + response.message, "Error");
                        }
                        $("#addButton").removeClass("loading");
                    },
                    error: function (xhr, status, error) {
                        toastr.error(error);
                    },
                    complete: function () {
                        $("#addbutton").val("Edit");
                    },
                });

            }

            function viewImage(id) {
                $.ajax({
                    type: "POST",
                    url: "inc/fetchImage.php",
                    data: { id: id },
                    success: function (response) {
                        //var res = JSON.parse(response);

                        $("#imageModal .content").html(response); // Ensure you're using res.data or the correct field
                        $("#imageModal").modal('show');



                    },
                    error: function () {
                        toastr.error('Error fetching invoice details:', error);
                    }
                });
            }

        </script>