<?php
session_start();
include ('../header.php');
include_once ("../config/config.php");
//include_once("config/config.php");
include_once ("../sessionValidation.php");
if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
  // Redirect the user to the dashboard or another appropriate page
  header("Location: ../dashboard.php");
  exit();
}

$sql_qry = "select * from users where sl_no='" . $_GET['userId'] . "'";
$res1 = $conn->query($sql_qry);
if ($res1->num_rows > 0) {
  $row1 = $res1->fetch_assoc();

  // Assign user details to variables
  $name = $row1['name'];
  $email = $row1['email'];
  $mobile = $row1['mobile'];
  $address = $row1['address'];
  $username = $row1['username'];
  $useraccess = $row1['usertype'];
  $useraccess = $row1['useraccess'];







} else {
  // Handle the case where the user is not found
  // Redirect, display an error, or perform other actions as needed
  exit('User not found');
}

?>
<div class="page-wrapper">

  <div class="content container-fluid">
    <!-- Page Header -->
    <div class="page-header">
      <div class="row">
        <div class="col">
          <h3 class="page-title">Edit User</h3>

        </div>
      </div>
    </div>
    <div class="card">

      <div class="card-body">
        <div class="row">
          <div class="col-sm">
            <form id="">
              <input type="hidden" value="<?php echo $row1['sl_no']; ?>" name="userId" id="userId">
              <div class="form-row">

                <div class="col-md-4 mb-4">
                  <label>Full Name</label>
                  <input type="text" class="form-control" name="name" id="name" placeholder="Enter full name"
                    value="<?php echo $name; ?>">
                </div>
                <div class="col-md-4 mb-4">
                  <label>Email</label>
                  <input type="email" class="form-control" name="email" id="email" placeholder="Enter email"
                    value="<?php echo $email; ?>">
                </div>
                <div class="col-md-4 mb-4">
                  <label>Mobile Number</label>
                  <input type="tel" class="form-control" name="mobile" id="mobile" placeholder="Enter number"
                    value="<?php echo $mobile; ?>">
                </div>


              </div>
              <div class="form-row">


                <div class="col-md-4">
                  <label>Address</label>
                  <input type="text" class="form-control" name="address" id="address" placeholder="Enter address"
                    value="<?php echo $address; ?>">
                </div>
                <div class="col-md-4">
                  <label>Username</label>
                  <input type="text" class="form-control" name="username" id="username" placeholder="Enter username"
                    value="<?php echo $username; ?>">
                </div>

                <div class="col-md-4 mb-4">
                  <label>User</label>
                  <select name="usertype" class="form-control" id="useraccess" value="<?php echo $useraccess; ?>">
                    <option value="yes" <?php echo ($useraccess === 'yes') ? 'selected' : ''; ?>>Yes</option>
                    <option value="no" <?php echo ($useraccess === 'no') ? 'selected' : ''; ?>>No</option>
                  </select>
                </div>

              </div>


              <button type="button" class="btn btn-info mt-2" onclick="editUser()">Edit</button>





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


  function editUser() {
    const fields = [
      { id: '#name', name: 'Name' },
      { id: '#email', name: 'Email' },
      { id: '#mobile', name: 'Mobile' },
      { id: '#address', name: 'Address' },
      { id: '#username', name: 'First Name' },
      { id: '#useraccess', name: 'User access' },
    ];
    let allFieldsFilled = true;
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
        userId: $('#userId').val(),
        name: $("#name").val(),
        email: $("#email").val(),
        mobile: $("#mobile").val(),
        address: $("#address").val(),
        username: $("#username").val(),
        useraccess: $("#useraccess").val(),
      },
      beforeSend: function () {
        $("#edituser").val("Processing...");
        $("#edituser").attr("disabled", true);

        // Clear existing content before appending the spinner
        $("#edituser").html("");

        var spinnerHtml = '<div class="spinner-border text-info" role="status"><span class="sr-only">Loading...</span></div>';
        $("#edituser").append(spinnerHtml);
      },
      success: function (response) {
        if (response.status === "success") {
          setTimeout(function () {
            location.reload();
          }, 1000);
          window.location.href = 'userDetails.php';
          toastr.success("User updated successfully!", "Success");
        } else {
          toastr.error("Error: " + response.message, "Error");
        }
      },
      error: function (xhr, status, error) {
        // Handle error, e.g., show an error message
        console.log(error); // Log the error for debugging
      },
      complete: function () {
        // This function will be called regardless of success or error
        $("#edituser").val("Update User");
        $("#edituser").removeAttr("disabled");
        $("#edituser").find(".spinner-border").remove();
      },
    });
  }


</script>