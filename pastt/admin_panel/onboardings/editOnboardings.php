<?php
session_start();
include ('../header.php');
include_once ("../config/config.php");
include_once ("../sessionValidation.php");
if (isset($_SESSION["inv_usertype"]) && $_SESSION["inv_usertype"] != "admin") {
    header("Location: ../dashboard-executive.php");
    exit();
}
$sql_qry = "select * from onboardings where id='" . $_GET['boardingId'] . "'";
$res1 = $conn->query($sql_qry);

if ($res1->num_rows > 0) {
    $row1 = $res1->fetch_assoc();
}
?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css"
    rel="stylesheet">
    <div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Edit Onboarding</h3>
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
                                    <?php
                                    if ($row1['boardType'] == 'clinic') {
                                        echo '<label for="" id="toggleLabel">Clinic Name</label>';
                                    } elseif ($row1['boardType'] == 'doctor') {
                                        echo '<label for="" id="toggleLabel">Doctor Name</label>';
                                    }
                                    ?>
                                    <input type="text" class="form-control" name="name" id="name"
                                        value="<?php echo htmlspecialchars($row1['name']); ?>">
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="" id="">Registration Id</label>
                                    <input type="text" class="form-control" name="regId" id="regId"
                                        placeholder="Registration" value="<?php echo $row1['registrationId']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="" id="">Contact Number</label>
                                    <input type="text" class="form-control" name="mobile" id="mobile"
                                        placeholder="Contact" value="<?php echo $row1['contact']; ?>">
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="col-md-4">
                                    <label for="" id="toggleLabel">Contact Email</label>
                                    <input type="text" class="form-control" name="email" id="email" placeholder="Email"
                                        value="<?php echo $row1['email']; ?>">
                                </div>

                                <div class="col-md-4">
                                    <label for="" id="toggleLabel">Document type</label><span style="color:red;">*</span>
                                    <select name="docType" class="form-control" id="docType">
                                        <option value="aadhar" <?php echo ($row1['documentType'] === 'aadhar') ? 'selected' : ''; ?>>Aadhar Card</option>
                                        <option value="voter" <?php echo ($row1['documentType'] === 'voter') ? 'selected' : ''; ?>>Voter Card</option>
                                        <option value="pan" <?php echo ($row1['documentType'] === 'pan') ? 'selected' : ''; ?>>Pan Card</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="" id="toggleLabel">Document Number</label>
                                    <input type="text" class="form-control" name="docNo" id="docNo"
                                        value="<?php echo $row1['docNo']; ?>">
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="col-md-4 mb-4">
                                    <label for="address">Address</label><span style="color:red;">*</span>
                                    <div class="col-md-10">
                                        <div class="input-group">
                                            <input class="form-control" type="text" name="address" id="address"
                                                value="<?php echo $row1['address']; ?>">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" type="button" id="getLocation">Get Location</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label for="count">Doctor Count</label>
                                    <input type="text" class="form-control" name="count" id="count"
                                        placeholder="Doctor Limit" value="<?php echo $row1['doctorCount']; ?>">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label for="liveConsult">Live Consult</label>
                                    <div class="ml-3">
                                        <?php
                                        $isChecked = $row1['liveConsult'] ? 'checked' : '';
                                        ?>
                                        <input type="checkbox" name="liveConsult" id="liveConsult" <?php echo $isChecked; ?>
                                            data-toggle="toggle" data-on="On" data-off="Off"
                                            value="<?php echo $row1['liveConsult']; ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-4 mb-4">
                                    <label for="category">Category</label><span style="color:red;">*</span>
                                    <select name="category" id="category" class="form-control">
                                        <option value="homeopathy" <?php echo ($row1['category'] === 'homeopathy') ? 'selected' : ''; ?>>Homeopathy</option>
                                        <option value="alapathy" <?php echo ($row1['category'] === 'alapathy') ? 'selected' : ''; ?>>Alapathy</option>
                                        <option value="ayurvedic" <?php echo ($row1['category'] === 'ayurvedic') ? 'selected' : ''; ?>>Ayurvedic</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                        
                        <button type="button" class="btn btn-primary" onclick="viewImage(<?php echo $row1['id']; ?>)">View Image</button>
                        <button type="button" class="btn btn-primary" onclick="viewDocument(<?php echo $row1['id']; ?>)">View Document</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Image Modal -->
        <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="content">
                            <!-- Image content here -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModal()" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Document Modal -->
        <div class="modal fade" id="documentModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="content">
                            <!-- Document content here -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModal()" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


    <?php
    include ('../footer.php');
    ?>
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

    <script type="text/javascript">

$(document).ready(function () {
        $('#liveConsult').bootstrapToggle();
    });

        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition, showError);
            } else {
                alert("Geolocation is not supported by this browser.");
            }
        }

        // Function to handle the successful retrieval of location
        function showPosition(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;

            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                .then(response => response.json())
                .then(data => {
                    if (data && data.address) {
                        const address = data.display_name;
                        document.getElementById('address').value = address;
                    } else {
                        alert("No results found");
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        // Function to handle geolocation errors
        function showError(error) {
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    alert("User denied the request for Geolocation.");
                    break;
                case error.POSITION_UNAVAILABLE:
                    alert("Location information is unavailable.");
                    break;
                case error.TIMEOUT:
                    alert("The request to get user location timed out.");
                    break;
                case error.UNKNOWN_ERROR:
                    alert("An unknown error occurred.");
                    break;
            }
        }

        // Add event listener to the button
        document.getElementById('getLocation').addEventListener('click', getLocation);

        function editOnboarding() {
            const fields = [
                { id: '#name', name: 'Name' },
                { id: '#address', name: 'Address' },
                { id: '#email', name: 'Email' },
                { id: '#mobile', name: 'Mobile' },
                { id: '#regId', name: 'Registration Id' },
                { id: '#count', name: 'Doctor Count' },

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
                    id: $("#boardingId").val(),
                    name: $("#name").val(),
                    regId: $("#regId").val(),
                    email: $("#email").val(),
                    address: $("#address").val(),
                    mobile: $("#mobile").val(),
                    count: $("#count").val(),
                },
                beforeSend: function () {
                    $("#addButton").addClass("loading");
                },
                success: function (response) {
                    if (response.status === "success") {
                        setTimeout(function () {
                            location.reload();
                        }, 1000);
                        toastr.success("Onboarding edited successfully!");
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
            //$("#imageModal").modal('show');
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

        function viewDocument(id) {
            //$("#imageModal").modal('show');
            $.ajax({
                type: "POST",
                url: "inc/fetchDocument.php",
                data: { id: id },
                success: function (response) {
                    $("#documentModal .content").html(response); // Ensure you're using res.data or the correct field
                    $("#documentModal").modal('show');
                },
                error: function () {
                    toastr.error('Error fetching invoice details:', error);
                }
            });
        }
    </script>