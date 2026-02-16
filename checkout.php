<?php
include 'header.php';
include('config/config.php');
include_once './templates/login-check.php';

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
        c.verified AS clinicVerified,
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
    $booking_date = $booking_data['schedule_date'];
    $booking_time = $booking_data['time_slot'];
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

    // Query to get the patient's details including the wallet balance
    $query = "SELECT fname, lname, phone, address, city, state, zipcode, wallet FROM patients WHERE id = '$p_id'";
    $result = $conn->query($query);

    // Fetch the patient's data
    if ($result->num_rows > 0) {
        $patient = $result->fetch_assoc();
        $wallet_balance = $patient['wallet']; // Wallet balance
    } else {
        // Handle case if no patient is found
        $patient = [
            'fname' => '',
            'lname' => '',
            'phone' => '',
            'address' => '',
            'city' => '',
            'state' => '',
            'zipcode' => '',
            'wallet' => 0 // Default wallet balance
        ];
        $wallet_balance = 0;
    }
} else {
    // Handle case if no session exists
    $wallet_balance = 0;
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
                                <div class="exist-customer">Want to update details? <a href="./profile-settings.php">Click here to update profile</a></div>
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
                                        <input class="credit-card-option" type="radio" name="radio" checked>
                                        <span class="checkmark"></span>
                                        <img src="./assets/img/payment_gateway_logo.png" style="width:250px;" alt="">
                                    </label>

                                    <!-- Wallet Payment Option -->
                                    <label class="payment-radio wallet-option">
                                        <input type="radio" name="radio" id="walletOption" disabled>
                                        <span class="checkmark"></span>
                                        <img src="https://cdn-icons-png.flaticon.com/128/3297/3297988.png" style="width:25px;" alt="Wallet">
                                        <span id="walletBalance"></span> <!-- Display the wallet balance here --> <br>
                                        <small id="walletError" style="display: none; color: red;">&nbsp;Insufficient balance</small>
                                    </label>


                                </div>


                                <!-- Terms Accept -->
                                <div class="terms-accept">
                                    <div class="custom-checkbox">
                                        <input type="checkbox" id="terms_accept">
                                        <label for="terms_accept">I have read and accept <a href="javascript:void(0);" id="openTermsModal">Terms &amp; Conditions</a></label>
                                    </div>
                                </div>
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
                        <hr>
                        <div class="doc-info-left">

                            <div class="doc-info-cont">
                                <h4 class="doc-name">
                                    <a href="clinic-profile.php?dl=<?php echo base64_encode($booking_data['clinicCode']); ?>"><?php echo $booking_data['clinic_name']; ?></a>
                                    <?php
                                    // Assuming you have fetched the doctor's data into $row
                                    $verified = $booking_data['clinicVerified']; // Get the value of the 'verified' column

                                    // Check if 'verified' column is not null and is 'yes'
                                    if ($verified !== null && strtolower($verified) === 'yes') {
                                        // Display the verified image if the condition is met
                                        echo '<img src="https://cdn-icons-png.flaticon.com/128/6784/6784655.png" style="height:25px;" title="Top Doctor" class="img-fluid" alt="Speciality">';
                                    }
                                    ?>

                                </h4>
                                <p><strong>Clinic Code:</strong> <?php echo htmlspecialchars($booking_data['clinicCode']); ?></p>




                                <h5 class="doc-department"><img src="https://cdn-icons-png.flaticon.com/128/1328/1328653.png"
                                        class="img-fluid" alt="Speciality"><?php echo $booking_data['clinicCategory']; ?></h5>

                                <div class="clinic-details">
                                    <p class="doc-location"><i class="fas fa-map-marker-alt"></i>
                                        <?php echo $booking_data['clinicAddress']; ?> <?php echo $booking_data['clinicCity']; ?> <?php echo $booking_data['clinicState']; ?> <?php echo $booking_data['postalCode']; ?>
                                        <!-- <a href="">Get Directions</a> -->
                                    </p>

                                </div>

                                <hr>
                            </div>
                        </div>
                        <!-- Booking Doctor Info -->

                        <?php
                        // Get the booking date and time
                        $booking_date = $booking_data['schedule_date']; // Assuming format 'YYYY-MM-DD'
                        $booking_time = $booking_data['time_slot']; // Assuming format 'HH:MM'

                        $datetime = new DateTime($booking_date);
                        $formatted_date = $datetime->format('d/m/Y'); // Format date as dd/mm/yyyy
                        $day_name = $datetime->format('l'); // Get the day name (e.g., Monday)

                        $time = new DateTime($booking_time);
                        $formatted_time = $time->format('h:i A'); // Convert time to 12-hour format with AM/PM

                        // For Amount to be paid in chamber, ensuring 2 decimal places
                        $amount_chamber = number_format($booking_data['total_fee'] - 50.00, 2, '.', '');
                        ?>

                        <div class="booking-summary">
                            <div class="booking-item-wrap">
                                <ul class="booking-date">
                                    <li>Date <span id="bookingDate"><?php echo $formatted_date . " (" . $day_name . ")"; ?></span></li>
                                    <li>Booked Time <span><?php echo $formatted_time; ?></span>
                                        <i class="fas fa-info-circle" title="Doctor's booking time can be changed because of doctor's reason, Clinomart is not responsible for it."></i>
                                    </li>
                                </ul>
                                <ul class="booking-fee">
                                    <li>Consulting Fee <span id="fees"><?php echo number_format($booking_data['total_fee'], 2, '.', ''); ?></span></li>
                                    <li>Amount to be paid in chamber <span id="bookingFee"><?php echo $amount_chamber; ?></span></li>
                                </ul>
                                <div class="booking-total">
                                    <ul class="booking-total-list">
                                        <li>
                                            <span id="">Total</span>
                                            <span class="total-cost" id="total">₹50.00</span><small>(To be paid online)</small>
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
                        window.location.href = 'bookings.phpp'; // Redirect after 3 seconds
                    }, 100); // 3000 milliseconds = 3 seconds
                });
            </script>
        ";
    } 
    elseif ($status == 'failed') {
        // Session expired or booking canceled, show an alert and redirect to initiate a new booking
        echo "
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Payment Failed! Please book slot again',
                    text: 'Please initiate the booking process and complete it within 15 minutes.'
                }).then(function() {
                    setTimeout(function(){
                        window.location.href = 'bookings.phpp'; // Redirect after 3 seconds
                    }, 100); // 3000 milliseconds = 3 seconds
                });
            </script>
        ";
    } 
    elseif ($status == 'success') {
        // Booking already confirmed
        echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Booking confirmed',
                    text: 'Booking already confirmed! No need to book anymore.'
                }).then(function() {
                    setTimeout(function(){
                        window.location.href = 'bookings.php'; // Redirect to booking history after 3 seconds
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
                        window.location.href = 'bookings.php'; // Redirect after 3 seconds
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
    function addBooking() {
        // Check if all fields are filled
        const fName = document.getElementById('fName').value;
        const lName = document.getElementById('lName').value;
        const phone = document.getElementById('phone').value;
        const address = document.getElementById('address').value;
        const city = document.getElementById('city').value;
        const state = document.getElementById('state').value;
        const zipcode = document.getElementById('zipcode').value;

        // Check if Terms & Conditions is accepted
        const termsAccepted = document.getElementById('terms_accept').checked;

        // Check if a payment method is selected
        const paymentMethodRadio = document.querySelector('input[name="radio"]:checked');

        if (!fName || !lName || !phone || !address || !city || !state || !zipcode) {
            Swal.fire('All fields must be filled!', '', 'error');
            return;
        }

        if (!termsAccepted) {
            Swal.fire('You must accept the terms and conditions!', '', 'error');
            return;
        }
        if (!paymentMethodRadio) {
            Swal.fire('Please select a payment method!', '', 'error');
            return;
        }
        const paymentMethod = paymentMethodRadio.classList.contains('credit-card-option') ? 'pg-gateway' : 'wallet';

        // Show the Swal loading message while checking slot availability
        Swal.fire({
            title: 'Checking Slots...',
            text: 'Please wait while we check your selected slot.',
            icon: 'info',
            showConfirmButton: false,
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Send an AJAX request to check slot availability
        $.ajax({
            url: 'ajax/confirm_slot.php',
            type: 'POST',
            data: {
                date: '<?php echo $booking_date; ?>',
                time: '<?php echo $booking_time; ?>',
                checkout: true
            },
            success: function(response) {
                response = JSON.parse(response);
                // Handle the response from the server
                Swal.close(); // Close the Swal loading spinner

                if (response.status === "success") {
                    // Slot is available, proceed with the payment and booking
                    const paymentMethodSelected = document.querySelector('input[name="radio"]:checked').value;

                    const formData = {
                        fName: fName,
                        lName: lName,
                        phone: phone,
                        address: address,
                        city: city,
                        state: state,
                        zipcode: zipcode,
                        paymentMethod: paymentMethod,
                        // Include other form data if needed
                    };

                    // Send the form data and booking details to makePayment.php for further processing
                    $.ajax({
                        url: 'ajax/makePayment.php',
                        type: 'POST',
                        data: formData,
                        success: function(paymentResponse) {
                            paymentResponse = JSON.parse(paymentResponse);
                            if (paymentResponse.status === 'success') {
                                if (paymentResponse.redirect.includes('phonepe_gateway.php')) {
                                    Swal.fire('Redirecting...', 'Redirecting you to payment gateway in 3, 2, 1...', 'info').then(() => {
                                        window.location.href = paymentResponse.redirect;
                                    });
                                } else {
                                    Swal.fire('Booking Successful', 'Your booking has been confirmed.', 'success').then(() => {
                                        window.location.href = paymentResponse.redirect;
                                    });
                                }
                            } else {
                                Swal.fire('Payment Error', paymentResponse.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'An error occurred while processing the booking. Please try again.', 'error');
                        }
                    });

                } else {
                    // Slot not available
                    Swal.fire('Slot Not Available', 'The selected slot is not available. Please choose another one.', 'error');
                }
            },
            error: function() {
                Swal.close(); // Close the Swal loading spinner
                Swal.fire('Error', 'There was an error while checking the slot. Please try again later.', 'error');
            }
        });
    }

    $(document).ready(function() {
        var walletBalance = <?php echo $wallet_balance; ?>;

        // Get the wallet radio button, error message, and wallet balance display element
        var walletOption = $('#walletOption');
        var walletError = $('#walletError');
        var walletBalanceDisplay = $('#walletBalance');

        // Display the wallet balance
        walletBalanceDisplay.text('Balance: ₹' + walletBalance); // Add currency symbol

        // Check if the wallet balance is >= 50
        if (walletBalance >= 50) {
            // Enable the wallet payment option
            walletOption.prop('disabled', false);
            walletError.hide(); // Hide "Insufficient balance" message
        } else {
            // Disable the wallet payment option and show the error message
            walletOption.prop('disabled', true);
            walletError.show(); // Show "Insufficient balance" message in red
        }
        $('#openTermsModal').click(function() {
            // Open the modal using Bootstrap's modal method
            $('#termsModal').modal('show');
        });
    });
</script>
