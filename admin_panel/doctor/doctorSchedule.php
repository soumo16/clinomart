<?php
session_start();
include('../header.php');
include_once("../config/config.php");
include_once("../sessionValidation.php");
$usertype = $_SESSION["inv_usertype"];
if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
    header("Location: ../dashboard-executive.php");
    exit();
}
$userId = $_SESSION["inv_executiveId"];
?>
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
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<div class="page-wrapper">

    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="/dashboard">
                                    <i class="fas fa-home"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="/doctors">Doctors</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Doctor Scheduling</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>



        <div class="card">
										<div class="card-body">
											<h4 class="card-title">Schedule Timings</h4>
											<div class="profile-box">
												<div class="row">

													<div class="col-lg-4">
														<div class="form-group">               
															<label>Timing Slot Duration</label>
															<select class="select form-control select2-hidden-accessible" data-select2-id="1" tabindex="-1" aria-hidden="true">
																<option>-</option>
																<option>15 mins</option>
																<option selected="selected" data-select2-id="3">30 mins</option>  
																<option>45 mins</option>
																<option>1 Hour</option>
															</select><span class="select2 select2-container select2-container--default" dir="ltr" data-select2-id="2" style="width: 100%;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-c84s-container"><span class="select2-selection__rendered" id="select2-c84s-container" role="textbox" aria-readonly="true" title="30 mins">30 mins</span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
														</div>
													</div>

												</div>     
												<div class="row">
													<div class="col-md-12">
														<div class="card schedule-widget mb-0">
														
															<!-- Schedule Header -->
															<div class="schedule-header">
															
																<!-- Schedule Nav -->
																<div class="schedule-nav">
																	<ul class="nav nav-tabs nav-justified">
																		<li class="nav-item">
																			<a class="nav-link" data-toggle="tab" href="#slot_sunday">Sunday</a>
																		</li>
																		<li class="nav-item">
																			<a class="nav-link active" data-toggle="tab" href="#slot_monday">Monday</a>
																		</li>
																		<li class="nav-item">
																			<a class="nav-link" data-toggle="tab" href="#slot_tuesday">Tuesday</a>
																		</li>
																		<li class="nav-item">
																			<a class="nav-link" data-toggle="tab" href="#slot_wednesday">Wednesday</a>
																		</li>
																		<li class="nav-item">
																			<a class="nav-link" data-toggle="tab" href="#slot_thursday">Thursday</a>
																		</li>
																		<li class="nav-item">
																			<a class="nav-link" data-toggle="tab" href="#slot_friday">Friday</a>
																		</li>
																		<li class="nav-item">
																			<a class="nav-link" data-toggle="tab" href="#slot_saturday">Saturday</a>
																		</li>
																	</ul>
																</div>
																<!-- /Schedule Nav -->
																
															</div>
															<!-- /Schedule Header -->
															
															<!-- Schedule Content -->
															<div class="tab-content schedule-cont">
															
																<!-- Sunday Slot -->
																<div id="slot_sunday" class="tab-pane fade">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slots</span> 
																		<a class="edit-link" data-toggle="modal" href="#add_time_slot"><i class="fa fa-plus-circle"></i> Add Slot</a>
																	</h4>
																	<p class="text-muted mb-0">Not Available</p>
																</div>
																<!-- /Sunday Slot -->

																<!-- Monday Slot -->
																<div id="slot_monday" class="tab-pane fade show active">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slots</span> 
																		<a class="edit-link" data-toggle="modal" href="#edit_time_slot"><i class="fa fa-edit mr-1"></i>Edit</a>
																	</h4>
																	
																	<!-- Slot List -->
																	<div class="doc-times">
																		<div class="doc-slot-list">
																			8:00 pm - 11:30 pm
																			<a href="javascript:void(0)" class="delete_schedule">
																				<i class="fa fa-times"></i>
																			</a>
																		</div>
																		<div class="doc-slot-list">
																			11:30 pm - 1:30 pm
																			<a href="javascript:void(0)" class="delete_schedule">
																				<i class="fa fa-times"></i>
																			</a>
																		</div>
																		<div class="doc-slot-list">
																			3:00 pm - 5:00 pm
																			<a href="javascript:void(0)" class="delete_schedule">
																				<i class="fa fa-times"></i>
																			</a>
																		</div>
																		<div class="doc-slot-list">
																			6:00 pm - 11:00 pm
																			<a href="javascript:void(0)" class="delete_schedule">
																				<i class="fa fa-times"></i>
																			</a>
																		</div>
																	</div>
																	<!-- /Slot List -->
																	
																</div>
																<!-- /Monday Slot -->

																<!-- Tuesday Slot -->
																<div id="slot_tuesday" class="tab-pane fade">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slots</span> 
																		<a class="edit-link" data-toggle="modal" href="#add_time_slot"><i class="fa fa-plus-circle"></i> Add Slot</a>
																	</h4>
																	<p class="text-muted mb-0">Not Available</p>
																</div>
																<!-- /Tuesday Slot -->

																<!-- Wednesday Slot -->
																<div id="slot_wednesday" class="tab-pane fade">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slots</span> 
																		<a class="edit-link" data-toggle="modal" href="#add_time_slot"><i class="fa fa-plus-circle"></i> Add Slot</a>
																	</h4>
																	<p class="text-muted mb-0">Not Available</p>
																</div>
																<!-- /Wednesday Slot -->

																<!-- Thursday Slot -->
																<div id="slot_thursday" class="tab-pane fade">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slots</span> 
																		<a class="edit-link" data-toggle="modal" href="#add_time_slot"><i class="fa fa-plus-circle"></i> Add Slot</a>
																	</h4>
																	<p class="text-muted mb-0">Not Available</p>
																</div>
																<!-- /Thursday Slot -->

																<!-- Friday Slot -->
																<div id="slot_friday" class="tab-pane fade">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slots</span> 
																		<a class="edit-link" data-toggle="modal" href="#add_time_slot"><i class="fa fa-plus-circle"></i> Add Slot</a>
																	</h4>
																	<p class="text-muted mb-0">Not Available</p>
																</div>
																<!-- /Friday Slot -->

																<!-- Saturday Slot -->
																<div id="slot_saturday" class="tab-pane fade">
																	<h4 class="card-title d-flex justify-content-between">
																		<span>Time Slots</span> 
																		<a class="edit-link" data-toggle="modal" href="#add_time_slot"><i class="fa fa-plus-circle"></i> Add Slot</a>
																	</h4>
																	<p class="text-muted mb-0">Not Available</p>
																</div>
																<!-- /Saturday Slot -->

															</div>
															<!-- /Schedule Content -->
															
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
        <!-- /Registrations -->

      



        <?php
        include('../footer.php');
        ?>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
            $.ajax({
                url: 'inc/fetchClinic.php',
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    const selectElement = $('#clinic');

                    // Populate the dropdown with options from the server
                    data.forEach(doctor => {
                        const option = $('<option>').val(doctor.id).text(doctor.name);
                        selectElement.append(option);
                    });
                },
                error: function(error) {
                    tostr.error('Error fetching product options:', error);
                }
            });


            $(document).ready(function() {
                $('#clinic').select2({
                    placeholder: "Select clinic",
                    allowClear: true
                });
            });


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

            $('#mobile').on('blur', function() {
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








            function generateRegId() {
                const firstName = document.getElementById('first-name').value.trim();
                const lastName = document.getElementById('last-name').value.trim();

                const firstNamePrefix = firstName.charAt(0).toUpperCase() || 'X'; // Default to 'X' if empty
                const lastNamePrefix = lastName.charAt(0).toUpperCase() || 'X'; // Default to 'X' if empty
                const randomNum = Math.floor(1000 + Math.random() * 9000); // Generate random 4-digit number

                const regId = `CM/${firstNamePrefix}${lastNamePrefix}/${randomNum}`;
                document.getElementById('reg-id').innerText = regId || 'Reg ID will be generated automatically';
            }

            function validateUsername() {
                const username = document.getElementById('username');
                const regex = /^[a-zA-Z0-9_]*$/; // Allows letters, numbers, and underscores only

                if (!regex.test(username.value)) {
                    username.classList.add('is-invalid');
                } else {
                    username.classList.remove('is-invalid');
                }
            }

            // Validate Phone Number and Aadhaar Number
            function validatePhoneOrAadhaar() {
                const phoneNumber = document.getElementById('phone-number');
                const aadhaarNumber = document.getElementById('aadhaar-number');
                const phoneRegex = /^\d{10}$/; // Exactly 10 digits
                const aadhaarRegex = /^\d{12}$/; // Exactly 12 digits

                if (phoneNumber.value && !phoneRegex.test(phoneNumber.value)) {
                    phoneNumber.classList.add('is-invalid');
                } else {
                    phoneNumber.classList.remove('is-invalid');
                }

                if (aadhaarNumber.value && !aadhaarRegex.test(aadhaarNumber.value)) {
                    aadhaarNumber.classList.add('is-invalid');
                } else {
                    aadhaarNumber.classList.remove('is-invalid');
                }

                // Trigger Swal and Modal if valid Aadhaar or Phone is entered
                if (
                    (phoneNumber.value && phoneRegex.test(phoneNumber.value)) ||
                    (aadhaarNumber.value && aadhaarRegex.test(aadhaarNumber.value))
                ) {
                    showFindingDoctorsLoader();
                }
            }

            // Show SweetAlert Loader and Bootstrap Modal
            function showFindingDoctorsLoader() {
                Swal.fire({
                    title: 'Finding Doctors...',
                    html: 'Please wait while we have found matching doctors.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                    timer: 2000, // Demo timer
                }).then(() => {
                    $('#doctorModal').modal('show'); // Open Bootstrap Modal
                });
            }
        </script>