<?php
include 'header.php';
include('config/config.php');
if (isset($_GET['bookingId'])) {
	$bookingId = $_GET['bookingId'];
	$sql_content = "SELECT 
           b.*, d.name AS doctorName
           FROM booking b 
           JOIN doctor d ON b.doctorId = d.id  
           WHERE b.bookingId = '$bookingId'";
        $res_content = $conn->query($sql_content);
		$rowcontent = $res_content->fetch_assoc();
}
?>
	<div class="breadcrumb-bar">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Booking Success</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Booking Success</h2>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumb -->
			
			<!-- Page Content -->
			<div class="content success-page-cont">
				<div class="container-fluid">
				
					<div class="row justify-content-center">
						<div class="col-lg-6">
						
							<!-- Success Card -->
							<div class="card success-card">
								<div class="card-body">
									<div class="success-cont">
										<i class="fas fa-check"></i>
										<h3>Appointment booked Successfully!</h3>
										<p>Appointment booked with <strong>Dr. <?php echo $rowcontent["doctorName"];?></strong><br> on <strong><?php echo $rowcontent["bookingDate"];?> <?php echo $rowcontent["bookingTime"];?> <br>A Confirmation With Invoice Will Be Sent To <br><?php echo $rowcontent["email"];?> and <?php echo $rowcontent["phone"];?>. </strong></p>
										<a href="invoice-view.php?bookingid=<?php echo $bookingId;?>" class="btn btn-primary view-inv-btn">View Invoice</a>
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
<script>
$(document).ready(function () {
    var bookingId = "<?php echo $bookingId; ?>";
   

   
        // First, check if the email has already been sent
        $.ajax({
            url: 'checkMail.php',
            type: 'POST',
            data: { bookingId: bookingId },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'not_sent') {
                    // If email has not been sent, proceed to send the email
                    $.ajax({
                        url: 'send_email.php',
                        type: 'POST',
                        data: { bookingId: bookingId },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                               
                            } else {
                                console.error('Email sending failed:', response.message);
                            }
                        }
                    });
                } else if (response.status === 'sent') {
                    // If email has already been sent, redirect to invoice view directly
                   
                } else {
                    console.error('Error:', response.message);
                }
            }
        });
    
});
</script>