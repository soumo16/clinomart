<?php
error_reporting(0);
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
$userId = $_SESSION["doctorId"] ;

$sql_qry = "SELECT * FROM doctors WHERE id = '$userId' AND status = 'active'";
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
                                    <button type="button" class="btn btn-info" id="saveTimeSlotsBtn">Save</button>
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

    (async function () {
    const style = document.createElement('style');
    style.textContent = `
    .booked {
        background-color: #d4edda;
        color: #155724;
    }
    .selected {
        background-color: #ADD8E6;
    }
`;
    document.head.append(style);

    let currentYear = new Date().getFullYear();
    let currentMonth = new Date().getMonth();
    let selectedDates = {}; // Object to store all booked dates and slots
    let timeModalInstance;

    function initializeCalendar() {
        generateCalendar(currentYear, currentMonth);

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

        document.getElementById('updateScheduleBtn').addEventListener('click', updateSchedule);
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

        for (let i = 0; i < firstDay; i++) {
            table += `<td></td>`;
            dayCount++;
        }

        // Fetch booking info and update calendar
        const bookedDates = await fetchBookingInfo(year, month);
        bookedDates.forEach(entry => {
            selectedDates[entry.date] = {
                slot1: entry.slot1 || '',
                slot2: entry.slot2 || ''
            };
        });

        for (let day = 1; day <= daysInMonth; day++) {
            if (dayCount % 7 === 0 && dayCount !== 0) {
                table += `</tr><tr>`;
            }

            const fullDate = `${day} ${monthNames[month]} ${year}`;
            const isBooked = selectedDates[fullDate] !== undefined;
            const bookedClass = isBooked ? 'booked' : '';
            const cellId = `date-${year}-${month + 1}-${day}`;

            table += `<td id="${cellId}" class="${bookedClass}" data-date="${fullDate}" 
            onclick="openTimeModal(this)">${day}</td>`;
            dayCount++;
        }

        while (dayCount % 7 !== 0) {
            table += `<td></td>`;
            dayCount++;
        }

        table += `</tr></tbody></table>`;
        calendar.innerHTML = table;
    }

    window.openTimeModal = function (element) {
        const date = element.getAttribute('data-date');
        console.log("Date clicked:", date); // Debugging

        document.getElementById('selectedDate').textContent = date;

        const timeSlot1 = selectedDates[date]?.slot1 || '';
        const timeSlot2 = selectedDates[date]?.slot2 || '';

        console.log("Time Slots:", timeSlot1, timeSlot2); // Debugging

        document.getElementById('timeSlot1').value = timeSlot1;
        document.getElementById('timeSlot2').value = timeSlot2;

        timeModalInstance = new bootstrap.Modal(document.getElementById('timeModal'));
        timeModalInstance.show();

        document.getElementById('saveTimeSlotsBtn').onclick = function () {
            const newSlot1 = document.getElementById('timeSlot1').value;
            const newSlot2 = document.getElementById('timeSlot2').value;

            console.log("Saving new slots:", newSlot1, newSlot2); // Debugging

            // Update or add the date in the selectedDates object
            if (selectedDates[date]) {
                // Update existing slots if the date already exists
                selectedDates[date] = { slot1: newSlot1, slot2: newSlot2 };
            } else {
                // Add the new date with the new slots
                selectedDates[date] = { slot1: newSlot1, slot2: newSlot2 };
            }

            timeModalInstance.hide();
            generateCalendar(currentYear, currentMonth);
        };
    };

    async function fetchBookingInfo(year, month) {
        const id = $("#id").val();
        return $.ajax({
            url: 'fetch_booking_info.php',
            type: 'POST',
            data: { id: id, year: year, month: month + 1 },
            dataType: 'json'
        }).then(response => response.bookedDates || []).catch(error => {
            console.error('Error fetching booking info:', error);
            return [];
        });
    }

    function updateSchedule() {
        const id = $("#id").val(); // Get the doctor ID
        const allDates = Object.keys(selectedDates).map(date => {
            const timeSlots = selectedDates[date];
            return {
                date: date,
                slot1: timeSlots.slot1 || '',
                slot2: timeSlots.slot2 || ''
            };
        });

        // Check if any dates have been selected
        if (allDates.length === 0) {
            alert("No dates with time slots have been selected for update.");
            return;
        }

        // Create the data object to send to the backend
        const dataToSend = {
            id: id,
            dates: allDates
        };

        // Send the AJAX request
        $.ajax({
            url: 'updateSchedule.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(dataToSend),
            success: function (response) {
                jsonData = JSON.parse(response);
                if (jsonData.status === "success") {
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                    toastr.success('Schedule updated successfully!');
                } else {
                    toastr.error('Failed to update schedule: ' + jsonData.message);
                }
            },
            error: function (error) {
                console.error('Error updating schedule:', error);
                alert('An error occurred while updating the schedule.');
            }
        });
    }

    initializeCalendar();
})();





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
        var id = <?php echo $_SESSION['doctorId']; ?>;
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
            url: "changePassword-doctor.php",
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