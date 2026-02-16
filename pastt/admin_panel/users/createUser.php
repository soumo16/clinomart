<?php
session_start();
include ('../header.php');
include_once ("../config/config.php");
include_once ("../sessionValidation.php");
if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
  // Redirect the user to the dashboard or another appropriate page
  header("Location: ../dashboard.php");
  exit();
}
?>

<div class="page-wrapper">

  <div class="content container-fluid">
    <!-- Page Header -->
    <div class="page-header">
      <div class="row">
        <div class="col">
          <h3 class="page-title">Add User</h3>

        </div>
      </div>
    </div>
    <div class="card">

      <div class="card-body">
        <div class="row">
          <div class="col-sm">
            <form id="">

              <div class="form-row">

                <div class="col-md-4 mb-4">
                  <label>Full Name</label>
                  <input type="text" class="form-control" name="name" id="name" placeholder="Enter full name">
                </div>
                <div class="col-md-4 mb-4">
                  <label>Email</label>
                  <input type="email" class="form-control" name="email" id="email" placeholder="Enter email">
                </div>
                <div class="col-md-4 mb-4">
                  <label>Mobile Number</label>
                  <input type="tel" class="form-control" name="mobile" id="mobile" placeholder="Enter number">
                </div>


              </div>
              <div class="form-row">


                <div class="col-md-3 mb-4">
                  <label>Address</label>
                  <input type="text" class="form-control" name="address" id="address" placeholder="Enter address">
                </div>

                <div class="col-md-3 mb-4">
                  <label>Username</label>
                  <input type="text" class="form-control" name="username" id="username" placeholder="Enter username">
                </div>
                <div class="col-md-3 mb-4">
                  <label>Password</label>
                  <input type="password" class="form-control" name="password" id="password"
                    placeholder="Enter password">
                </div>
                <div class="col-md-3 mb-4">
                  <label>Usertype</label>
                  <select name="usertype" class="form-control" id="usertype">
                    <option value="" selected>Select</option>
                    <option value="admin">Admin</option>
                    <option value="executive">Executive</option>
                    <option value="cc">Customer Care / CC</option>
                  </select>
                </div>
              </div>
              <div class="form-row d-none">

                
                <div class="col-md-4 mb-4 ">
                  <label>User</label>
                  <select name="usertype" class="form-control" id="useraccess">
                    <option value="" selected>Select access</option>
                    <option value="yes">Yes</option>
                    <option value="no" selected>No</option>
                  </select>
                </div>

              </div>

              <button type="button" class="btn btn-info my-2" onclick="addUser()">Submit</button>




              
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
<script>
  $(document).ready(function () {
    toastr.options = {
      "closeButton": true,
      "debug": false,
      "newestOnTop": false,
      "progressBar": true,
      "positionClass": "toast-bottom-right",
      "preventDuplicates": true,
      "onclick": null,
      "showDuration": "300",
      "hideDuration": "1000",
      "timeOut": "5000",
      "extendedTimeOut": "1000",
      "showEasing": "swing",
      "hideEasing": "linear",
      "showMethod": "fadeIn", // You can customize this based on your preference
      "hideMethod": "fadeOut"  // You can customize this based on your preference
    };
  });

  function addUser() {
    // Define the fields and their corresponding error messages
    const fields = [
      { id: '#name', name: 'Name' },
      { id: '#email', name: 'Email' },
      { id: '#mobile', name: 'Mobile' },
      { id: '#address', name: 'Address' },
      { id: '#username', name: 'First Name' },
      { id: '#password', name: 'Password' },
      { id: '#usertype', name: 'Usertype' },
      { id: '#useraccess', name: 'User access' },
    ];

    // Flag to check if all fields are filled
    let allFieldsFilled = true;

    // Iterate over each field
    fields.forEach(field => {
      const value = $(field.id).val().trim();

      if (value.length === 0 || value === '0') {
        toastr.error(`${field.name} is required`);
        allFieldsFilled = false;
      }
    });

    // If any field is missing, stop the process
    if (!allFieldsFilled) {
      return;
    }

    // Continue with AJAX request
    $.ajax({
      type: "POST",
      url: "inc/create.php",
      dataType: "json",
      data: {
        name: $("#name").val(),
        email: $("#email").val(),
        mobile: $("#mobile").val(),
        address: $("#address").val(),
        username: $("#username").val(),
        password: $("#password").val(),
        usertype: $("#usertype").val(),
        useraccess: $("#useraccess").val(),
      },
      beforeSend: function () {
        $("#adduser").val("Processing...");
        $("#adduser").attr("disabled", true);

        var spinnerHtml = '<div class="spinner-border text-info" role="status"><span class="sr-only">Loading...</span></div>';
        $("#adduser").append(spinnerHtml);
      },
      success: function (response) {
        if (response.status === "success") {
          setTimeout(function () {
            location.reload();
          }, 1000);
          toastr.success("User created successfully!", "Success");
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
        $("#adduser").val("Submit");
        $("#adduser").removeAttr("disabled");
        $("#adduser").find(".spinner-border").remove();

        // Restore the button state
        $("#adduser").val("Submit");
        $("#adduser").removeAttr("disabled");
      },
    });
  }
</script>