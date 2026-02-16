<?php
session_start();
include ('../header.php');
include_once ("../config/config.php");
include_once ("../sessionValidation.php");
if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
    header("Location: ../dashboard-executive.php");
    exit();
}
$sql_qry = "select * from slot where id='" . $_GET['slotId'] . "'";
$res1 = $conn->query($sql_qry);
if ($res1->num_rows > 0) {
    $row1 = $res1->fetch_assoc();
}
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Bootstrap Toggle CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css"
    rel="stylesheet">
<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Edit Slot</h3>

                </div>
            </div>
        </div>
        <div class="card">

            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <form>
                        <input type="text" class="form-control" name="slotId" id="slotId"
                        value="<?php echo $row1['id']; ?>" hidden>
                            <div class="form-row">
                                <div class="col-md-4 mb-3">
                                    <label for="" id="toggleLabel"> Name</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="name" id="name" value="<?php echo $row1['name']; ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="" id="">Quantity</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="quantity" id="quantity" placeholder=""
                                    value="<?php echo $row1['quantity']; ?>">
                                </div>

                                <div class="col-md-4">
                                    <label for="" id="">Price</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="price" id="price" placeholder=""
                                    value="<?php echo $row1['price']; ?>">
                                </div>


                            </div>
                            <div class="form-row">
                                <div class="col-md-4 mb-3">
                                    <label for="" id="">Duration</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="duration" id="duration" placeholder=""
                                    value="<?php echo $row1['duration']; ?>">
                                </div>

                                


                            </div>

                            <div class="" style="">
                                <button class="btn btn-primary" type="button" onclick="editSlot()"
                                    id="addButton">Edit</button>
                            </div>


                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
        include ('../footer.php');
        ?>
        <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            $(document).ready(function () {
                $('#status').bootstrapToggle();
            });

            function editSlot() {
                const fields = [
                    { id: '#name', name: 'Name' },
                    { id: '#quantity', name: 'Quantity' },
                    { id: '#price', name: 'Price' },
                    { id: '#duration', name: 'Duration' },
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
                        id: $("#slotId").val(),
                        name: $("#name").val(),
                        quantity: $("#quantity").val(),
                        duration: $("#duration").val(),
                        price: $("#price").val(),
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
                                text: 'Slot updated successfully!',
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