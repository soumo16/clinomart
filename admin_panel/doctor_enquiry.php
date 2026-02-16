<?php
// $base_url = ($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://' . $_SERVER['HTTP_HOST'];

include_once("config/config.php");
$rowcontent = $conn->query("select * from content where sl_no='1'")->fetch_assoc();
if (isset($_GET['doc'])) {
    // Retrieve the encrypted ID from the URL
    $encryptedId = $_GET['doc'];

    // Decode it back
    $decodedId = base64_decode(urldecode($encryptedId));

    // Database query without prepared statements
    $query = "SELECT * FROM doctors WHERE id = '$decodedId'";

    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $doctor = $result->fetch_assoc();
        $name = "Dr. " . $doctor['firstName'] . $doctor['lastName'];
        $status = $doctor['status'];
    } else {
        $status = 'invalid'; // No matching record found
    }
} else {
    $status = 'invalid'; // No ID provided
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title><?php echo $rowcontent['companyName']; ?> - Dashboard</title>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="https://clinomart.sftslnspanel.com/clinic/logo.png">

    <!-- Bootstrap CSS -->

    <!-- Fontawesome CSS -->

    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/font-awesome.min.css">

    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/feathericon.min.css">

    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/morris/morris.css">
    <!-- Select2 CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/select2/css/select2.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
        href="<?php echo $base_url; ?>assets/plugins/bootstrap-tagsinput/css/bootstrap-tagsinput.css">

    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/dropzone/dropzone.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style2.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/plugins/datatables/datatables.min.css">
    <!-- toastr -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>toastr/toastr.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/themes/base/jquery-ui.css"
        type="text/css" media="all" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">


    <!--[if lt IE 9]>
            <script src="assets/js/html5shiv.min.js"></script>
            <script src="assets/js/respond.min.js"></script>
        <![endif]-->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>
<style>
    .header .header-left .logo img {
        max-height: 55px !important;
        width: 160px;
    }
</style>

<body>

    <?php if ($status === 'forwarded') { ?>
        <style>
            .enquiry-wrapper {
                min-height: 70vh;
                background: linear-gradient(135deg, #f4f7fb, #eef2f7);
                padding: 40px 15px;
            }

            .enquiry-card {
                border-radius: 14px;
                border: none;
                overflow: hidden;
            }

            .enquiry-header {
                background: linear-gradient(90deg, #007bff, #0056b3);
                color: #fff;
                text-align: center;
                padding: 25px 20px;
            }

            .enquiry-header img {
                max-height: 55px;
                margin-bottom: 10px;
                background: #fff;
                padding: 6px 10px;
                border-radius: 8px;
            }

            .enquiry-header h5 {
                font-weight: 600;
                margin-bottom: 5px;
            }

            .enquiry-header small {
                opacity: 0.9;
            }

            .enquiry-card .card-body {
                padding: 30px;
            }

            .enquiry-card label {
                font-weight: 600;
                font-size: 14px;
            }

            .enquiry-card .form-control {
                border-radius: 8px;
                height: 45px;
            }

            .enquiry-card textarea.form-control {
                height: auto;
                resize: none;
            }

            .btn-send {
                border-radius: 30px;
                font-weight: 600;
                padding: 12px;
                transition: all 0.3s ease;
            }

            .btn-send:hover {
                transform: translateY(-1px);
                box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
            }
        </style>

        <div class="enquiry-wrapper">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-6 col-lg-5">

                        <div class="card enquiry-card shadow">
                            <div class="enquiry-header">
                                <!-- Logo using favicon -->
                                <img src="https://clinomart.com/clinic/logo.png" alt="Clinic Logo">
                                <h5>Contact <?php echo htmlspecialchars($name); ?></h5>
                                <small>We’ll get back to you shortly</small>
                            </div>

                            <div class="card-body">
                                <form id="docEnquiryForm">
                                    <input type="hidden" name="doctor_id" value="<?php echo (int)$decodedId; ?>">

                                    <div class="form-group">
                                        <label for="enquiry_date">Preferred Date</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="enquiry_date"
                                            name="enquiry_date"
                                            placeholder="Select a date"
                                            required
                                            readonly>
                                    </div>



                                    <div class="form-group">
                                        <label for="message">Message</label>
                                        <textarea class="form-control" id="message" name="message" rows="4"
                                            placeholder="Describe your concern briefly..." required></textarea>
                                    </div>

                                    <button type="button" class="btn btn-primary btn-block btn-send" onclick="submitDocEnquiry()">
                                        <i class="fas fa-paper-plane mr-1"></i> Send Enquiry
                                    </button>

                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    <?php } else { ?>

        <div class="container mt-5">
            <div class="alert alert-danger text-center shadow-sm">
                <strong>Oops!</strong> This doctor is currently unavailable or inactive.
            </div>
        </div>

    <?php } ?>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#enquiry_date", {
                dateFormat: "Y-m-d", // backend-friendly
                minDate: "today", // disable past dates
                disableMobile: true, // force flatpickr on mobile
                allowInput: false
            });
        });

        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-bottom-right",
            timeOut: "3000"
        };
    </script>



    <script>
        function submitDocEnquiry() {

            var form = $('#docEnquiryForm');

            var doctorId = form.find('input[name="doctor_id"]').val();
            var enquiryDate = form.find('#enquiry_date').val();
            var message = form.find('#message').val().trim();

            // Basic validation
            if (!doctorId) {
                toastr.error('Invalid doctor');
                return;
            }

            if (!enquiryDate) {
                toastr.warning('Please select a preferred date');
                return;
            }

            if (!message) {
                toastr.warning('Message cannot be empty');
                return;
            }

            $.ajax({
                url: 'doctor/inc/insertDoctorEnquiry.php',
                type: 'POST',
                data: form.serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message || 'Enquiry sent successfully');
                        form[0].reset();
                    } else {
                        toastr.error(response.message || 'Something went wrong');
                    }
                },
                error: function() {
                    toastr.error('Server error. Please try again.');
                }
            });
        }
    </script>