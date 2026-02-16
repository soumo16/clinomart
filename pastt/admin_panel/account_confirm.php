<?php
include_once("config/config.php");

// Fetch the ID from the URL
$id = $conn->real_escape_string($_GET['id']);

// Query to get the doctor details based on the ID
$sql_qry = "SELECT * FROM doctor WHERE regId = '$id' AND status = 'pending'";
$result = $conn->query($sql_qry);

if ($result->num_rows > 0) {
    // Fetch the data
    $doctor = $result->fetch_assoc();
    $email = $doctor['email'];
    $photo = $doctor['image']; // Assuming photo URL/path is stored in this column
    $name = $doctor['name'];
    $address = $doctor['address'];
    $mobile = $doctor['mobile'];
    $regId = $doctor['regId'];
    $qualification = $doctor['qualification'];
    $specialization = $doctor['speciality'];
} else {
    $email = '';
    $photo = '';
    $name = '';
    $address = '';
    $mobile = '';
    $regId = '';
    echo "<script>window.location.href = '$base_url/clinic/signin-clinic.php';</script>";
}
?>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Doctor Approval - Clinomart</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="assets/css/font-awesome.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!--[if lt IE 9]>
            <script src="assets/js/html5shiv.min.js"></script>
            <script src="assets/js/respond.min.js"></script>
        <![endif]-->
</head>

<body>

    <!-- Main Wrapper -->
    <div class="main-wrapper login-body">
        <div class="login-wrapper">
            <div class="container">
                <div class="loginbox">
                    <div class="login-left" style="background-color:none;">
                        <div class="photo-container">
                            <?php if ($photo): ?>
                                <img style="height: 200px;" src="./doctor/inc/<?php echo htmlspecialchars($photo); ?>" alt="Doctor Photo">
                            <?php else: ?>
                                <p>No photo available</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="login-right">
                        <div class="login-right-wrap">
                            <h1 class="text-left">Please check the details</h1>
                            <div class="details-container">
                                <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
                                <p><strong>Address:</strong> <?php echo htmlspecialchars($address); ?></p>
                                <p><strong>Mobile:</strong> <?php echo htmlspecialchars($mobile); ?></p>
                                <p><strong>Registration ID:</strong> <?php echo htmlspecialchars($regId); ?></p>
                                <p><strong>Qualification:</strong> <?php echo htmlspecialchars($qualification); ?></p>
                                <p><strong>Specialization:</strong> <?php echo htmlspecialchars($specialization); ?></p>

                            </div>

                            <!-- Form -->
                            <form action="https://dreamguys.co.in/demo/doccure/admin/index.html">

                                <div class="form-group">
                                    <input class="" type="text" name="id" id="id"
                                        value="<?php echo htmlspecialchars($id); ?>" hidden>

                                    <button type="button" onclick="confirmDoctor()" class="btn btn-success">Confirm</button>
                                    <button type="button" onclick="cancelDoctor()" class="btn btn-danger">Cancel</button>
                                </div>
                            </form>
                            <!-- /Form -->


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->

    <!-- jQuery -->
    <script src="assets/js/jquery-3.2.1.min.js"></script>

    <!-- Bootstrap Core JS -->
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>

</body>

<!-- Mirrored from dreamguys.co.in/demo/doccure/admin/login.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:46 GMT -->

</html>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function confirmDoctor() {
        var id = $('#id').val();
        var email = '<?= $email ?>';
        $.ajax({
            url: 'sendConfirmation.php', // Replace with your server-side script
            type: 'POST',
            data: {
                id: id,
                email: email
            },
            success: function(response) {
                var res = JSON.parse(response);
                if (res.status === "success") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Account created!',
                        showCancelButton: false,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // Redirect to the sign-in page after a short delay
                        setTimeout(function() {
                            window.location.href = '<?php echo $base_url; ?>' + 'clinic/signin-clinic.php';
                        }, 1000); // 1-second delay
                    });
                } else {
                    Swal.fire(
                        'Error!',
                        res.message,
                        'error'
                    );
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error. Please try again.',
                });
            }
        });
    }



    function cancelDoctor() {
        var id = $('#id').val();

        $.ajax({
            url: 'cancelConfirmation.php', // Replace with your server-side script
            type: 'POST',
            data: {
                id: id
            },
            success: function(response) {
                var res = JSON.parse(response);
                if (res.status === "success") {
                    Swal.fire(
                        'Application Cancelled!',
                    ).then(() => {
                        // Refresh the table on success
                        window.location.href = 'http://www.google.com';
                    });
                } else {
                    Swal.fire(
                        'Error!',
                        res.message,
                        'error'
                    );
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error. Please try again.',
                });
            }
        });
    }
</script>