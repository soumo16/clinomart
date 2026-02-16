<!DOCTYPE html>
<?php
session_start();
include('../header.php');
include_once("../../config/config.php");
include_once("../sessionValidation.php");
if (isset($_SESSION["clinic_useraccess"]) && $_SESSION["clinic_useraccess"] === "no") {
    header("Location: ../dashboard-clinic.php");
    exit();
}
$userId = $_SESSION["clinicId"];
?>
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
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
            <div class="row">
                <div class="col">
                    <h3 class="page-title">Add Doctor</h3>

                </div>
            </div>
        </div>
        <div class="card">

            <div class="card-body">
                <div class="row">
                    <div class="col-sm">
                        <form id="doctorForm">

                            <input type="text" class="form-control" name="userId" id="userId"
                                value="<?php echo $userId; ?>" hidden>
                            <div class="form-row">
                                <div class="col-md-4 mb-3">
                                    <label for="" id="toggleLabel"> Name</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="name" id="name" value="">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="" id="">Registration Id</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="regId" id="regId" placeholder=""
                                        value="">
                                </div>

                                <div class="col-md-4">
                                    <label for="" id="">Qualification</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="qualification" id="qualification"
                                        placeholder="" value="">
                                </div>


                            </div>
                            <div class="form-row">
                                <div class="col-md-4 mb-3">
                                    <label for="" id="">Contact Number</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="mobile" id="mobile" placeholder=""
                                        value="">
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="" id="">Username</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="username" id="username" placeholder=""
                                        value="">
                                </div>

                                <div class="col-md-4">
                                    <label for="" id="">Password</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="password" id="password" placeholder=""
                                        value="">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="col-md-4 mb-3">
                                    <label for="" id="toggleLabel">Contact Email</label><span
                                        style="color:red;">*</span>
                                    <input type="email" class="form-control" name="email" id="email" placeholder=""
                                        value="">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="address">Address</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="address" id="address" placeholder=""
                                        value="">
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label for="address">Speciality</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="speciality" id="speciality"
                                        placeholder="" value="">
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="address">Block Time</label><span style="color:red;">*</span>
                                    <input type="number" class="form-control" name="blockTime" id="blockTime"
                                        placeholder="" value="">
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="address">Fees</label><span style="color:red;">*</span>
                                    <input type="text" class="form-control" name="fees" id="fees" placeholder=""
                                        value="">
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="address">Image</label><span style="color:red;">*</span>
                                    <input type="file" class="form-control" name="image" id="image"
                                        placeholder="Upload image" value="">
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label for="bio">Bio</label><span style="color:red;">*</span>
                                    <textarea id="bio" name="bio" class="form-control"></textarea>
                                </div>



                            </div>


                            <div class="form-row">

                                <div id="calendar" class="calendar"></div>
                              

                            </div>


                            <!-- Modal for time entry -->
                            <div class="modal fade" id="timeModal" tabindex="-1" aria-labelledby="timeModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="timeModalLabel">Enter Time for <span
                                                    id="selectedDate"></span></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="doctorform">
                                                <div class="mb-3">
                                                    <label for="startTime" class="form-label">Time Slot 1</label>
                                                    <input type="time" class="form-control" id="timeSlot1" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="endTime" class="form-label">Time Slot 2</label>
                                                    <input type="time" class="form-control" id="timeSlot2" required>
                                                </div>
                                                <button type="button" class="btn btn-primary" onclick=""
                                                    id="addBtn">Add</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="col-md-12 w-100 mb-4" style="margin-top:31px;">
                                <button class="btn btn-success w-100" type="button" onclick="checkCount()"
                                    id="addButton">Add</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
        include('../footer.php');
        ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
        <script src="https://cdn.tiny.cloud/1/hrwjbctjyqabcbkyjn5vpdxg5ssfacuass8i3pf1ussse12h/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
        <script type="text/javascript">
            tinymce.init({
                selector: '#bio',
                plugins: 'advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker',
                toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link | print preview media fullpage | forecolor backcolor emoticons',
                autoresize_bottom_margin: 16,
                min_height: 400,
                menubar: false,
                setup: function(editor) {
                    editor.on('change', function(e) {
                        // var content = editor.getContent();
                        // updateFooterContent('update_left_format.php', editor.getContent(), '#status');
                        // $('#leftFooterContent').html(content);
                    });

                }
            });
            // Add this CSS class to your stylesheet or inline
            const style = document.createElement('style');
            style.textContent = `
    .booked {
        background-color: #d4edda; /* Light green background */
        color: #155724; /* Dark green text */
    }
`;
            document.head.append(style);

            let currentYear = new Date().getFullYear();
            let currentMonth = new Date().getMonth();
            let selectedDate = '';

            // Store selected dates and times
            const selectedDates = [];

            // Function to generate the calendar
            function generateCalendar(year, month) {
                const calendar = document.getElementById('calendar');
                const today = new Date();
                const firstDay = new Date(year, month).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();

                const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

                let table = `<table class="table table-bordered">`;

                // Month and navigation buttons
                table += `<thead>
            <tr>
                <th colspan="7" class="text-center">
                    <button class="btn btn-light" id="prevMonth">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    ${monthNames[month]} ${year}
                    <button class="btn btn-light" id="nextMonth">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </th>
            </tr>`;

                table += `<tr>${dayNames.map(day => `<th>${day}</th>`).join('')}</tr></thead><tbody><tr>`;

                let dayCount = 0;

                // Empty cells before the start of the month
                for (let i = 0; i < firstDay; i++) {
                    table += `<td></td>`;
                    dayCount++;
                }

                // Days of the month
                for (let day = 1; day <= daysInMonth; day++) {
                    if (dayCount % 7 === 0 && dayCount !== 0) {
                        table += `</tr><tr>`;
                    }

                    const isToday = today.getDate() === day && today.getMonth() === month && today.getFullYear() === year;
                    const fullDate = `${year}-${month + 1}-${day}`;

                    // Check if the date is already booked
                    const isBooked = selectedDates.some(entry => entry.date === fullDate);
                    const bookedClass = isBooked ? 'booked' : '';

                    table += `<td class="${isToday ? 'today' : ''} ${bookedClass}" data-date="${fullDate}" onclick="openTimeModal('${fullDate}')">${day}</td>`;
                    dayCount++;
                }

                // Empty cells after the last day of the month
                while (dayCount % 7 !== 0) {
                    table += `<td></td>`;
                    dayCount++;
                }

                table += `</tr></tbody></table>`;
                calendar.innerHTML = table;

                // Attach event listeners after rendering the calendar
                document.getElementById('prevMonth').addEventListener('click', function() {
                    currentMonth--;
                    if (currentMonth < 0) {
                        currentMonth = 11;
                        currentYear--;
                    }
                    generateCalendar(currentYear, currentMonth);
                });

                document.getElementById('nextMonth').addEventListener('click', function() {
                    currentMonth++;
                    if (currentMonth > 11) {
                        currentMonth = 0;
                        currentYear++;
                    }
                    generateCalendar(currentYear, currentMonth);
                });
            }

            // Event listeners for Previous and Next buttons

            // Open the modal when a date is clicked
            // Variable to hold the modal instance
            let timeModalInstance;

            // Open the modal when a date is clicked
            function openTimeModal(date) {
                selectedDate = date;
                document.getElementById('selectedDate').textContent = date;

                // Create the modal instance and store it
                timeModalInstance = new bootstrap.Modal(document.getElementById('timeModal'));

                // Show the modal
                timeModalInstance.show();
            }

            // Add event listener for modal close to clear input fields
            document.getElementById('timeModal').addEventListener('hide.bs.modal', function() {
                document.getElementById('timeSlot1').value = '';
                document.getElementById('timeSlot2').value = '';
            });

            // Generate calendar for the current month and year
            generateCalendar(currentYear, currentMonth);

            document.getElementById('addBtn').addEventListener('click', function(event) {
                event.preventDefault();

                const timeSlot1 = document.getElementById('timeSlot1').value;
                const timeSlot2 = document.getElementById('timeSlot2').value;

                if (timeSlot1 && timeSlot2) {
                    // Convert the 24-hour format times to 12-hour format with AM/PM
                    const timeSlot12 = convertTimeTo12HourFormat(timeSlot1);
                    const timeSlot22 = convertTimeTo12HourFormat(timeSlot2);

                    // Store the selected date and converted times in the array
                    selectedDates.push({
                        date: selectedDate,
                        timeSlot1: timeSlot12,
                        timeSlot2: timeSlot22
                    });

                    // Change the background color of the booked date
                    document.querySelector(`td[data-date="${selectedDate}"]`).style.backgroundColor = '#ADD8E6'; // Light blue

                    // Close the modal using the stored modal instance
                    timeModalInstance.hide();
                } else {
                    alert('Please select both start and end times.');
                }
            });

            // Function to convert 24-hour time to 12-hour format
            function convertTimeTo12HourFormat(time24) {
                const [hours, minutes] = time24.split(':');
                const period = +hours >= 12 ? 'PM' : 'AM';
                const hour12 = (+hours % 12) || 12; // Convert 0 hours to 12 for midnight
                return `${hour12}:${minutes} ${period}`;
            }

            $('#username').on('input', function() {
                // Get the value of the invoice number input
                var username = $(this).val();

                // Make an AJAX request to check if the invoice number exists
                $.ajax({
                    url: 'inc/check_username.php', // Replace with your server-side script
                    type: 'POST',
                    data: {
                        username: username
                    },
                    success: function(response) {
                        try {
                            var jsonResponse = JSON.parse(response);

                            if (jsonResponse.status === 'error') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Error checking username. Please try again.',
                                });
                            } else if (jsonResponse.exists) {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Username Exists',
                                    text: 'Username already exists. Please use a different one.',
                                });
                                // Clear the value of the input
                                $('#username').val('');
                            } else {
                                // Invoice number is unique, do nothing
                            }
                        } catch (error) {
                            console.error('Error parsing server response', error);
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error checking username. Please try again.',
                        });
                    }
                });
            });

            $('#mobile').on('input', function() {
                // Get the value of the invoice number input
                var mobile = $(this).val();

                // Make an AJAX request to check if the invoice number exists
                $.ajax({
                    url: 'inc/check_mobile.php', // Replace with your server-side script
                    type: 'POST',
                    data: {
                        mobile: mobile
                    },
                    success: function(response) {
                        try {
                            var jsonResponse = JSON.parse(response);

                            if (jsonResponse.status === 'error') {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Error checking username. Please try again.',
                                });
                            } else if (jsonResponse.exists) {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Mobile Number Exists',
                                    text: 'Mobile number already exists. Please use a different one.',
                                });
                                // Clear the value of the input
                                $('#mobile').val('');
                            } else {
                                // Invoice number is unique, do nothing
                            }
                        } catch (error) {
                            console.error('Error parsing server response', error);
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error checking username. Please try again.',
                        });
                    }
                });
            });


            function checkCount() {
                var id = $("#userId").val();
                $.ajax({
                    type: "POST",
                    url: "inc/checkLimit.php",
                    dataType: "json",
                    data: {
                        id: id,
                    },
                    beforeSend: function() {
                        //$('#addButton').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...').prop('disabled', true);
                    },
                    success: function(response) {
                        if (response.status === "success") {
                            validateForm();
                        } else if (response.status === "reached") {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Clinic Limit Reached!',
                                confirmButtonText: 'Ok',
                                cancelButtonText: 'No'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error(error);
                    },
                    complete: function() {
                        $("#addbutton").val("Edit");
                    },
                });
            }

            function validateForm() {
                const fields = [{
                        id: '#name',
                        name: 'Name'
                    },
                    {
                        id: '#regId',
                        name: 'Registration Id'
                    },
                    {
                        id: '#mobile',
                        name: 'Mobile'
                    },
                    {
                        id: '#email',
                        name: 'Email'
                    },
                    {
                        id: '#username',
                        name: 'Username'
                    },
                    {
                        id: '#password',
                        name: 'Password'
                    },
                    {
                        id: '#address',
                        name: 'Address'
                    },
                    {
                        id: '#qualification',
                        name: 'Qualification'
                    },
                    {
                        id: '#speciality',
                        name: 'Speciality'
                    }

                ];

                let allFieldsFilled = true;
                fields.forEach(field => {
                    const value = $(field.id).val().trim();

                    if (value.length === 0 || value === '0') {
                        toastr.error(`${field.name} is required`);
                        allFieldsFilled = false;
                    }
                });

                if (allFieldsFilled) {
                    otpSend();
                }
            }



            function otpSend() {

                Swal.fire({
                    title: "Sending OTP",
                    text: "Please wait...",
                    allowOutsideClick: false,
                    onBeforeOpen: () => {
                        Swal.showLoading();
                    },
                });
                var email = $("#email").val();
                $.ajax({
                    type: "POST",
                    url: "inc/otp_send.php",
                    dataType: "json",
                    data: {
                        email: email,
                    },
                    beforeSend: function() {
                        $("#otpButton").addClass("loading");
                    },
                    success: function(response) {
                        Swal.close();
                        $("#otpButton").removeClass("loading");
                        toastr.success("OTP sent successfully");
                        //response = JSON.parse(response);
                        var returnedOtp = response.otp;

                        Swal.fire({
                            title: 'Enter OTP',
                            input: 'text',
                            showCancelButton: true,
                            confirmButtonText: 'Submit',
                            cancelButtonText: 'Cancel',
                            inputValidator: (value) => {
                                if (!value) {
                                    return 'You need to enter the OTP!';
                                }
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                var enteredOTP = result.value;
                                if (enteredOTP == returnedOtp) {
                                    addDoctor();
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Incorrect OTP',
                                        text: 'Please try again with the correct OTP.',
                                        confirmButtonText: 'OK',
                                    });
                                }
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        Swal.close();
                        toastr.error("Error sending OTP: " + error);
                    }
                });
            }

            function addDoctor() {
                const form = $('#doctorForm')[0];
                const formData = new FormData(form);

                // Append selectedDates array to the FormData object
                selectedDates.forEach((entry, index) => {
                    formData.append(`selectedDates[${index}][date]`, entry.date);
                    formData.append(`selectedDates[${index}][timeSlot1]`, entry.timeSlot1);
                    formData.append(`selectedDates[${index}][timeSlot2]`, entry.timeSlot2);
                });

                $.ajax({
                    type: "POST",
                    url: "inc/add.php",
                    dataType: "json",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $('#addButton').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...').prop('disabled', true);
                    },
                    success: function(response) {
                        if (response.status === "Success") {
                            Swal.fire({
                                icon: 'success',
                                title: 'Registration successful!',
                                showCancelButton: false,
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload(); // Reload the page
                                }
                            });
                        } else {
                            alert("Error: " + response.message, "Error");
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error(error);
                    },
                    complete: function() {
                        $("#addButton").html("Add").prop('disabled', false);
                    },
                });
            }
        </script>