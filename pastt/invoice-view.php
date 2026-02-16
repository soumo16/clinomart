<?php
include 'header.php';
include('config/config.php');
$sql_qry = "SELECT * FROM content WHERE sl_no = '1'";
$res1 = $conn->query($sql_qry);
if ($res1->num_rows > 0) {
    $row1 = $res1->fetch_assoc();
}
if (isset($_GET['bookingid'])) {
    $bookingId = $_GET['bookingid'];
    $sql_content = "SELECT 
           b.*, d.name AS doctorName
           FROM booking b 
           JOIN doctor d ON b.doctorId = d.id  
           WHERE b.bookingId = '$bookingId'";
    $res_content = $conn->query($sql_content);
    $rowcontent = $res_content->fetch_assoc();
}

?>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
    }

    .container {
        width: 100%;
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        border: 1px solid #ddd;
    }

    .payment {
        text-decoration: underline;
        color: teal;
        text-transform: uppercase;
    }

    .header {
        text-align: center;
    }

    .header img {
        float: right;
        width: 100px;
    }

    .company-info {
        margin-bottom: 20px;
    }

    .company-info h2 {
        color: #12c8cb;
        margin: 0;
    }

    .company-info p {
        margin: 5px 0;
    }

    .date {
        margin-bottom: 20px;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .table th,
    .table td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: left;
    }

    .table th {
        background-color: teal;
        color: white;
    }

    .table td {
        text-align: center;
    }

    .total-row {
        font-weight: bold;
    }

    .terms {
        margin-top: 20px;
        color: red;
        font-weight: bold;
    }

    .terms ul {
        margin-top: 5px;
        padding-left: 20px;
    }
</style>

<div class="breadcrumb-bar">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-12 col-12">
                <nav aria-label="breadcrumb" class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">View Receipt</li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title">View Receipt</h2>
            </div>
        </div>
    </div>
</div>
<!-- /Breadcrumb -->

<div class="content success-page-cont" id="printInvoice">
    <div class="container-fluid">

        <div class="row justify-content-center">
            <div class="col-lg-6">

                <!-- Success Card -->
                <div class="card success-card">
                    <div class="container">
                        <div class="header">
                            <h2 class="payment">Payment Receipt</h2>
                            <img src="logo.png" alt="Company Logo">
                        </div>

                        <div class="company-info">
                            <h2><?php echo $row1["companyName"]; ?></h2>
                            <p><?php echo $row1["companyEmail"]; ?>, <?php echo $row1["companyMobileNo"]; ?></p>
                            <p>Patinet Name: <?php echo $rowcontent["firstName"]; ?>
                                <?php echo $rowcontent["lastName"]; ?>
                            </p>
                            <p>Date: <?php echo $rowcontent["bookingDate"]; ?></p>
                            <p>Time: <?php echo $rowcontent["bookingTime"]; ?></p>
                            <p>Booking Id: <?php echo $bookingId; ?></p>
                            <p>Payment Type: <?php echo $rowcontent["paymentMethod"]; ?></p>
                        </div>

                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th>Doctor Fees</th>
                                    <th>Booking Fees</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Appointment For: Dr <?php echo $rowcontent["doctorName"]; ?></td>
                                    <td>₹<?php echo $rowcontent["consultFee"]; ?></td>
                                    <td>₹<?php echo $rowcontent["bookingFee"]; ?></td>
                                    <td>₹<?php echo $rowcontent["total"]; ?></td>
                                </tr>
                                <?php
                                $bookingFee = $rowcontent["bookingFee"];
                                $doctorFees = $rowcontent["consultFee"];
                                $paymentMethod = $rowcontent["paymentMethod"];
                                $total = $bookingFee + $doctorFees; // Assuming you want to show the total of bookingFee and doctorFees
                                ?>



                                <?php if ($paymentMethod === 'On Hand'): ?>
                                    <tr class="total-row">
                                        <td colspan="3">Amount Paid</td>
                                        <td>₹<?php echo $bookingFee; ?></td>
                                    </tr>
                                    <tr class="total-row">
                                        <td colspan="3" style="color:red;">Pending</td>
                                        <td style="color:red;">₹<?php echo $doctorFees; ?></td>
                                    </tr>
                                <?php else: ?>
                                    <tr class="total-row">
                                        <td colspan="3" style="color:green;">Total</td>
                                        <td style="color:green;">₹<?php echo $total; ?></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>

                        <div class="terms">
                            <p>Terms & Conditions</p>
                            <ul>
                                <li>The above has been served to the customer.</li>

                            </ul>
                        </div>
                    </div>
                </div>
                <!-- /Success Card -->

            </div>
        </div>

    </div>
</div>


<?php
include 'footer.php';
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery.print/1.6.2/jQuery.print.min.js"
    integrity="sha512-t3XNbzH2GEXeT9juLjifw/5ejswnjWWMMDxsdCg4+MmvrM+MwqGhxlWeFJ53xN/SBHPDnW0gXYvBx/afZZfGMQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {

        $("#printInvoice").print();

        let invoice = document.getElementById('printInvoice').outerHTML;

        let html = `
<html>
    <head>
        <title>Print</title>
        <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap' rel='stylesheet'>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
            }

            .container {
                width: 100%;
                max-width: 800px;
                margin: 0 auto;
                padding: 20px;
                border: 1px solid #ddd;
            }

            .payment {
                text-decoration: underline;
                color: teal;
                text-transform: uppercase;
            }

            .header {
                text-align: center;
            }

            .header img {
                float: right;
                width: 100px;
            }

            .company-info {
                margin-bottom: 20px;
            }

            .company-info h2 {
                color: #12c8cb;
                margin: 0;
            }

            .company-info p {
                margin: 5px 0;
            }

            .date {
                margin-bottom: 20px;
            }

            .table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }

            .table th,
            .table td {
                border: 1px solid #ccc;
                padding: 10px;
                text-align: left;
            }

            .table th {
                background-color: teal;
                color: white;
            }

            .table td {
                text-align: center;
            }

            .total-row {
                font-weight: bold;
            }

            .terms {
                margin-top: 20px;
                color: red;
                font-weight: bold;
            }

            .terms ul {
                margin-top: 5px;
                padding-left: 20px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            ${invoice}
        </div>
    </body>
</html>`;

        function printHTML(html) {

            $("#printInvoice").print();
        }








    });


</script>