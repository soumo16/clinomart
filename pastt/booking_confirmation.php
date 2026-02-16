<?php
include 'header.php';
include('config/config.php');
if (isset($_GET['idndwl'])) {
	$booking_no = urldecode($_GET['idndwl']); // careful: lowercase $booking_no

	// Fetch booking, clinic, doctor data
	$query = "
    SELECT 
        b.booking_no, 
        b.booking_date, 
        b.booking_time, 
        b.schedule_date,
        b.time_slot, 
        b.total_fee, 
        b.paid_amount, 
        b.due_amount, 
        b.payment_method AS booking_payment_method, 
        b.status AS booking_status, 
        b.cancel_reason, 
        b.reminded, 
        b.date_created, 
        c.clinicCode, 
        c.clinicImg, 
        c.clinic_name, 
        d.*, 
        c.verified AS clinicVerified,
        c.addressLine1 AS clinicAddress,
        c.category AS clinicCategory,
        c.city AS clinicCity,
        c.state AS clinicState,
        c.postalCode,
        c.services AS clinicServices,
        c.specialist AS clinicSpecialist,
        CONCAT('Dr. ', d.firstName, ' ', d.lastName) AS doctorName,
        p.fname AS patientFirstName,
        p.lname AS patientLastName,
        p.email AS patientEmail,
        p.phone AS patientPhone,
        pt.transaction_id,
        pt.payment_method AS payment_method,
        pt.amount AS amount_paid,
        pt.total_amount AS total_amount
    FROM 
        booking_table b
    JOIN 
        clinics c ON b.clinic_id = c.id
    JOIN 
        doctors d ON b.doctor_id = d.id
    JOIN
        patients p ON b.patient_id = p.id
    JOIN
        payment_table pt ON b.booking_no = pt.booking_no
    WHERE 
        b.booking_no = '$booking_no'
    LIMIT 1
";




	$result = mysqli_query($conn, $query);

	if (mysqli_num_rows($result) == 0) {
		// Booking not found
		header("Location: clinic_search.php");
		exit();
	} else {
		$row_data = mysqli_fetch_assoc($result);
		$status = $row_data['booking_status'];
	}
} else {
	header("Location: clinic_search.php");
	exit();
}
?>
<style>

	.btn-print {
		background: linear-gradient(135deg, #6e8efb, #a777e3);
		color: white;
		border: none;
		padding: 12px 24px;
		border-radius: 4px;
		font-size: 16px;
		cursor: pointer;
		transition: all 0.3s ease;
		box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
	}

	.btn-print:hover {
		background: linear-gradient(135deg, #5a7df4, #8f68d6);
		transform: translateY(-2px);
		box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
	}

	.receipt-container {
		/* max-width: 800px; */
		margin: 0 auto;
		background: white;
		box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
		border-radius: 8px;
		overflow: hidden;
	}

	.receipt-header {
		background: #ffffff;
		padding: 30px 40px 20px;
		position: relative;
		border-bottom: 1px solid #f0f0f0;
	}

	.header-content {
		display: flex;
		justify-content: space-between;
		align-items: flex-start;
		gap: 30px;
	}

	.header-text h1 {
		margin: 0;
		font-size: 32px;
		font-weight: 700;
		color: #2c3e50;
		letter-spacing: -0.5px;
	}

	.header-text .subtitle {
		margin: 5px 0 15px;
		font-size: 16px;
		color: #7f8c8d;
		font-weight: 400;
	}

	.receipt-meta {
		/* display: flex; */
		gap: 20px;
		margin-top: 10px;
	}

	.meta-item {
		display: flex;
		align-items: center;
		gap: 5px;
	}

	.meta-label {
		font-size: 14px;
		color: #7f8c8d;
	}

	.meta-value {
		font-size: 14px;
		font-weight: 600;
		color: #2c3e50;
	}

	.logo-container {
		text-align: right;
		display: flex;
		flex-direction: column;
		align-items: flex-end;
	}

	.logo-wrapper {
		/* padding: 15px; */
		background: #f8f9fa;
		border-radius: 8px;
		box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
		margin-bottom: 10px;
	}

	.logo-wrapper img {
		max-height: 80px;
		width: auto;
	}

	.clinic-info {
		text-align: right;
	}

	.clinic-name {
		margin: 0;
		font-size: 16px;
		font-weight: 600;
		color: #2c3e50;
	}

	.clinic-contact {
		margin: 3px 0 0;
		font-size: 13px;
		color: #7f8c8d;
	}

	.header-decoration {
		position: absolute;
		bottom: 0;
		left: 0;
		right: 0;
		height: 4px;
		background: linear-gradient(90deg, #3498db, #9b59b6);
	}

	.receipt-body {
		padding: 5px 20px;
	}

	.receipt-table {
		width: 100%;
		border-collapse: collapse;
		margin-bottom: 30px;
	}

	.receipt-table th {
		background-color: #f5f7fa;
		padding: 12px 15px;
		text-align: left;
		font-weight: 600;
		color: #4a5568;
		border-bottom: 2px solid #e2e8f0;
	}

	.receipt-table td {
		padding: 12px 15px;
		border-bottom: 1px solid #edf2f7;
	}

	.receipt-table tr:last-child td {
		border-bottom: none;
	}

	.section-title {
		font-size: 18px;
		font-weight: 600;
		color: #4a5568;
		margin: 25px 0 15px 0;
		padding-bottom: 8px;
		border-bottom: 2px solid #e2e8f0;
	}

	.receipt-summary {
		background: #f8fafc;
		padding: 20px;
		border-radius: 6px;
		margin-top: 30px;
	}

	.amount-row {
		display: flex;
		justify-content: space-between;
		margin-bottom: 10px;
	}

	.total-amount {
		font-size: 18px;
		font-weight: 600;
		color: #2d3748;
	}

	.receipt-footer {
		text-align: center;
		padding: 5px;
		background: #f5f7fa;
		color: #4a5568;
		font-size: 14px;
	}

	.highlight {
		color: #4a5568;
		font-weight: 600;
	}

	.amount-paid {
		color: #38a169;
		font-weight: 600;
	}

	.amount-due {
		color: #e53e3e;
		font-weight: 600;
	}
</style>
<div class="breadcrumb-bar">
	<div class="container-fluid">
		<div class="row align-items-center">
			<div class="col-md-12 col-12">
				<nav aria-label="breadcrumb" class="page-breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
						<li class="breadcrumb-item active" aria-current="page">Booking Confirmation</li>
					</ol>
				</nav>
				<h2 class="breadcrumb-title">Booking Confirmation</h2>
			</div>
		</div>
	</div>
</div>
<!-- /Breadcrumb -->

<!-- Page Content -->
<div class="content success-page-cont">
	<div class="container-fluid">

		<div class="row justify-content-center">
			<div class="col-lg-8">

				<!-- Success Card -->
				<div class="card success-card">
					<div class="card-body">
						<div class="container">
							<div class="row justify-content-center">
								<div class="col-lg-12">


									<?php if ($status == 'pending') { ?>
										<div class="alert alert-warning text-center mt-5">
											Payment is not confirmed yet. Please wait.
										</div>

									<?php } elseif ($status == 'failed') { ?>
										<div class="alert alert-danger text-center mt-5">
											Payment failed. Please try to book again.
										</div>

									<?php } elseif ($status == 'cancelled') { ?>
										<div class="alert alert-secondary text-center mt-5">
											Booking is cancelled.
										</div>

									<?php } elseif ($status == 'paid') { ?>
										<div class="alert alert-info text-center mt-5">
											Refund will be credited to your wallet soon.
										</div>

									<?php } elseif ($status == 'success') { ?>
										
										<div class="receipt-container">
											<div class="receipt-header">
												<div class="header-content">
													<div class="header-text">
														<h1>Payment Receipt</h1>
														<p class="subtitle">We appreciate your trust in our services</p>
														<div class="receipt-meta">
															<div class="meta-item">
																<span class="meta-label">Receipt No:</span>
																<span class="meta-value"><?php echo htmlspecialchars($row_data["booking_no"]); ?></span>
															</div>

															<div class="meta-item">
																<span class="meta-label">Date:</span>
																<span class="meta-value"><?php echo date('d M Y'); ?></span>
															</div>
														</div>
													</div>
													<div class="logo-container">
														<div class="logo-wrapper">
															<img src="https://clinomart.sftslnspanel.com/updated/clinic/logo.png" alt="Clinomart Logo">
														</div>
														<div class="clinic-info">

															<p class="clinic-contact">contact@clinomart.com</p>
															<p class="clinic-contact">+91 12345 67890</p>
														</div>
													</div>
												</div>
												<div class="header-decoration"></div>
											</div>

											<div class="receipt-body">
												<div class="section-title">Booking Information</div>
												<table class="receipt-table">
													<tr>
														<td width="30%">Booking ID</td>
														<td><strong><?php echo htmlspecialchars($row_data["booking_no"]); ?></strong></td>
													</tr>
													<tr>
														<td>Date & Time</td>
														<td>
															<?php
															$date = new DateTime($row_data["booking_date"]);
															echo $date->format('d M Y') . ' at ' . htmlspecialchars($row_data["booking_time"]);
															?>
														</td>
													</tr>
												</table>

												<div class="section-title">Patient Details</div>
												<table class="receipt-table">
													<tr>
														<td width="30%">Name</td>
														<td><?php echo htmlspecialchars($row_data["patientFirstName"] . ' ' . $row_data["patientLastName"]); ?></td>
													</tr>
													<tr>
														<td>Email</td>
														<td><?php echo htmlspecialchars($row_data["patientEmail"]); ?></td>
													</tr>
													<tr>
														<td>Phone</td>
														<td><?php echo htmlspecialchars($row_data["patientPhone"]); ?></td>
													</tr>
												</table>

												<div class="section-title">Appointment Details</div>
												<table class="receipt-table">
													<tr>
														<td width="30%">Doctor</td>
														<td><?php echo htmlspecialchars($row_data["doctorName"]); ?></td>
													</tr>
													<tr>
														<td>Clinic</td>
														<td><?php echo htmlspecialchars($row_data["clinic_name"]); ?></td>
													</tr>
													<tr>
														<td>Clinic Address</td>
														<td><?php echo htmlspecialchars($row_data["clinicAddress"]); ?></td>
													</tr>
													<tr>
														<td>Appointment Date</td>
														<td>
															<?php
															$date = new DateTime($row_data["schedule_date"]);
															echo $date->format('l, d F Y'); // e.g. "Monday, 15 January 2023"
															?>
														</td>
													</tr>
													<tr>
														<td>Time Slot</td>
														<td>
															<?php
															$time = new DateTime($row_data["time_slot"]);
															echo $time->format('h:i A'); // e.g. "02:30 PM"
															?>
														</td>
													</tr>
												</table>

												<div class="section-title">Payment Details</div>
												<table class="receipt-table">
													<tr>
														<td width="30%">Payment Method</td>
														<td>
															<?php
															if ($row_data["payment_method"] == "wallet") {
																echo "Wallet Payment";
															} elseif ($row_data["payment_method"] == "pg-gateway") {
																echo "Online Payment (PhonePe)";
															} else {
																echo htmlspecialchars(ucfirst($row_data["payment_method"]));
															}
															?>
														</td>
													</tr>
													<tr>
														<td>Transaction ID</td>
														<td><?php echo htmlspecialchars($row_data["transaction_id"]); ?></td>
													</tr>
												</table>

												<div class="receipt-summary">
													<div class="amount-row">
														<span>Total Amount:</span>
														<span>₹<?php echo number_format($row_data["total_amount"], 2); ?></span>
													</div>
													<div class="amount-row">
														<span>Amount Paid:</span>
														<span class="amount-paid">₹<?php echo number_format($row_data["amount_paid"], 2); ?></span>
													</div>
													<div class="amount-row">
														<span>Amount Due:</span>
														<span class="amount-due">₹<?php echo number_format($row_data["total_amount"] - $row_data["amount_paid"], 2); ?></span>
													</div>
													<div class="amount-row total-amount" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #e2e8f0;">
														<span>Balance Due:</span>
														<span>₹<?php echo number_format($row_data["total_amount"] - $row_data["amount_paid"], 2); ?></span>
													</div>
												</div>
											</div>

											<div class="receipt-footer">
												<p>Thank you for your trust! For any queries, please contact our support team.</p>
												<p style="margin-top: 5px; font-size: 12px;">© <?php echo date('Y'); ?> Clinomart. All rights reserved.</p>
											</div>
										</div>
										<div class="text-center mb-4" style="margin: 20px 0;">
											<button id="print-receipt" class="btn-print">Print Receipt</button>
										</div>
									<?php } ?>
								</div>
							</div>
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

<script src="
https://cdn.jsdelivr.net/npm/jQuery.print@1.5.1/jQuery.print.min.js
"></script>

<script>
	$(document).ready(function() {
		
		$('#print-receipt').click(function() {
            // Print the receipt container with all its styles
            $('.receipt-container').print({
              
            });
        });
	});
</script>