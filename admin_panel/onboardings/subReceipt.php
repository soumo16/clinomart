<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
    header("Location: ../dashboard-executive.php");
    exit();
}
$sql_qry = "SELECT * FROM content WHERE sl_no = '1'";
$res1 = $conn->query($sql_qry);
if ($res1->num_rows > 0) {
    $row1 = $res1->fetch_assoc();
}
if (isset($_GET['receiptNo'])) {
    $receiptNo = $_GET['receiptNo'];
    $sql_content = "SELECT 
           b.*, s.name AS subName, o.name AS clinicName, o.email AS clinicMail
           FROM subscription_table b 
           JOIN subscription s ON b.subId = s.id
           JOIN onboardings o ON b.clinicId = o.id  
           WHERE b.receiptNo = '$receiptNo'";
    $res_content = $conn->query($sql_content);
    $rowcontent = $res_content->fetch_assoc();
    $date = $rowcontent["date"];
    $formattedDate = date("d M Y", strtotime($date));
    $sDate = $rowcontent["startDate"];
    $formattedStartDate = date("d M Y", strtotime($sDate));
    $eDate = $rowcontent["endDate"];
    $formattedEndDate = date("d M Y", strtotime($eDate));
    $amount = $rowcontent["amount"];
    $name = $rowcontent["clinicName"];
    $email = $rowcontent["clinicMail"];
    $subName = $rowcontent["subName"];


}
?>
<style>
   

    .container {
        max-width: 850px;
        margin: auto;
        background: #fff;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .card {
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .cardHeader {
        background-color: #12c8cb;
        color: white;
        text-align: center;
        text-transform: uppercase;
        padding: 10px;
        font-size: 18px;
    }

    .card-body {
        padding: 20px;
    }

    .card-body h1 {
        font-size: 24px;
        margin-bottom: 10px;
        text-align: left;
    }

    .card-body p {
        margin: 0 0 20px;
        text-align: left;
    }

    .card-body a {
        color: #12c8cb;
        text-decoration: none;
    }

    .table {
        width: 100%;
        margin-top: 20px;
        border-collapse: collapse;
    }

    .table th,
    .table td {
        text-align: left;
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }

    .table th {
        background-color: #f9f9f9;
    }

    .text-center {
        text-align: center;
    }

    .font-weight-bold {
        font-weight: bold;
    }

    .card-footer {
        background-color: #f9f9f9;
        padding: 15px;
        text-align: center;
        color: #666;
        font-size: 14px;
    }

    .mt-5 {
        margin-top: 40px;
    }

    .mb-5 {
        margin-bottom: 40px;
    }
</style>

<div class="page-wrapper" >
<button class="btn btn-info" id="print">Download</button>
    <div class="container mt-5 mb-5" id="printInvoice">
        <div class="card">
            <div class="cardHeader">
                <?php echo $row1["companyName"]; ?>
            </div>
            <div class="card-body">
                <h1 class="card-title">Thank you for your purchase!</h1>
                <p>You may log into your account at <a href="https://www.clinomart.sftslnspanel.com">www.clinomart.sftslnspanel.com</a></p>
                <table class="table">
                    <tbody>
                        <tr>
                            <td>Date:</td>
                            <td><?php echo $formattedDate; ?></td>
                            <td>Receipt Number:</td>
                            <td><?php echo $receiptNo; ?></td>
                        </tr>
                       
                        <tr>
                            <th>Product</th>
                            <th>Service Period</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                        <tr>
                            <td><?php echo $subName; ?></td>
                            <td><?php echo $formattedStartDate; ?> - <?php echo $formattedEndDate; ?></td>
                            <td><?php echo $amount; ?></td>
                            <td><?php echo $amount; ?></td>
                        </tr>
                    </tbody>
                </table>
                <p class="text-center font-weight-bold">Total: <?php echo $amount; ?></p>
            </div>
            <div class="card-footer">
                Copyright © 2024 <?php echo $row1["companyName"]; ?>. All Rights Reserved.
            </div>
        </div>
    </div>
</div>


<?php
include('../footer.php');
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery.print/1.6.2/jQuery.print.min.js"
    integrity="sha512-t3XNbzH2GEXeT9juLjifw/5ejswnjWWMMDxsdCg4+MmvrM+MwqGhxlWeFJ53xN/SBHPDnW0gXYvBx/afZZfGMQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>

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
   

    .container {
        max-width: 850px;
        margin: auto;
        background: #fff;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .card {
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .cardHeader {
        background-color: #12c8cb;
        color: white;
        text-align: center;
        text-transform: uppercase;
        padding: 10px;
        font-size: 18px;
    }

    .card-body {
        padding: 20px;
    }

    .card-body h1 {
        font-size: 24px;
        margin-bottom: 10px;
        text-align: left;
    }

    .card-body p {
        margin: 0 0 20px;
        text-align: left;
    }

    .card-body a {
        color: #12c8cb;
        text-decoration: none;
    }

    .table {
        width: 100%;
        margin-top: 20px;
        border-collapse: collapse;
    }

    .table th,
    .table td {
        text-align: left;
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }

    .table th {
        background-color: #f9f9f9;
    }

    .text-center {
        text-align: center;
    }

    .font-weight-bold {
        font-weight: bold;
    }

    .card-footer {
        background-color: #f9f9f9;
        padding: 15px;
        text-align: center;
        color: #666;
        font-size: 14px;
    }

    .mt-5 {
        margin-top: 40px;
    }

    .mb-5 {
        margin-bottom: 40px;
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



    $('#print').on('click', function() {
            var page1Content = $("#printInvoice").html();


            var printWindow = window.open('', '_blank');
            printWindow.document.open();
            printWindow.document.write('<html><head><title>Print</title>');
            printWindow.document.write('<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.4.1/semantic.min.css">'); // Include Semantic UI CSS
            printWindow.document.write('</head><body>');

            // Print div for page 1
            printWindow.document.write('<div>' + page1Content + '</div>');


            printWindow.document.write('</body></html>');
            printWindow.document.close();

            printWindow.print();
        });

</script>