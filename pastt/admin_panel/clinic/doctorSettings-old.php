<?php
session_start();
include('header.php');
include_once("../config/config.php");
include_once("sessionValidation.php");
if (isset($_SESSION["clinic_usertype"]) && $_SESSION["clinic_usertype"] != "clinic" && $_SESSION["clinic_usertype"] != "doctor") {
    // Redirect the user to the dashboard or another appropriate page
    echo "Redirecting to dashboard...";
    header("Location: ../dashboard.php");
    exit();
}
$userId = null;
$usertype = $_SESSION["clinic_usertype"];
if (isset($usertype)) {
    switch ($usertype) {
        case 'doctor':
            $userId = $_SESSION["clinic_doctorId"] ?? null;
            break;
        case 'clinic':
            $userId = $_SESSION["clinicId"] ?? null;
            break;
    }
}


$sql_qry = "SELECT * FROM doctor WHERE id = '$userId' AND status = 'active'";
$res1 = $conn->query($sql_qry);
if ($res1->num_rows > 0) {
    $row1 = $res1->fetch_assoc();
}
?>
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
<style>
    .selected {
        background-color: #ADD8E6;
        /* or any other color you prefer */
    }

    .calendar {
        margin: 20px 0;
    }

    .calendar th,
    .calendar td {
        width: 150px;
        padding: 10px;
        text-align: center;
        vertical-align: middle;
    }

    .calendar th {
        background-color: #f8f9fa;
    }

    .calendar td {
        height: 100px;
        border: 1px solid #dee2e6;
    }

    .calendar .today {
        background-color: #d4edda;
    }

    .calendar td:hover {
        background-color: #e2e6ea;
        cursor: pointer;
    }

    .calendar-nav {
        margin-bottom: 10px;
        text-align: center;
    }

    /* Style for selected dates */
    .selected-date {
        background-color: #007bff;
        color: white;
    }
</style>

<div class="page-wrapper">

    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Doctor Profile</h3>

                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="row">
            <div class="col-md-12">
                <div class="profile-header">
                    <div class="row align-items-center">
                        <div class="col-auto profile-image">
                            <a href="#">
                                <img src="./doctor/inc<?php echo $row1['image']; ?>" alt="" height="100px" width="100px"
                                    alt="Image">
                            </a>
                        </div>
                        <div class="col ml-md-n2 profile-user-info">
                            <h4 class="user-name mb-0"><?php echo $row1['name']; ?></h4>
                            <h6 class="text-muted"><?php echo $row1['email']; ?></h6>
                            <div class="user-Location"><i class="fa fa-map-marker"></i> <?php echo $row1['address']; ?>
                            </div>

                        </div>

                    </div>
                </div>
                <div class="profile-menu">
                    <ul class="nav nav-tabs nav-tabs-solid">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#per_details_tab">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#schedule_tab">Schedule</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#password_tab">Password</a>
                        </li>
                    </ul>
                </div>
                <div class="tab-content profile-tab-cont">

                    <!-- Personal Details Tab -->
                    <div class="tab-pane fade show active" id="per_details_tab">

                        <!-- Personal Details -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title d-flex justify-content-between">
                                            <span>Doctor Details</span>
                                            <a class="edit-link" data-toggle="modal" href="#edit_personal_details"><i
                                                    class="fa fa-edit mr-1"></i>Edit</a>
                                        </h5>
                                        <div class="row">
                                            <p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Name</p>
                                            <p class="col-sm-10"><?php echo $row1['name']; ?></p>
                                        </div>
                                        <div class="row">
                                            <p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Joining Date</p>
                                            <p class="col-sm-10"><?php echo $row1['joiningDate']; ?></p>
                                        </div>
                                        <div class="row">
                                            <p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Email ID</p>
                                            <p class="col-sm-10"><?php echo $row1['email']; ?></p>
                                        </div>
                                        <div class="row">
                                            <p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Mobile</p>
                                            <p class="col-sm-10"><?php echo $row1['mobile']; ?></p>
                                        </div>
                                        <div class="row">
                                            <p class="col-sm-2 text-muted text-sm-right mb-0">Address</p>
                                            <p class="col-sm-10 mb-0"><?php echo $row1['address']; ?></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Edit Details Modal -->
                                <div class="modal fade" id="edit_personal_details" aria-hidden="true" role="dialog">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Personal Details</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="clinicDetails">
                                                    <input type="hidden" value="<?php echo $row1['id']; ?>" name="id"
                                                        id="id">
                                                    <div class="row form-row">
                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <label>Name</label>
                                                                <input type="text" class="form-control"
                                                                    value="<?php echo $row1['name']; ?>" name="name"
                                                                    id="name">
                                                            </div>
                                                        </div>

                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <label>Speciality</label>
                                                                <input type="text" class="form-control"
                                                                    value="<?php echo $row1['speciality']; ?>"
                                                                    name="speciality" id="speciality">
                                                            </div>
                                                        </div>

                                                        <div class="col-12">
                                                            <div class="form-group">
                                                                <label>Joining Date</label>
                                                                <div class="cal-icon">
                                                                    <input type="text" class="form-control"
                                                                        name="joiningDate" id="joiningDate"
                                                                        value="<?php echo $row1['joiningDate']; ?>"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label>Email ID</label>
                                                                <input type="email" class="form-control" name="email"
                                                                    id="email" value="<?php echo $row1['email']; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label>Mobile</label>
                                                                <input type="text" class="form-control" name="contact"
                                                                    id="contact" value="<?php echo $row1['mobile']; ?>">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label>Qualification</label>
                                                                <input type="text" class="form-control"
                                                                    name="qualification" id="qualification"
                                                                    value="<?php echo $row1['qualification']; ?>">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label>Fees</label>
                                                                <input type="text" class="form-control" name="fees"
                                                                    id="fees" value="<?php echo $row1['fees']; ?>">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label>Registration Id</label>
                                                                <input type="text" class="form-control" name="regId"
                                                                    id="regId" value="<?php echo $row1['regId']; ?>">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label>Address</label>
                                                                <input type="text" class="form-control" name="address"
                                                                    id="address"
                                                                    value="<?php echo $row1['address']; ?>">
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-sm-6">
                                                            <div class="form-group">
                                                                <label>Username</label>
                                                                <input type="text" class="form-control" name="username"
                                                                    id="username"
                                                                    value="<?php echo $row1['username']; ?>">
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4 mb-3">
                                                            <label>Logo</label>
                                                            <input type="file" class="form-control" placeholder=""
                                                                name="logo" id="logo" value="">
                                                            <img src="./doctor/inc/<?php echo $row1['image']; ?>" alt=""
                                                                height="100px" width="100px">
                                                        </div>

                                                    </div>
                                                    <button type="button" onclick="editDetails()"
                                                        class="btn btn-primary btn-block">Save
                                                        Changes</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Edit Details Modal -->

                            </div>


                        </div>
                        <!-- /Personal Details -->

                    </div>
                    <!-- /Personal Details Tab -->

                    <div id="schedule_tab" class="tab-pane fade">
                        <form action="" id="scheduleForm">
                            <div class="form-row">

                                <div id="calendar" class="calendar"></div>
                                <div class="calendar-nav">
                                    <button type="button" class="btn btn-primary" id="prevMonth">Previous</button>
                                    <button type="button" class="btn btn-primary" id="nextMonth">Next</button>
                                    <button type="button" class="btn btn-primary" id="updateScheduleBtn">Update
                                        Schedule</button>
                                </div>


                            </div>
                        </form>
                    </div>

                    <div class="modal fade" id="timeModal" tabindex="-1" aria-labelledby="timeModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="timeModalLabel">Time Slots for <span
                                            id="selectedDate"></span></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="timeSlot1" class="form-label">Time Slot 1</label>
                                        <input type="text" class="form-control" id="timeSlot1">
                                    </div>
                                    <div class="mb-3">
                                        <label for="timeSlot2" class="form-label">Time Slot 2</label>
                                        <input type="text" class="form-control" id="timeSlot2">
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>

                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Change Password Tab -->
                    <div id="password_tab" class="tab-pane fade">

                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Change Password</h5>
                                <div class="row">
                                    <div class="col-md-10 col-lg-6">
                                        <form>

                                            <div class="form-group">
                                                <label>New Password</label>
                                                <input type="password" class="form-control" name="newPassword"
                                                    id="newPassword">
                                            </div>
                                            <div class="form-group">
                                                <label>Confirm Password</label>
                                                <input type="password" class="form-control" name="confirmPassword"
                                                    id="confirmPassword">
                                            </div>
                                            <button class="btn btn-primary" type="button"
                                                onclick="changePassword()">Save Changes</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Change Password Tab -->

                </div>
            </div>
        </div>


    </div>
</div>
<!-- /Page Wrapper -->

</div>
<?php
include('./footer.php');
?>
<script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>

<script type="text/javascript">

    let selectedDates = []; // Global array to store selected dates and time slots

    function convertTimeTo12HourFormat(time24) {
        const [hours, minutes] = time24.split(':');
        const period = +hours >= 12 ? 'PM' : 'AM';
        const hour12 = (+hours % 12) || 12;
        return `${hour12}:${minutes} ${period}`;
    }




    (function () {
        // Initialize variables
        const style = document.createElement('style');
        style.textContent = `
    .booked {
        background-color: #d4edda; /* Light green background */
        color: #155724; /* Dark green text */
    }
    .selected {
        background-color: #ADD8E6; /* Light blue background for selected dates */
    }
    `;
        document.head.append(style);

        let currentYear = new Date().getFullYear();
        let currentMonth = new Date().getMonth();
        let selectedDate = '';
        let timeModalInstance;

        // Main unified function to generate the calendar and handle modal interactions
        function initializeCalendar() {
            generateCalendar(currentYear, currentMonth);

            // Add event listeners for Previous and Next buttons
            document.getElementById('prevMonth').addEventListener('click', function () {
                currentMonth--;
                if (currentMonth < 0) {
                    currentMonth = 11;
                    currentYear--;
                }
                generateCalendar(currentYear, currentMonth);
            });

            document.getElementById('nextMonth').addEventListener('click', function () {
                currentMonth++;
                if (currentMonth > 11) {
                    currentMonth = 0;
                    currentYear++;
                }
                generateCalendar(currentYear, currentMonth);
            });

            // Add event listener for modal close to clear input fields
            document.getElementById('timeModal').addEventListener('hide.bs.modal', function () {
                document.getElementById('timeSlot1').value = '';
                document.getElementById('timeSlot2').value = '';
            });
        }

        async function generateCalendar(year, month) {
            const calendar = document.getElementById('calendar');
            const today = new Date();
            const firstDay = new Date(year, month).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            const monthNames = [
                'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
            ];
            const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

            let table = `<table class="table table-bordered">`;
            table += `<thead><tr><th colspan="7" class="text-center">${monthNames[month]} ${year}</th></tr>`;
            table += `<tr>${dayNames.map(day => `<th>${day}</th>`).join('')}</tr></thead><tbody><tr>`;

            let dayCount = 0;

            // Empty cells before the start of the month
            for (let i = 0; i < firstDay; i++) {
                table += `<td></td>`;
                dayCount++;
            }

            try {
                const response = await fetchBookingInfo(year, month);
                const bookedDates = Array.isArray(response.bookedDates) ? response.bookedDates : []; // Ensure bookedDates is an array

                for (let day = 1; day <= daysInMonth; day++) {
                    if (dayCount % 7 === 0 && dayCount !== 0) {
                        table += `</tr><tr>`; // Start a new row every 7 days
                    }

                    const isToday = today.getDate() === day && today.getMonth() === month && today.getFullYear() === year;

                    // Convert to "DD MMM YYYY" format for comparison
                    const fullDate = `${String(day).padStart(2, '0')} ${monthNames[month]} ${year}`;

                    // Check if the date is booked
                    const isBooked = bookedDates.some(entry => entry.date === fullDate);

                    // Add CSS classes based on the date status (today, booked)
                    const bookedClass = isBooked ? 'booked' : '';
                    const todayClass = isToday ? 'today' : '';

                    // Build the table cell for the day
                    table += `<td class="${todayClass} ${bookedClass}" 
                  data-date="${fullDate}" 
                  onclick="openTimeModal('${fullDate}', ${month}, ${year})">${day}</td>`;

                    dayCount++;
                }

                // Add empty cells after the last day of the month to complete the final row
                while (dayCount % 7 !== 0) {
                    table += `<td></td>`;
                    dayCount++;
                }

                table += `</tr></tbody></table>`; // Close the table
                calendar.innerHTML = table; // Update the DOM with the new table

            } catch (error) {
                console.error('Error fetching booking info:', error); // Log errors in fetching data
            }
        }

        window.openTimeModal = async function (date, month, year) {
            selectedDate = date; // Store the selected date
            document.getElementById('selectedDate').textContent = date; // Update the displayed date in the modal header

            try {
                const response = await fetchBookingInfo(year, month); // Fetch booking info
                const selectedDayInfo = response.bookedDates.find(entry => entry.date === date); // Find booked info for the selected date

                // Extract time slots, defaulting to empty strings if they do not exist
                const timeSlot1 = selectedDayInfo?.slot1 || ''; // Use 'slot1' for the first time slot
                const timeSlot2 = selectedDayInfo?.slot2 || ''; // Use 'slot2' for the second time slot

                // Update the input fields with the time slots
                document.getElementById('timeSlot1').value = timeSlot1;
                document.getElementById('timeSlot2').value = timeSlot2;

                // Show the modal
                timeModalInstance = new bootstrap.Modal(document.getElementById('timeModal'));
                timeModalInstance.show();
            } catch (error) {
                console.error('Error fetching booking info:', error); // Log any errors that occur
            }
        };

        // Function to fetch both booked dates and booked timings from the server in a single API call
        async function fetchBookingInfo(year, month) {
            const id = $("#id").val();
            return $.ajax({
                url: 'fetch_booking_info.php',
                type: 'POST',
                data: { id: id, year: year, month: month + 1 }, // Use month + 1 to send the correct month
                dataType: 'json'
            }).then(response => response).catch(error => {
                console.error('Error fetching booking info:', error);
                return { bookedDates: [] }; // Return empty array in case of error
            });
        }

        

        // Initialize the calendar
        initializeCalendar();
    })();

    document.getElementById('updateScheduleBtn').addEventListener('click', updateSchedule);

    function updateSchedule() {
        const timeSlot1 = document.getElementById('timeSlot1').value;
        const timeSlot2 = document.getElementById('timeSlot2').value;
console.log(timeSlot1);

        const timeSlot12 = convertTimeTo12HourFormat(timeSlot1);

        const timeSlot22 = convertTimeTo12HourFormat(timeSlot2);

        // Check if the selected date already exists in the selectedDates array
        const existingEntry = selectedDates.find(entry => entry.date === selectedDate);
        if (existingEntry) {
            // Update the existing entry's time slots
            existingEntry.timeSlot1 = timeSlot12;
            existingEntry.timeSlot2 = timeSlot22;
        } else {
            // Add a new entry if it doesn't exist
            selectedDates.push({ date: selectedDate, timeSlot1: timeSlot12, timeSlot2: timeSlot22 });
        }

        const form = $('#scheduleForm')[0]; // Get the schedule form element
        const formData = new FormData(form); // Create a FormData object

        // Append selectedDates array to the FormData object
        selectedDates.forEach((entry, index) => {
            formData.append(`selectedDates[${index}][date]`, entry.date); // Append date
            formData.append(`selectedDates[${index}][timeSlot1]`, entry.timeSlot1); // Append first time slot
            formData.append(`selectedDates[${index}][timeSlot2]`, entry.timeSlot2); // Append second time slot
        });

        $.ajax({
            url: 'updateSchedule.php', // Target PHP script to handle update
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                console.log(response);
                alert('Schedule updated successfully!'); // Notify user of success
            },
            error: function (error) {
                console.error('Error updating schedule:', error); // Log errors in AJAX call
                alert('An error occurred while updating the schedule.'); // Notify user of error
            }
        });

        // Hide the modal after updating
        timeModalInstance.hide();
    }


    // Add event listener to the update button



    $(document).ready(function () {
        $(".timepicker").each(function () {
            $(this).timepicker({
                timeFormat: "h:mm p",
                interval: 30,
                minTime: "06",
                maxTime: "23:55pm",
                startTime: "01:00",
                dynamic: true,
                dropdown: true,
                scrollbar: false
            });
        });

        $(".timepicker").prop('disabled', true);
        // Handle row disable checkbox
        $('input[name^="disable"]').change(function () {
            var isChecked = $(this).is(':checked');
            $(this).closest('td').prev('td').find('input.timepicker').prop('disabled', isChecked);
        });
        $('input[name^="alldisable"]').change(function () {
            var isChecked = !$(this).is(':checked');
            $(this).closest('tr').find('input.timepicker').prop('disabled', !isChecked);
        });
    });



    function changePassword() {
        var id = $("#id").val();
        var newPassword = $("#newPassword").val();
        var confirmPassword = $("#confirmPassword").val();
        if (!newPassword) {
            toastr.error("Enter new password");
            return;
        }
        if (!confirmPassword) {
            toastr.error("Enter confirm password");
            return;
        }
        if (newPassword !== confirmPassword) {
            toastr.error("New and confirm passwords do not match", "Error");
            return;
        }
        $.ajax({
            type: "POST",
            url: "changePassword.php",
            data: { id: id, newPassword: newPassword },
            success: function (response) {
                var jsonData = JSON.parse(response);
                if (jsonData.status === "success") {
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                    toastr.success("Password changed successfully!");
                } else {
                    toastr.error("Error: " + response.message, "Error");
                }
            },
            error: function (error) {
                // Handle error
                toastr.error("Error changing password");
            }
        });
        closeChangePasswordModal();
    }






    function editDetails() {
        // Ensure jQuery is loaded

        // Create FormData object from the form
        const formElement = document.getElementById("clinicDetails");
        if (!formElement) {
            console.error("Form element not found.");
            return;
        }
        const formData = new FormData(formElement);

        $.ajax({
            type: "POST",
            url: "doctorEdit.php",
            dataType: "json",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                $("#addButton").addClass("loading");
            },
            success: function (response) {
                if (response.status === "success") {
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                    toastr.success("Doctor edited successfully!");
                } else {
                    toastr.error("Error: " + response.message, "Error");
                }
                $("#addButton").removeClass("loading");
            },
            error: function (xhr, status, error) {
                toastr.error(error);
            },
            complete: function () {
                $("#addButton").removeClass("loading");
                $("#addButton").val("Edit");
            },
        });
    }

</script>