<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
$access = $_SESSION["inv_useraccess"];
?>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<div class="page-wrapper">

  <div class="content container-fluid">
    <!-- Page Header -->
    <div class="page-header">
      <div class="row">
        <div class="col">
          <h3 class="page-title">View Users</h3>

        </div>
      </div>
    </div>
    <!-- /Page Header -->

    <div class="row">
      <div class="col-sm-12">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table " id="dataTable">
                <thead class="">
                  <tr>
                    <th>Id</th>
                    <th>Full name</th>
                    <th>Username</th>
                    <th>Status</th>
                    <?php if ($access != "no") { ?>
                      <th class="center aligned">Actions</th>
                    <?php } ?>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $ik = 0;
                  $query = "SELECT * FROM users ORDER BY sl_no ASC";
                  $sqlquery = $conn->query($query);
                  if ($sqlquery->num_rows > 0) {
                    while ($row = $sqlquery->fetch_assoc()) {
                      $ik++;
                  ?>
                      <tr>
                        <td class="">
                          <?php echo $ik; ?>
                        </td>
                        <td class="">
                          <?php echo htmlspecialchars($row['name']); ?>
                        </td>
                        <td class="">
                          <?php echo htmlspecialchars($row['username']); ?>
                        </td>
                        <td class="">
                          <?php echo htmlspecialchars($row['status']); ?>
                        </td>
                        <?php if ($access != "no") { ?>
                          <td class="">
                            <a href="userEdit.php?userId=<?php echo $row['sl_no']; ?>" class="btn btn-sm btn-success" title="Edit">
                              <i class="fa fa-edit"></i>
                            </a>
                            <a href="#" onclick="changePasswordModal(<?php echo $row['sl_no']; ?>)" class="btn btn-sm btn-info" title="Change Password">
                              <i class="fa fa-key"></i>
                            </a>
                            <a href="#" data-toggle="modal" data-target="#confirmationModal" onclick="deleteUser(<?php echo $row['sl_no']; ?>)" class="btn btn-sm btn-danger" title="Delete">
                              <i class="fa fa-trash"></i>
                            </a>
                          </td>
                        <?php } ?>
                      </tr>
                  <?php
                    }
                  }
                  ?>
                </tbody>
              </table>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>



  <!-- <div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Confirm Deletion</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Are you sure you want to delete this unit?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" onclick="otpSend()">Yes</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
        </div>
      </div>
    </div>
  </div> -->

  <div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Change Password</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form class="ui form row">
            <div class="col-md-6">
              <label>New Password</label>
              <input type="password" class="form-control" name="newPassword" id="newPassword">
            </div>
            <div class="col-md-6">
              <label>Confirm Password</label>
              <input type="password" class="form-control" name="confirmPassword" id="confirmPassword">
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" onclick="changePassword()">Change Password</button>
          <button type="button" class="btn btn-danger" onclick="closeChangePasswordModal()"
            data-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
  <?php
  include('../footer.php');
  ?>
  <script type="text/javascript" charset="utf8"
    src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    $(document).ready(function() {
      $('#dataTable').DataTable();
    });





    // function confirmDelete(userId) {
    //   $("#confirmationModal").data('userId', userId);
    //   $.fn.modal.Constructor.prototype._enforceFocus = function() {};

    //   $("#confirmationModal").modal('show');
    // }

    function otpSend() {

      Swal.fire({
        title: "Sending OTP",
        text: "Please wait...",
        allowOutsideClick: false,
        onBeforeOpen: () => {
          Swal.showLoading();
        },
      });
      //var stockId = $("#confirmationModal").data('crateStockId');
      $.ajax({
        type: "POST",
        url: "inc/otpSend.php",
        beforeSend: function() {
          $("#otpButton").addClass("loading");
        },
        success: function(response) {
          Swal.close();
          $("#otpButton").removeClass("loading");
          toastr.success("OTP sent successfully");
          response = JSON.parse(response);
          var returnedOtp = response.otp;

          Swal.fire({
            title: 'Enter OTP',
            input: 'text',
            showCancelButton: true,
            confirmButtonText: 'Submit',
            cancelButtonText: 'Cancel',
            inputValidator: (value) => {
              if (!value) {
                return 'You need to enter the OTP!';
              }
            }
          }).then((result) => {
            if (result.isConfirmed) {
              var enteredOTP = result.value;
              if (enteredOTP == returnedOtp) {
                deleteUser();
              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Incorrect OTP',
                  text: 'Please try again with the correct OTP.',
                  confirmButtonText: 'OK',
                });
              }
            }
          });
        },
        error: function(xhr, status, error) {
          Swal.close();
          toastr.error("Error sending OTP: " + error);
        }
      });
    }

    function deleteUser(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            // Proceed with deletion
            var userId = id;
            $.ajax({
                type: "POST",
                url: "inc/delete.php",
                data: { userId: userId },
                success: function(response) {
                    if (response.status === "success") {
                        setTimeout(function() {
                            location.reload();
                        }, 400);
                        toastr.success("Record deleted successfully!", "Success");
                    } else {
                        toastr.error("Error: " + response.message, "Error");
                    }
                },
                error: function() {
                    toastr.error("Error deleting user");
                }
            });
        } else {
            toastr.info("Deletion cancelled");
        }
    });
}


    function closeModal() {
      $("#confirmationModal").modal('hide');
    }

    //password 

    function changePasswordModal(userId) {
      // Set the user ID to a data attribute in the modal
      $("#changePasswordModal").data('userId', userId);

      // Show the password change modal
      $("#changePasswordModal").modal('show');
    }

    function closeChangePasswordModal() {
      // Close the password change modal
      $("#changePasswordModal").modal('hide');
    }

    function changePassword() {
    var userId = $("#changePasswordModal").data('userId');
    var newPassword = $("#newPassword").val().trim();
    var confirmPassword = $("#confirmPassword").val().trim();

    // Validate that both fields are not empty
    if (newPassword === "" || confirmPassword === "") {
        toastr.error("Both password fields are required", "Error");
        return;
    }

    // Check if new and confirm passwords match
    if (newPassword !== confirmPassword) {
        toastr.error("New and confirm passwords do not match", "Error");
        return;
    }

    // Proceed with AJAX if validation passes
    $.ajax({
        type: "POST",
        url: "inc/changePassword.php",
        data: {
            userId: userId,
            newPassword: newPassword
        },
        success: function(response) {
            var jsonData = JSON.parse(response);
            if (jsonData.status === "success") {
                toastr.success("Password changed successfully!");
                setTimeout(function() {
                    location.reload(); // Reload page after success
                }, 400);
            } else {
                toastr.error("Error: " + jsonData.message, "Error");
            }
        },
        error: function() {
            toastr.error("Error changing password");
        }
    });

    closeChangePasswordModal();
}

    function exportToCSV() {
      // Get the table element with the ID 'dataTable'
      var table = document.querySelector('#dataTable');

      // Collect the data from the table
      var data = [];

      // Extract header (thead) text
      var headers = Array.from(table.querySelectorAll('thead th')).map(cell => cell.innerText.trim());
      data.push(headers);

      // Extract rows (tbody) text
      var rows = Array.from(table.querySelectorAll('tbody tr'));
      rows.forEach(row => {
        var rowData = Array.from(row.cells).map(cell => cell.innerText.trim());
        data.push(rowData);
      });

      // Convert the data to CSV format
      var csvContent = data.map(row => row.join(',')).join('\n');

      // Convert the content to a blob
      var blob = new Blob([csvContent], {
        type: 'text/csv;charset=utf-8'
      });

      // Create a download link and trigger a click to download the CSV file
      var link = document.createElement('a');
      link.href = window.URL.createObjectURL(blob);
      link.download = 'exported_data.csv';
      link.click();
    }
  </script>