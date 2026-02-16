<?php
session_start();
include ('../header.php');
include_once ("../config/config.php");
include_once ("../sessionValidation.php");
if (isset($_SESSION["inv_usertype"]) && $_SESSION["inv_usertype"] != "admin") {
    // Redirect the user to the dashboard or another appropriate page
    echo "Redirecting to dashboard...";
    header("Location: ../dashboard.php");
    exit();
}
$sql_qry = "SELECT * FROM content WHERE sl_no = '1'";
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
                    <h3 class="page-title">Company Details</h3>

                </div>
            </div>
        </div>
        <div class="card">

            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <form id="companyDetails">
                            <input type="hidden" value="<?php echo $row1['sl_no']; ?>" name="companyId" id="companyId">
                            <div class="form-row">
                                <div class="col-md-4 mb-4">
                                    <label>Company name</label>
                                    <input type="text" class="form-control" placeholder="Company Name"
                                        name="companyName" id="companyName" value="<?php echo $row1['companyName']; ?>">
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label>Company email</label>
                                    <input type="email" class="form-control" placeholder="Company email"
                                        name="companyEmail" id="companyEmail"
                                        value="<?php echo $row1['companyEmail']; ?>">
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label>Company mobile</label>
                                    <input type="tel" class="form-control" placeholder="Company mobile"
                                        name="companyMobileNo" id="companyMobileNo"
                                        value="<?php echo $row1['companyMobileNo']; ?>">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-md-4">
                                    <label>Company Gst</label>
                                    <input type="text" class="form-control" placeholder="Company Gst" name="companyGst"
                                        id="companyGst" value="<?php echo $row1['companyGst']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label>Company Link</label>
                                    <input type="text" class="form-control" placeholder="Company Link"
                                        name="companyLink" id="companyLink" value="<?php echo $row1['companyLink']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label>Company Invoice Number</label>
                                    <input type="text" class="form-control" placeholder="Company invoice number"
                                        name="companyInvoiceNo" id="companyInvoiceNo"
                                        value="<?php echo $row1['companyInvoiceNo']; ?>">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-md-4">
                                    <label>Bank Name</label>
                                    <input type="text" class="form-control" placeholder="" name="bankName" id="bankName"
                                        value="<?php echo $row1['bankName']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label>IFSC</label>
                                    <input type="text" class="form-control" placeholder="IFSC" name="ifsc" id="ifsc"
                                        value="<?php echo $row1['ifsc']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label>Account Number</label>
                                    <input type="text" class="form-control" placeholder="Account number"
                                        name="accountNumber" id="accountNo"
                                        value="<?php echo $row1['accountNumber']; ?>">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-md-4">
                                    <label>Company Address</label>
                                    <input type="text" class="form-control" placeholder="Company Address"
                                        name="companyAddress" id="companyAddress"
                                        value="<?php echo $row1['companyAddress']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label>Current Year</label>
                                    <input type="text" class="form-control" placeholder="Current Year"
                                        name="currentYear" id="currentYear" value="<?php echo $row1['currentYear']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label>Company Logo</label>
                                    <input type="file" class="form-control" placeholder="" name="companylogo"
                                        id="companylogo" value="">
                                    <img src="./inc/<?php echo $row1['companyLogo']; ?>" alt="" height="100px"
                                        width="100px">
                                </div>
                            </div>

                            <button class="btn btn-info" type="button" value="submit" onclick="editDetails()">Edit Details</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ui modal" id="otpModal">
    <i class="close icon"></i>
    <div class="header">
        OTP Verification
    </div>
    <div class="content">
        <p>Please enter the OTP sent to your company email:</p>
        <div class="ui input">
            <input type="text" placeholder="Enter OTP" id="otpInput">
        </div>
    </div>
    <div class="actions">
        <div class="ui deny button">
            Cancel
        </div>
        <div class="ui positive right labeled icon button" onclick="editDetails()">
            Verify
            <i class="checkmark icon"></i>
        </div>
    </div>
</div>

<?php
include ('../footer.php');
?>

<script type="text/javascript">


    function openOtpModal() {
        // Call function to send OTP to the company email
        sendOtpToEmail();

        // Open the Semantic UI modal
        $('#otpModal').modal('show');
    }

    function sendOtpToEmail() {
        // AJAX to send OTP to the company email
        $.ajax({
            type: "POST",
            url: "inc/otp_send.php", // Adjust the URL accordingly
            success: function (response) {
                // Handle success, e.g., show a success message
                console.log("OTP sent successfully");
            },
            error: function (xhr, status, error) {
                // Handle error, e.g., show an error message
                console.log("Error sending OTP: " + error);
            }
        });
    }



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

    function editDetails() {
        const formData = new FormData($("#companyDetails")[0]);

        $.ajax({
            type: "POST",
            url: "inc/editCompanyDetails.php",
            dataType: "json",
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function () {
                $("#editproducts").val("Processing...");
                $("#editproducts").attr("disabled", true);

                // Clear existing content before appending the spinner
                $("#editproducts").html("");

                var spinnerHtml = '<div class="spinner-border text-info" role="status"><span class="sr-only">Loading...</span></div>';
                $("#editproducts").append(spinnerHtml);
            },
            success: function (response) {
                if (response.status === "success") {
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                    toastr.success("Record updated successfully!");
                    // Reload the page or perform any other action
                } else {
                    alert("Error: " + response.message);
                }
            },
            error: function (xhr, status, error) {
                // Handle error, e.g., show an error message
                console.log(error); // Log the error for debugging
            },
            complete: function () {
                // This function will be called regardless of success or error
                $("#editproducts").val("Update Product");
                $("#editproducts").removeAttr("disabled");
                $("#editproducts").find(".spinner-border").remove();
            },
        });
    }


    function verifyOtp() {
        var otp = $("#otpInput").val();
        $.ajax({
            type: "POST",
            url: "otp_verify.php",
            data: { otp: otp },
            success: function (response) {
                var data = JSON.parse(response);
                if (data.status === "success") {
                    $("#updateButton").removeAttr("disabled");
                } else {
                    alert("Incorrect OTP");
                }
            }
        });
    }


</script>