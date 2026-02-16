<?php
include 'header.php';
include('config/config.php');

if (
    !isset($_SESSION['booking_no']) || empty($_SESSION['booking_no']) ||
    !isset($_SESSION['booking_doctor']) || empty($_SESSION['booking_doctor']) ||
    !isset($_SESSION['booking_clinic']) || empty($_SESSION['booking_clinic'])
) {
    // If not set, redirect to clinic_search.php
    echo "<script>window.location.href = 'clinic_search.php';</script>";
    exit;
}

// Otherwise, continue with the checkout process
$booking_no = $_SESSION['booking_no'];

// Query to fetch booking details, clinic information, and doctor information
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
        b.payment_method, 
        b.status, 
        b.cancel_reason, 
        b.reminded, 
        b.date_created, 
        c.clinicCode, 
        c.clinicImg, 
        c.clinic_name, 
        d.*,
        c.verfied AS clinicVerified,
        c.addressLine1 AS clinicAddress,
        c.category AS clinicCategory,
        c.city AS clinicCity,
        c.state AS clinicState,
        c.postalCode,
        c.services AS clinicServices,
        c.specialist AS clinicSpecialist,
        CONCAT('Dr. ', d.firstName, ' ', d.lastName) AS doctorName
    FROM 
        booking_table b
    JOIN 
        clinics c ON b.clinic_id = c.id
    JOIN 
        doctors d ON b.doctor_id = d.id
    WHERE 
        b.booking_no = '$booking_no'";

// Execute the query
$result = $conn->query($query);

if ($result->num_rows > 0) {
    // Fetch the data
    $booking_data = $result->fetch_assoc();

    // Access the fetched data
    $booking_no = $booking_data['booking_no'];
    $booking_date = $booking_data['booking_date'];
    $booking_time = $booking_data['booking_time'];
    $total_fee = $booking_data['total_fee'];
    $paid_amount = $booking_data['paid_amount'];
    $due_amount = $booking_data['due_amount'];
    $payment_method = $booking_data['payment_method'];
    $status = $booking_data['status'];
    $cancel_reason = $booking_data['cancel_reason'];
    $reminded = $booking_data['reminded'];
    $date_created = $booking_data['date_created'];
    $clinic_code = $booking_data['clinicCode'];
    $clinic_img = $booking_data['clinicImg'];
    $clinic_name = $booking_data['clinic_name'];
    $doctor_name = $booking_data['doctorName'];

    // Now, you can use the fetched information to display or process it as needed
} else {
    // Handle case where no booking found
    echo "<script>alert('Booking not found'); window.location.href = 'clinic_search.php';</script>";
    exit;
}
// Check if patient ID exists in session
if (isset($_SESSION['p_id'])) {
    $p_id = $_SESSION['p_id'];


    // Query to get the patient's details using the session p_id
    $query = "SELECT fname, lname, phone, address, city, state, zipcode FROM patients WHERE id = '$p_id'";
    $result = $conn->query($query);

    // Fetch the patient's data
    if ($result->num_rows > 0) {
        $patient = $result->fetch_assoc();
    } else {
        // Handle case if no patient is found
        $patient = [
            'fname' => '',
            'lname' => '',
            'phone' => '',
            'address' => '',
            'city' => '',
            'state' => '',
            'zipcode' => ''
        ];
    }

    // Query to check booking status


}

?>

<div class="breadcrumb-bar">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-12 col-12">
                <nav aria-label="breadcrumb" class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title">Checkout</h2>
            </div>
        </div>
    </div>
</div>
<!-- /Breadcrumb -->

<!-- Page Content -->
<div class="content">
    <div class="container">

        <div class="row">
            <div class="col-md-7 col-lg-8">
                <div class="card">
                    <div class="card-body">

                        <!-- Checkout Form -->
                        <form action="#">

                            <!-- Personal Information -->
                            <div class="info-widget">
                                <h4 class="card-title">Personal Information</h4>
                                <div class="row">
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group card-label">
                                            <label>First Name</label>
                                            <input class="form-control" type="text" name="fName" id="fName" value="<?php echo htmlspecialchars($patient['fname']); ?>" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group card-label">
                                            <label>Last Name</label>
                                            <input class="form-control" type="text" name="lName" id="lName" value="<?php echo htmlspecialchars($patient['lname']); ?>" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group card-label">
                                            <label>Phone</label>
                                            <input class="form-control" type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($patient['phone']); ?>" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group card-label">
                                            <label>Address</label>
                                            <input class="form-control" type="text" name="address" id="address" value="<?php echo htmlspecialchars($patient['address']); ?>" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <div class="form-group card-label">
                                            <label>City</label>
                                            <input class="form-control" type="text" name="city" id="city" value="<?php echo htmlspecialchars($patient['city']); ?>" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <div class="form-group card-label">
                                            <label>State</label>
                                            <input class="form-control" type="text" name="state" id="state" value="<?php echo htmlspecialchars($patient['state']); ?>" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <div class="form-group card-label">
                                            <label>Pin Code</label>
                                            <input class="form-control" type="text" name="zipcode" id="zipcode" value="<?php echo htmlspecialchars($patient['zipcode']); ?>" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- /Personal Information -->

                            <div class="payment-widget">
                                <h4 class="card-title">Payment Method</h4>

                                <!-- Credit Card Payment -->
                                <div class="payment-list">
                                    <!-- <label class="payment-radio credit-card-option">
                                        <input type="radio" name="radio" checked>
                                        <span class="checkmark"></span>
                                        On Hand
                                    </label> -->

                                    <label class="payment-radio credit-card-option">
                                        <input type="radio" name="radio" checked>
                                        <span class="checkmark"></span>
                                        <img src="./assets/img/payment_gateway_logo.png" style="width:250px;" alt="">
                                    </label>
                                    <!-- <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group card-label">
                                                            <label for="card_name">Name on Card</label>
                                                            <input class="form-control" id="card_name" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group card-label">
                                                            <label for="card_number">Card Number</label>
                                                            <input class="form-control" id="card_number" placeholder="1234  5678  9876  5432" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group card-label">
                                                            <label for="expiry_month">Expiry Month</label>
                                                            <input class="form-control" id="expiry_month" placeholder="MM" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group card-label">
                                                            <label for="expiry_year">Expiry Year</label>
                                                            <input class="form-control" id="expiry_year" placeholder="YY" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group card-label">
                                                            <label for="cvv">CVV</label>
                                                            <input class="form-control" id="cvv" type="text">
                                                        </div>
                                                    </div>
                                                </div> -->
                                </div>


                                <!-- Terms Accept -->
                                <div class="terms-accept">
                                    <div class="custom-checkbox">
                                        <input type="checkbox" id="terms_accept">
                                        <label for="terms_accept">I have read and accept <a href="#">Terms &amp;
                                                Conditions</a></label>
                                    </div>
                                </div>
                                <!-- /Terms Accept -->

                                <!-- Submit Section -->
                                <div class="submit-section mt-4">
                                    <!-- <a href="" class="btn btn-primary submit-btn">Confirm and Pay</a> -->
                                    <button type="button" class="btn btn-primary submit-btn"
                                        onclick="addBooking()">Confirm and Pay</button>
                                </div>
                                <!-- /Submit Section -->

                            </div>
                        </form>
                        <!-- /Checkout Form -->

                    </div>
                </div>

            </div>

            <div class="col-md-5 col-lg-4 theiaStickySidebar">

                <!-- Booking Summary -->
                <div class="card booking-card">
                    <div class="card-header">
                        <h4 class="card-title">Booking Summary</h4>
                    </div>
                    <div class="card-body">

                        <!-- Booking Doctor Info -->
                        <div class="booking-doc-info">
                            <a href="doctor-profile.php?dl=<?php echo base64_encode($booking_data['doctorCode']); ?>" class="booking-doc-img">
                                <img src="./admin_panel/doctor/inc/<?php echo $booking_data['doctorImg']; ?>" alt="User Image">
                            </a>
                            <div class="booking-info">
                                <h4 class="doc-name"><a href="doctor-profile.php?dl=<?php echo base64_encode($booking_data['doctorCode']); ?>"><?php echo $booking_data['doctorName']; ?></a></h4>
                                <h5> <?php echo htmlspecialchars($booking_data['doctorCode']); ?><?php
                                                                                                    // Assuming you have fetched the doctor's data into $booking_data
                                                                                                    $verified = $booking_data['verified']; // Get the value of the 'verified' column

                                                                                                    // Check if 'verified' column is not null and is 'yes'
                                                                                                    if ($verified !== null && strtolower($verified) === 'yes') {
                                                                                                        // Display the verified image if the condition is met
                                                                                                        echo '<img src="https://cdn-icons-png.flaticon.com/128/6784/6784655.png" style="height:25px;" title="Verified" class="img-fluid" alt="Speciality">';
                                                                                                    }
                                                                                                    ?></h5>
                                <p class="doc-speciality"><?php echo $booking_data['specialist']; ?></p>


                            </div>
                        </div>
                        <div class="doc-info-cont">
                            <h4 class="doc-name">
                                <a href="clinic-profile.php?dl=<?php echo base64_encode($booking_data['clinicCode']); ?>"><?php echo $booking_data['clinic_name']; ?></a>
                                <?php
                                // Assuming you have fetched the doctor's data into $row
                                $verified = $booking_data['verified']; // Get the value of the 'verified' column

                                // Check if 'verified' column is not null and is 'yes'
                                if ($verified !== null && strtolower($verified) === 'yes') {
                                    // Display the verified image if the condition is met
                                    echo '<img src="https://cdn-icons-png.flaticon.com/128/6784/6784655.png" style="height:25px;" title="Top Doctor" class="img-fluid" alt="Speciality">';
                                }
                                ?>

                            </h4>
                            <p><strong>Clinic Code:</strong> <?php echo htmlspecialchars($booking_data['clinicCode']); ?></p>




                            <h5 class="doc-department"><img src="https://cdn-icons-png.flaticon.com/128/1328/1328653.png"
                                    class="img-fluid" alt="Speciality"><?php echo $booking_data['category']; ?></h5>

                            <div class="clinic-details">
                                <p class="doc-location"><i class="fas fa-map-marker-alt"></i>
                                    <?php echo $booking_data['addressLine1']; ?> <?php echo $booking_data['city']; ?> <?php echo $booking_data['state']; ?> <?php echo $booking_data['postalCode']; ?>
                                    <!-- <a href="">Get Directions</a> -->
                                </p>

                            </div>

                            <div class="clinic-services">
                                <?php
                                $services = array_filter(array_map('trim', explode(',', $booking_data['services']))); // Clean & filter services
                                $specialists = array_filter(array_map('trim', explode(',', $booking_data['specialist']))); // Clean & filter specialists
                                ?>

                                <?php if (!empty($services)) { ?>

                                    <?php foreach ($services as $service) { ?>
                                        <span><?php echo $service; ?></span>
                                    <?php } ?>
                                <?php } ?>

                                <?php if (!empty($specialists)) { ?>

                                    <?php foreach ($specialists as $specialist) { ?>
                                        <span><?php echo $specialist; ?></span>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </div>
                        <!-- Booking Doctor Info -->

                        <div class="booking-summary">
                            <div class="booking-item-wrap">
                                <ul class="booking-date">
                                    <li>Date <span id="bookingDate"><?php echo $date; ?></span></li>
                                    <li>Time <span id="bookingTime"><?php echo $time; ?></span></li>
                                    <li>Booked Time <span><?php echo $time; ?></span><i class="fas fa-info-circle"
                                            title="Doctor's booking time can be changed because of doctor's reason, Clinomart is not responsible for it."></i>
                                    </li>
                                </ul>
                                <ul class="booking-fee">
                                    <li>Consulting Fee ₹<span id="fees"><?php echo $row1["fees"]; ?></span></li>
                                    <li>Booking Fee ₹<span id="bookingFee">100</span></li>

                                </ul>
                                <div class="booking-total">
                                    <ul class="booking-total-list">
                                        <li>
                                            <span id="">Total</span>
                                            <span class="total-cost" id="total"></span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Booking Summary -->

            </div>
        </div>

    </div>

</div>

<?php
include 'footer.php';
?>
<?php
$query_booking_status = "SELECT status FROM booking_table WHERE booking_no = '$booking_no'";
$booking_result = $conn->query($query_booking_status);

if ($booking_result->num_rows > 0) {
    $booking_data = $booking_result->fetch_assoc();
    $status = $booking_data['status'];

    // Show the appropriate message based on the booking status
    if ($status == 'pending') {
        // Booking is still pending, continue with the checkout process (no SweetAlert needed)

    } elseif ($status == 'canceled') {
        // Session expired or booking canceled, show an alert and redirect to initiate a new booking
        echo "
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Session expired or Booking Canceled',
                    text: 'Please initiate the booking process and complete it within 15 minutes.'
                }).then(function() {
                    setTimeout(function(){
                        window.location.href = 'clinic_search.php'; // Redirect after 3 seconds
                    }, 100); // 3000 milliseconds = 3 seconds
                });
            </script>
        ";
    } elseif ($status == 'success') {
        // Booking already confirmed
        echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Booking confirmed',
                    text: 'Booking already confirmed! No need to book anymore.'
                }).then(function() {
                    setTimeout(function(){
                        window.location.href = 'booking_history.php'; // Redirect to booking history after 3 seconds
                    }, 100); // 3000 milliseconds = 3 seconds
                });
            </script>
        ";
    } else {
        // Unexpected status
        echo "
            <script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Unexpected status',
                    text: 'Unexpected booking status. Please try again later.'
                }).then(function() {
                    setTimeout(function(){
                        window.location.href = 'clinic_search.php'; // Redirect after 3 seconds
                    }, 100); // 3000 milliseconds = 3 seconds
                });
            </script>
        ";
    }
} else {
    // If no matching booking found
    echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'No booking found',
                text: 'No booking found with the provided booking number. Please start a new booking.'
            }).then(function() {
                setTimeout(function(){
                    window.location.href = 'clinic_search.php'; // Redirect after 3 seconds
                }, 100); // 3000 milliseconds = 3 seconds
            });
        </script>
    ";
}
?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Function to remove '₹' and convert the text to a number
        function getNumericValue(value) {
            return parseFloat(value.replace('₹', '').trim());
        }

        // Fetch the fees and consultFee
        var consultingFee = getNumericValue(document.getElementById("fees").textContent);
        var bookingFee = getNumericValue(document.getElementById("bookingFee").textContent);

        // Calculate the total
        var total = consultingFee + bookingFee;

        // Update the total in the DOM
        document.getElementById("total").textContent = '₹' + total.toFixed(2);
    });

    function addBooking() {
        var booking = [];
        var doctorId = $("#doctorId").val();
        var fName = $("#fName").val();
        var lName = $("#lName").val();
        var email = $("#email").val();
        var phone = $("#phone").val();
        var bookingDate = $("#bookingDate").text();
        var bookingTime = $("#bookingTime").text();
        var fees = $("#fees").text();
        var bookingFee = $("#bookingFee").text();
        var paymentMethod = $('input[name="radio"]:checked').parent().text().trim();
        booking.push({
            doctorId: doctorId,
            fName: fName,
            lName: lName,
            email: email,
            phone: phone,
            bookingDate: bookingDate,
            bookingTime: bookingTime,
            fees: fees,
            bookingFee: bookingFee,
            paymentMethod: paymentMethod
        });
        var dataToSend = {
            booking: booking
        };
        $.ajax({
            url: 'insertbooking.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(dataToSend),
            success: function(response) {
                // Parse the JSON response
                var jsonResponse = JSON.parse(response);

                // Since the response is an array, access the first element
                if (jsonResponse.length > 0 && jsonResponse[0].status === 'OK') {
                    // Retrieve the bookingId from the first element of the array
                    var bookingId = jsonResponse[0].bookingId;


                    // Redirect to booking_success.php with the bookingId as a query parameter
                    window.location.href = 'booking_success.php?bookingId=' + bookingId;
                } else {
                    console.error('Error:', jsonResponse[0].message);
                }
            },
            error: function(error) {
                console.error('Error:', error);
            }
        });

    }
</script>