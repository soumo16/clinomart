<?php
session_start();
include ('../header.php');
include_once ("../config/config.php");
include_once ("../sessionValidation.php");
if (isset($_SESSION["inv_usertype"]) && $_SESSION["inv_usertype"] != "admin") {
    header("Location: ../dashboard-executive.php");
    exit();
}
$sql_qry = "select * from executive_table where id='" . $_GET['executiveId'] . "'";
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
                    <h3 class="page-title">Edit Executive</h3>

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
                                <div class="col-md-4 mb-4">
                                    <label for="" id="toggleLabel">Executive Name</label>
                                    <input type="text" class="form-control" name="name" id="name"
                                        value="<?php echo $row1['name']; ?>">
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="" id="">Executive Id</label>
                                    <input type="text" class="form-control" readonly name="executiveId" id="executiveId"
                                        placeholder="" value="<?php echo $row1['executiveId']; ?>">
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="" id="">Aadhar</label>
                                    <input type="text" class="form-control" name="aadhar" id="aadhar" placeholder=""
                                        value="<?php echo $row1['aadhar']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="" id="">Contact Number</label>
                                    <input type="text" class="form-control" name="mobile" id="mobile"
                                        placeholder="Contact" value="<?php echo $row1['mobile']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="" id="">Username</label>
                                    <input type="text" class="form-control" name="username" id="username" placeholder=""
                                        readonly value="<?php echo $row1['username']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label for="" id="toggleLabel">Contact Email</label>
                                    <input type="text" class="form-control" name="email" id="email" placeholder="Email"
                                        value="<?php echo $row1['email']; ?>">
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="address">Address</label>
                                    <input type="text" class="form-control" name="address" id="address"
                                        placeholder="Address" value="<?php echo $row1['address']; ?>">

                                </div>
                            </div>

                            <button type="button" class="btn btn-info" onclick="editExecutive()" id="addButton"><i
                                    class="check icon"></i>Edit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include ('../footer.php');
?>
<script type="text/javascript">


    function editExecutive() {
        const fields = [
            { id: '#name', name: 'Name' },
            { id: '#executiveId', name: 'Executive Id' },
            { id: '#aadhar', name: 'Aadhar' },
            { id: '#mobile', name: 'Mobile' },
            { id: '#email', name: 'Email' },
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
                executiveId: $("#executiveId").val(),
                email: $("#email").val(),
                address: $("#address").val(),
                mobile: $("#mobile").val(),
                aadhar: $("#aadhar").val(),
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
                    toastr.success("Executive edited successfully!");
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