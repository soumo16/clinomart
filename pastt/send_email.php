<?php

include('config/config.php');
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dompdf\Dompdf;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bookingId = $_POST['bookingId'];
    
    // Fetch booking details
    $sql_content = "SELECT b.*, d.name AS doctorName
                    FROM booking b 
                    JOIN doctor d ON b.doctorId = d.id  
                    WHERE b.bookingId = '$bookingId'";
    $res_content = $conn->query($sql_content);
    $rowcontent = $res_content->fetch_assoc();

    // Fetch email ID from the booking table
    $sql_email = "SELECT email, mailsent FROM booking WHERE bookingId = '$bookingId'";
    $res_email = $conn->query($sql_email);
    $row_email = $res_email->fetch_assoc();
    $recipientEmail = $row_email['email'];
    $mailSent = $row_email['mailsent'];

    // Check if the email has already been sent
    if ($mailSent === 'true') {
        echo json_encode(["status" => "already_sent", "message" => "Email already sent for this booking."]);
        exit;
    }

    // Fetch company details
    $sql_qry = "SELECT * FROM content WHERE sl_no = '1'"; // Assuming sl_no '1' is the correct record
    $res = $conn->query($sql_qry);

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
    } else {
        echo json_encode(["status" => "failure", "message" => "Company details not found"]);
        exit;
    }

    // Generate PDF using Dompdf
    $dompdf = new Dompdf();
    $html = '
    <style>
        /* Your CSS Styles */
    </style>
    <div class="breadcrumb-bar">
        <div class="container-fluid">
            <div class="row align-items-center">
                <!-- Breadcrumb content can be added here if needed -->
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
                                <h2>' . htmlspecialchars($row["companyName"]) . '</h2>
                                <p>' . htmlspecialchars($row["companyEmail"]) . ', ' . htmlspecialchars($row["companyMobileNo"]) . '</p>
                                <p>Patient Name: ' . htmlspecialchars($rowcontent["firstName"]) . ' ' . htmlspecialchars($rowcontent["lastName"]) . '</p>
                                <p>Date: ' . htmlspecialchars($rowcontent["bookingDate"]) . '</p>
                                <p>Time: ' . htmlspecialchars($rowcontent["bookingTime"]) . '</p>
                                <p>Booking Id: ' . htmlspecialchars($bookingId) . '</p>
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
                                        <td>Appointment For: Dr ' . htmlspecialchars($rowcontent["doctorName"]) . '</td>
                                        <td>₹' . htmlspecialchars($rowcontent["consultFee"]) . '</td>
                                        <td>₹' . htmlspecialchars($rowcontent["bookingFee"]) . '</td>
                                        <td>₹' . htmlspecialchars($rowcontent["total"]) . '</td>
                                    </tr>';

    $bookingFee = $rowcontent["bookingFee"];
    $doctorFees = $rowcontent["consultFee"];
    $paymentMethod = $rowcontent["paymentMethod"];
    $total = $bookingFee + $doctorFees;

    if ($paymentMethod === 'On Hand') {
        $html .= '
                                    <tr class="total-row">
                                        <td colspan="3">Amount Paid</td>
                                        <td>₹' . htmlspecialchars($bookingFee) . '</td>
                                    </tr>
                                    <tr class="total-row">
                                        <td colspan="3" style="color:red;">Pending</td>
                                        <td style="color:red;">₹' . htmlspecialchars($doctorFees) . '</td>
                                    </tr>';
    } else {
        $html .= '
                                    <tr class="total-row">
                                        <td colspan="3" style="color:green;">Total</td>
                                        <td style="color:green;">₹' . htmlspecialchars($total) . '</td>
                                    </tr>';
    }

    $html .= '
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
    </div>';

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $pdf = $dompdf->output();

    // Save the PDF to the server
    $pdfFilePath = 'invoices/invoice_' . $bookingId . '.pdf';
    file_put_contents($pdfFilePath, $pdf);

    // Send email with PHPMailer
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Replace with your SMTP server address
        $mail->SMTPAuth = true;
        $mail->Username = 'cisdev192@gmail.com'; // Replace with your SMTP username
        $mail->Password = 'qebwlvxwcgmkfshu'; // Replace with your SMTP password
        $mail->SMTPSecure = 'tls'; // Adjust the encryption type if necessary
        $mail->Port = 587; // Adjust the SMTP port if necessary

        // Recipients
        $mail->setFrom('cisdev192@gmail.com', 'Clinomart');
        $mail->addAddress($recipientEmail); // Use the email from the booking table

        // Attachments
        $mail->addAttachment($pdfFilePath, 'Invoice_' . $bookingId . '.pdf'); // Attach the generated PDF

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Clinomart - Booking invoice for #' . $bookingId;
        $mail->Body = 'Please find your booking invoice attached.';
        $mail->AltBody = 'Thank you. Have a nice day!';

        // Send the email
        if ($mail->send()) {
            // Update the booking table to set mailsent to true
            $update_sql = "UPDATE booking SET mailsent = '1' WHERE bookingId = '$bookingId'";
            $conn->query($update_sql);

            echo json_encode(["status" => "success", "message" => "Email sent successfully and booking updated."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Email could not be sent. Mailer Error: " . $mail->ErrorInfo]);
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Email could not be sent. Mailer Error: " . $mail->ErrorInfo]);
    }
} else {
    echo 'no req';
}
?>
