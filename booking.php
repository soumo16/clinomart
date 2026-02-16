<?php
include 'header.php';
include('config/config.php');
include_once './templates/login-check.php';
$sql_qry = "select * from doctor where id='" . $_GET['doctor_id'] . "'";
$res1 = $conn->query($sql_qry);
if ($res1->num_rows > 0) {
    $row1 = $res1->fetch_assoc();
}
?>
<style>
    .timing.selected {
        background-color: green !important;
        color: white !important;
    }

    .timing.unavailable {
        background-color: red !important;
        color: white !important;
    }
</style>
<div class="breadcrumb-bar">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-12 col-12">
                <nav aria-label="breadcrumb" class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Booking</li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title">Booking</h2>
            </div>
        </div>
    </div>
</div>
<!-- /Breadcrumb -->

<!-- Page Content -->
<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="booking-doc-info">
                            <a href="doctor-profile.php" class="booking-doc-img">
                                <img src="./admin_panel/clinic/doctor/inc/<?php echo $row1["image"]; ?>"
                                    alt="User Image">
                            </a>
                            <div class="booking-info">
                                <h4><a href="doctor-profile.php"><?php echo $row1["name"]; ?> -
                                        <?php echo $row1["qualification"]; ?></a></h4>
                                <h5><b>Doctor ID :</b><?php echo $row1["regId"]; ?></h5>
                                <div class="rating">
                                    <i class="fas fa-star filled"></i>
                                    <i class="fas fa-star filled"></i>
                                    <i class="fas fa-star filled"></i>
                                    <i class="fas fa-star filled"></i>
                                    <i class="fas fa-star"></i>
                                    <span class="d-inline-block average-rating">10</span>
                                </div>
                                <p class="text-muted mb-0"><i class="fas fa-info-circle"></i>
                                    <?php echo $row1["speciality"]; ?></p>
                            </div>
                        </div>
                    </div>
                </div>


                <?php
                // Get doctor_id from the current context
                $doctor_id = $row1['id']; // Assuming $row1['id'] contains the doctor_id

                // Fetch the block time for the doctor from the doctor table
                $blockTimeSql = "SELECT blockTime FROM doctor WHERE id = '$doctor_id'";
                $blockTimeResult = mysqli_query($conn, $blockTimeSql);
                $blockTime = 0;
                if ($blockTimeResult && mysqli_num_rows($blockTimeResult) > 0) {
                    $blockTimeRow = mysqli_fetch_assoc($blockTimeResult);
                    $blockTime = $blockTimeRow['blockTime'];
                }

                // Get the current month and the next month
                $currentMonth = date('n'); // Current month as number without leading zero
                $nextMonth = $currentMonth == 12 ? 1 : $currentMonth + 1; // Calculate next month

                // Map numbers to month columns
                $monthNames = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dece'];
                $currentMonthColumn = $monthNames[$currentMonth];
                $nextMonthColumn = $monthNames[$nextMonth];

                // Fetch schedule data for both current and next month
                $scheduleSql = "SELECT $currentMonthColumn, $nextMonthColumn FROM doctor_schedule WHERE doctor_id = '$doctor_id'";
                $scheduleResult = mysqli_query($conn, $scheduleSql);

                $schedule = [];
                if ($scheduleResult && mysqli_num_rows($scheduleResult) > 0) {
                    $row = mysqli_fetch_assoc($scheduleResult);
                    $schedule[$currentMonthColumn] = json_decode($row[$currentMonthColumn], true);
                    $schedule[$nextMonthColumn] = json_decode($row[$nextMonthColumn], true);
                }

                // Initialize $days array with the next 7 days
                $days = [];
                for ($i = 0; $i < 7; $i++) {
                    $day_date = date('Y-m-d', strtotime("+$i day"));
                    $day_name = date('D', strtotime($day_date));
                    $monthIndex = (int) date('n', strtotime($day_date));
                    $monthColumn = $monthNames[$monthIndex];

                    $days[] = [
                        'day_name' => $day_name,
                        'day_date' => $day_date,
                        'formatted_date' => date('d M', strtotime($day_date)),
                        'year' => date('Y', strtotime($day_date)),
                        'month_column' => $monthColumn,
                    ];
                }

                $formattedSchedule = [];

                // Process the schedule if available
                foreach ($days as $day) {
                    $monthColumn = $day['month_column'];
                    $date = $day['day_date'];

                    // Initialize default values
                    $formattedSchedule[$date] = [
                        'slot1' => 'N/A',
                        'slot2' => 'N/A',
                        'day_name' => $day['day_name'],
                        'formatted_date' => $day['formatted_date'],
                        'year' => $day['year']
                    ];

                    if (isset($schedule[$monthColumn]) && is_array($schedule[$monthColumn])) {
                        foreach ($schedule[$monthColumn] as $entry) {
                            if (isset($entry['date']) && $entry['date'] === $date) {
                                $formattedSchedule[$date]['slot1'] = $entry['slot1'] ?? 'N/A';
                                $formattedSchedule[$date]['slot2'] = $entry['slot2'] ?? 'N/A';
                            }
                        }
                    }
                }
                ?>

                <div class="schedule-header">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="day-slot">
                                <ul id="daysList">
                                    <li class="left-arrow" id="prevBtn">
                                        <a href="#"><i class="fa fa-chevron-left"></i></a>
                                    </li>

                                    <!-- Loop through $days array -->

                                    <li>
                                        <span class="dataDate">MON</span>
                                        <span class="slot-date">28 Oct
                                            <small class="slot-year">2024</small>
                                        </span>
                                    </li>


                                    <li class="right-arrow" id="nextBtn">
                                        <a href="#"><i class="fa fa-chevron-right"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="schedule-cont">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="time-slot">
                                <ul class="clearfix">

                                    <li class="day-item">
                                        <a class="timing" href="#" data-time="" data-date=""><span></span></a>

                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>




                <input type="text" id="doctorId" name="doctorId" value="<?php echo $row1['id']; ?>" hidden>
                <!-- Submit Section -->
                <div class="submit-section proceed-btn text-right">
                    <!-- <a href="checkout.php" class="btn btn-primary submit-btn">Proceed to Pay</a> -->

                    <button type="button" class="btn btn-primary submit-btn" id="bookButton">Proceed</button>
                </div>
                <!-- /Submit Section -->

            </div>
        </div>
    </div>

</div>

<?php
include 'footer.php';
?>

<script>
    $(document).ready(function() {
        // Set initial date and doctorId
        let today = new Date();
        let currentDate = today.toISOString().split('T')[0]; // Replace with your initial date
        let doctorId = $("#doctorId").val();

        // Function to fetch dates
        function fetchDates(direction = 'initial') {
            $.ajax({
                url: 'fetchNextBooking.php', // PHP script to fetch dates
                type: 'POST',
                data: {
                    direction: direction,
                    currentDate: currentDate,
                    doctorId: doctorId
                },
                success: function(response) {
                    var data = JSON.parse(response);

                    // Clear existing dates in #daysList
                    $('#daysList').empty();

                    if (data.status === "success") {
                        // Add left arrow for previous navigation
                        $('#daysList').append(`
                        <li class="left-arrow" id="prevBtn">
                            <a href="#">
                                <i class="fa fa-chevron-left"></i>
                            </a>
                        </li>
                    `);

                        // Display available dates
                        let dateCount = 0;
                        if (data.dates && data.dates.length > 0) {
                            $.each(data.dates, function(index, day) {
                                $('#daysList').append(`
                                <li>
                                    <span class="dataDate">${day.day}</span>
                                    <span class="slot-date" data-date="${day.date}">${day.date}</span>
                                </li>
                            `);
                                dateCount++;
                            });
                        }

                        // If fewer than 7 dates are returned, fill remaining slots with "No slots available"
                        for (let i = dateCount; i < 7; i++) {
                            $('#daysList').append('<li class="no-slots text-danger">No slots available</li>');
                        }

                        // Add right arrow for next navigation
                        $('#daysList').append(`
                        <li class="right-arrow" id="nextBtn">
                            <a href="#">
                                <i class="fa fa-chevron-right"></i>
                            </a>
                        </li>
                    `);

                        // Display time slots or "No slots available"
                        let slotHtml = '';
                        $.each(data.dates, function(index, day) {
                            slotHtml += '<li class="day-item">';

                            if (day.slot1 || day.slot2) {
                                if (day.slot1) {
                                    slotHtml += `<a class="timing" href="#" data-time="${day.slot1}" data-date="${day.date}">
                                    <span>${day.slot1}</span>
                                </a>`;
                                }
                                if (day.slot2) {
                                    slotHtml += `<a class="timing" href="#" data-time="${day.slot2}" data-date="${day.date}">
                                    <span>${day.slot2}</span>
                                </a>`;
                                }
                            } else {
                                slotHtml += '<a class="timing" data-time="no slot"><span class="no-slots text-danger dataDate">No slots available</span></a>';
                            }
                            slotHtml += '</li>';
                        });
                        $('.time-slot ul').html(slotHtml);

                        // Update currentDate to the last date in the new response
                        currentDate = data.lastDate;
                    } else {
                        $('#daysList').append('<li class="no-slots text-danger">No slots available</li>');
                        $('.time-slot ul').html('<li><span class="no-slots text-danger">No slots available</span></li>');
                    }
                }
            });
        }

        // Initial load - fetch the first 7 dates
        fetchDates('initial');

        // Click handler for "prev" button
        $(document).on('click', '#prevBtn a', function(e) {
            e.preventDefault();
            fetchDates('prev');
        });

        // Click handler for "next" button
        $(document).on('click', '#nextBtn a', function(e) {
            e.preventDefault();
            fetchDates('next');
        });
    });


    $('.timing').on('click', function(e) {
        e.preventDefault();
        var $this = $(this);
        if (!$this.hasClass('unavailable')) {
            $('.timing').removeClass('selected');
            $this.addClass('selected');
            $('#slotModal').modal('show');
            var selectedTiming = $this.data('time');
            var selectedDate = $this.data('date');
            fetchSlots(doctorId, selectedTiming, selectedDate);
        }
    });

    // Handle slot selection within the modal
    $(document).on('click', '.modal .timing', function(e) {
        e.preventDefault();
        var $this = $(this);
        if (!$this.hasClass('unavailable')) {
            $('.modal .timing').removeClass('selected');
            $this.addClass('selected');
        }
    });
    $(document).ready(function() {
        var selectedSlot = "";
        var selectedDate = "";
        var doctorId = $("#doctorId").val(); // Assuming you have a hidden input with the doctor's ID

        // Capture the selected time slot
        $(".timing").click(function(e) {
            e.preventDefault();
            $(".timing").removeClass('selected'); // Remove 'selected' class from all
            $(this).addClass('selected'); // Add 'selected' class to the clicked element

            selectedSlot = $(this).data('time'); // Get the selected time slot
            var dateData = $(this).data('date'); // Get the date from 'data-date' (e.g., "2024-09-19")

            // Convert the date from "YYYY-MM-DD" format to "D MMM YYYY" format
            var dateParts = dateData.split('-'); // Split into [YYYY, MM, DD]
            var year = dateParts[0];
            var month = parseInt(dateParts[1], 10); // Convert month to integer
            var day = parseInt(dateParts[2], 10); // Convert day to integer

            // Array of month names
            var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

            // Format date as "D MMM YYYY"
            selectedDate = day + ' ' + monthNames[month - 1] + ' ' + year; // e.g., "19 Sep 2024"

            console.log("Selected Time Slot:", selectedSlot);
            console.log("Selected Date:", selectedDate);
        });

        // Bind addBooking to a button click
        $("#bookButton").click(function() {
            addBooking(); // Call the booking function when the button is clicked
        });

        function addBooking() {
            if (selectedSlot && doctorId && selectedDate) {
                var url = 'checkout.php?doctor_id=' + encodeURIComponent(doctorId) +
                    '&time=' + encodeURIComponent(selectedSlot) +
                    '&date=' + encodeURIComponent(selectedDate);
                window.location.href = url;
            } else {
                console.error('Slot, Date, or Doctor ID is missing.');
            }
        }
    });
</script>

<script src="script.js" type="text/javascript"></script>
