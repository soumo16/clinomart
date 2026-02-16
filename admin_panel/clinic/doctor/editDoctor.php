<?php
session_start();
include ('../header.php');
include_once ("../../config/config.php");
include_once ("../sessionValidation.php");
if (isset($_SESSION["clinic_usertype"]) && $_SESSION["clinic_usertype"] != "clinic") {
    header("Location: ../dashboard-clinic.php");
    exit();
}
$sql_qry = "select * from doctor where id='" . $_GET['doctorId'] . "'";
$res1 = $conn->query($sql_qry);
if ($res1->num_rows > 0) {
    $row1 = $res1->fetch_assoc();
}
?>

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
                        <form>
                            <input type="text" class="form-control" name="id" id="id" value="<?php echo $row1['id']; ?>"
                                hidden>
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
                                <div class="col-md-4 mb-3">
                                    <label for="" id="">Contact Number</label>
                                    <input type="text" class="form-control" name="mobile" id="mobile" placeholder=""
                                        value="<?php echo $row1['mobile']; ?>">
                                </div>
                            </div>
                            <div class="form-row">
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
                                <div class="col-md-4 mb-3">
                                <label for="address">Address</label>
                                <input type="text" class="form-control" name="address" id="address" placeholder="" value="<?php echo $row1['address']; ?>">
                                </div>
                            </div>
                            
                            <button class="btn btn-primary" type="button" onclick="editDoctor()" id="addButton">Edit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <?php
        include ('../footer.php');
        ?>

        <script type="text/javascript">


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

        </script>