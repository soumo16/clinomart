<?php
session_start();
include('../header.php');
include_once("../config.php");
include_once("../sessionValidation.php");

?>
<style>
    .calendar {
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .calendar-header button {
        background: #007bff;
        color: white;
        border: none;
        padding: 5px 10px;
        cursor: pointer;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 5px;
    }

    .calendar-day {
        padding: 10px;
        text-align: center;
        border: 1px solid #ddd;
        cursor: pointer;
    }

    .calendar-day.selected {
        background-color: blue;
        color: white;
    }

    .calendar-day.disabled {
        color: #ccc;
        cursor: not-allowed;
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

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
                            <li class="breadcrumb-item active" aria-current="page">Manage Schedule</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <!-- /Page Header -->


        <div class="card">

            <div class="card-body"></div>
            <div class="calendar">
                <div class="calendar-header">
                    <button id="prevMonth" class="btn btn-primary">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <h2 id="currentMonthYear"></h2>
                    <button id="nextMonth" class="btn btn-primary">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

                <div class="calendar-grid" id="calendarGrid"></div>
            </div>


            <div class="container">
                <button class="btn btn-primary mb-2 w-100" id="addScheduleButton" style="margin-top: 20px;">Add Schedule</button>
            </div>


            <div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="eventModalLabel">Schedule Time</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3 d-none">
                                <label for="selectedDates" class="form-label"><strong>Selected Dates:</strong></label>
                                <input type="text" id="selectedDates" readonly class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="selectedDates" class="form-label"><strong>Selected Dates:</strong></label>
                                <input type="text" id="selectedDates2" readonly class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="time1" class="form-label"><strong>Time Slot 1:</strong></label>
                                <input type="time" id="time1" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="time2" class="form-label"><strong>Time Slot 2:</strong></label>
                                <input type="time" id="time2" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="time3" class="form-label"><strong>Time Slot 3:</strong></label>
                                <input type="time" id="time3" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button id="saveSchedule" class="btn btn-primary">Save</button>

                            <button id="closeModal" type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">Close</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Schedule Modal -->
            <div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Available Time Slots</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div id="scheduleModalBody" class="list-group">
                                <!-- Time slots will be dynamically inserted here -->
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
    <?php
    include('../footer.php');
    ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarGrid = document.getElementById('calendarGrid');
            const currentMonthYear = document.getElementById('currentMonthYear');
            const prevMonthButton = document.getElementById('prevMonth');
            const nextMonthButton = document.getElementById('nextMonth');
            const addScheduleButton = document.getElementById('addScheduleButton');
            const modalOverlay = document.getElementById('modalOverlay');
            const eventModal = document.getElementById('eventModal');
            const selectedDatesInput = document.getElementById('selectedDates');
            const selectedDates2 = document.getElementById('selectedDates2');
            const saveScheduleButton = document.getElementById('saveSchedule');
            const closeModalButton = document.getElementById('closeModal');

            let currentDate = new Date();
            let selectedDates = new Set();
            let isCtrlPressed = false;

            // Get today's date in YYYY-MM-DD format
            function getToday() {
                const today = new Date();
                return `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
            }
            const todayStr = getToday();

            // Render calendar
            // Render calendar with AJAX fetch
            function renderCalendar() {
                const year = currentDate.getFullYear();
                const month = currentDate.getMonth();
                const firstDay = new Date(year, month, 1);
                const lastDay = new Date(year, month + 1, 0);
                const daysInMonth = lastDay.getDate();
                const startingDay = firstDay.getDay();

                currentMonthYear.textContent = `${currentDate.toLocaleString('default', { month: 'long' })} ${year}`;
                calendarGrid.innerHTML = '';

                // **Add day names at the top**
                const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                dayNames.forEach(day => {
                    const dayNameCell = document.createElement('div');
                    dayNameCell.classList.add('calendar-day-name');
                    dayNameCell.textContent = day;
                    calendarGrid.appendChild(dayNameCell);
                });

                // Get doctor ID from URL and decode it
                const urlParams = new URLSearchParams(window.location.search);
                const encodedDoctorId = urlParams.get('dl');
                const doctorId = atob(encodedDoctorId); // Decode Base64

                // Fetch scheduled dates
                $.ajax({
                    url: "inc/fetchSchedules.php",
                    type: "POST",
                    data: {
                        doctor_id: doctorId,
                        year: year,
                        month: month + 1
                    },
                    dataType: "json",
                    success: function(response) {
                        let scheduledDates = response.schedules || {}; // { "YYYY-MM-DD": ["Time1", "Time2"] }

                        // **Add empty cells for the starting day**
                        for (let i = 0; i < startingDay; i++) {
                            const emptyCell = document.createElement('div');
                            emptyCell.classList.add('calendar-day', 'disabled');
                            calendarGrid.appendChild(emptyCell);
                        }

                        // **Add days of the month**
                        for (let i = 1; i <= daysInMonth; i++) {
                            const dayCell = document.createElement('div');
                            dayCell.classList.add('calendar-day');
                            dayCell.textContent = i;
                            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;

                            // **Disable past dates**
                            if (dateStr < todayStr) {
                                dayCell.classList.add('disabled');
                            } else {
                                // **Check if the date is selected**
                                if (selectedDates.has(dateStr)) {
                                    dayCell.classList.add('selected');
                                }

                                // **Add click event for selectable dates**
                                dayCell.addEventListener('click', () => handleDateClick(dateStr, dayCell));
                            }

                            // **Check if the date has scheduled slots**
                            if (scheduledDates[dateStr]) {
                                const calendarIcon = document.createElement('span');
                                calendarIcon.innerHTML = " 📅";
                                calendarIcon.classList.add('schedule-icon');
                                dayCell.appendChild(calendarIcon);

                                // **Open modal when clicking the calendar icon**
                                calendarIcon.addEventListener('click', function(event) {
                                    event.stopPropagation(); // Prevent triggering the parent cell's event

                                    let slots = scheduledDates[dateStr];



                                    // **Remove extra quotes and brackets from each slot**
                                    slots = slots.map(slot => slot.replace(/[\[\]"]+/g, '')); // Fix format


                                    // **Generate time slots with buttons**
                                    const formattedSlots = slots.map((slot, index) => `
    <div class="slot-item d-flex justify-content-between align-items-center p-2 border rounded mb-2 bg-light">
        <span><strong>Slot ${index + 1}:</strong> ${slot}</span>
        <div>
            <button class="btn btn-danger btn-sm me-2 cancel-slot" data-date="${dateStr}" data-time="${slot}" data-doctorid="${doctorId}">
                <i class="fas fa-times"></i> Cancel
            </button>
            <button class="btn btn-primary btn-sm reschedule-slot" data-date="${dateStr}" data-time="${slot}" data-doctorid="${doctorId}">
                <i class="fas fa-edit"></i> Reschedule
            </button>
        </div>
    </div>
`).join('');


                                    // **Show modal with formatted slots**
                                    document.getElementById('scheduleModalBody').innerHTML = formattedSlots;
                                    const scheduleModal = new bootstrap.Modal(document.getElementById('scheduleModal'));
                                    scheduleModal.show();

                                    // **Attach event listeners for cancel buttons**
                                    document.querySelectorAll('.cancel-slot').forEach(button => {
                                        button.addEventListener('click', function() {
                                            const date = this.getAttribute('data-date');
                                            const time = this.getAttribute('data-time');
                                            const doctorId = this.getAttribute('data-doctorid');

                                            Swal.fire({
                                                title: "Are you sure?",
                                                text: `Do you really want to cancel the slot on ${date} at ${time}?`,
                                                icon: "warning",
                                                showCancelButton: true,
                                                confirmButtonColor: "#d33",
                                                cancelButtonColor: "#3085d6",
                                                confirmButtonText: "Yes, Cancel it!",
                                                cancelButtonText: "No, Keep it"
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    cancelSlot(date, time, doctorId);

                                                }
                                            });

                                        });
                                    });


                                    // **Attach event listeners for reschedule buttons**
                                    document.querySelectorAll('.reschedule-slot').forEach(button => {
                                        button.addEventListener('click', function() {
                                            const prevDate = this.getAttribute('data-date');
                                            const prevTime = this.getAttribute('data-time');
                                            const doctorId = this.getAttribute('data-doctorid');

                                            // **Show Swal.fire modal with two options**
                                            Swal.fire({
                                                title: "Reschedule Slot",
                                                text: "Choose an option:",
                                                icon: "question",
                                                showDenyButton: true,
                                                showCancelButton: true,
                                                confirmButtonText: "Same Day Different Time",
                                                denyButtonText: "Different Day & Time",
                                                cancelButtonText: "Cancel"
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    // **Same Day Different Time**
                                                    Swal.fire({
                                                        title: "Select New Time",
                                                        input: "time",
                                                        inputLabel: "New Time",
                                                        showCancelButton: true,
                                                        inputValidator: (value) => {
                                                            if (!value) return "Time is required!";
                                                        }
                                                    }).then((newTime) => {
                                                        if (newTime.isConfirmed) {
                                                            rescheduleSlot(prevDate, prevTime, prevDate, newTime.value, "Same Day", doctorId);
                                                        }
                                                    });

                                                } else if (result.isDenied) {
                                                    // **Different Day & Time**
                                                    Swal.fire({
                                                        title: "Select New Date & Time",
                                                        html: `
                                                <input type="date" id="newDate" class="swal2-input" required>
                                                <input type="time" id="newTime" class="swal2-input" required>
                                            `,
                                                        showCancelButton: true,
                                                        preConfirm: () => {
                                                            let newDate = document.getElementById("newDate").value;
                                                            let newTime = document.getElementById("newTime").value;
                                                            if (!newDate || !newTime) {
                                                                Swal.showValidationMessage("Both Date and Time are required!");
                                                            }
                                                            return {
                                                                newDate,
                                                                newTime
                                                            };
                                                        }
                                                    }).then((newData) => {
                                                        if (newData.isConfirmed) {
                                                            rescheduleSlot(prevDate, prevTime, newData.value.newDate, newData.value.newTime, "Different Day & Time", doctorId);
                                                        }
                                                    });
                                                }
                                            });
                                        });
                                    });
                                });
                            }

                            function cancelSlot(date, time, doctorId) {

                                $.ajax({
                                    url: 'inc/cancelSchedule.php',
                                    type: 'POST',
                                    data: {
                                        date: date,
                                        time: time,
                                        doctor_id: doctorId
                                    },
                                    dataType: "json", // Expect JSON response
                                    success: function(response) {
                                        console.log("AJAX success response:", response); // Debugging
                                        if (response.success) {
                                            Swal.fire({
                                                title: "Canceled!",
                                                text: response.message,
                                                icon: "success",
                                                confirmButtonText: "OK"
                                            }).then(() => {
                                                location.reload(); // Refresh page after success
                                            });
                                        } else {
                                            Swal.fire("Error!", response.message, "error");
                                        }
                                    },
                                    error: function(xhr, status, error) {
                                        console.error("AJAX error:", error); // Debugging
                                        console.error("XHR Response:", xhr.responseText); // Show response
                                        Swal.fire("Error!", "Something went wrong. Please try again.", "error");
                                    }
                                });

                            }


                            // Function to send reschedule request
                            function rescheduleSlot(prevDate, prevTime, newDate, newTime, option, doctorId) {
    $.ajax({
        url: 'inc/rescheduleSchedule.php',
        type: 'POST',
        data: {
            prev_date: prevDate,
            prev_time: prevTime,
            new_date: newDate,
            new_time: newTime,
            option: option,
            doctor_id: doctorId
        },
        dataType: "json", // Expect JSON response
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    title: "Success!",
                    text: response.message,
                    icon: "success",
                    confirmButtonText: "OK"
                }).then(() => {
                    location.reload(); // Refresh to update slots
                });
            } else {
                Swal.fire("Error!", response.message, "error");
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            Swal.fire("Error", "Something went wrong!", "error");
        }
    });
}

                            calendarGrid.appendChild(dayCell);
                        }
                    },
                    error: function() {
                        console.error("Error fetching schedules.");
                    }
                });
            }



            // Handle date click
            function handleDateClick(dateStr, dayCell) {
                if (isCtrlPressed) {
                    // Toggle selection for Ctrl + Click
                    if (selectedDates.has(dateStr)) {
                        selectedDates.delete(dateStr);
                        dayCell.classList.remove('selected');
                    } else {
                        selectedDates.add(dateStr);
                        dayCell.classList.add('selected');
                    }
                } else {
                    // Single selection (without Ctrl)
                    // Clear all previously selected dates
                    document.querySelectorAll('.calendar-day.selected').forEach(cell => {
                        cell.classList.remove('selected');
                    });
                    selectedDates.clear();

                    // Select the new date
                    selectedDates.add(dateStr);
                    dayCell.classList.add('selected');
                }
            }


            // Track Ctrl key press
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Control') {
                    isCtrlPressed = true;
                }
            });

            document.addEventListener('keyup', (e) => {
                if (e.key === 'Control') {
                    isCtrlPressed = false;
                }
            });

            // Switch to previous month
            prevMonthButton.addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() - 1);
                renderCalendar();
            });

            // Switch to next month
            nextMonthButton.addEventListener('click', () => {
                currentDate.setMonth(currentDate.getMonth() + 1);
                renderCalendar();
            });

            // Open modal
            addScheduleButton.addEventListener('click', () => {
                if (selectedDates.size > 0) {
                    // Convert selected dates to dd/mm/yyyy format
                    const formattedDates = Array.from(selectedDates).map(date => {
                        let [year, month, day] = date.split('-');
                        return `${day}/${month}/${year}`;
                    });

                    selectedDatesInput.value = formattedDates.join(', ');
                    selectedDates2.value = formattedDates.join(', '); // Show formatted date in selectedDates2

                    // Open Bootstrap Modal
                    const eventModal = new bootstrap.Modal(document.getElementById('eventModal'));
                    eventModal.show();
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Date Selected',
                        text: 'Please select at least one date before proceeding!',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                }
            });



            // Close Modal (Bootstrap handles this automatically)
            closeModalButton.addEventListener('click', () => {
                const eventModal = bootstrap.Modal.getInstance(document.getElementById('eventModal'));
                if (eventModal) eventModal.hide();
            });

            // Save schedule
            // Save schedule
            saveScheduleButton.addEventListener('click', () => {
                const selectedDatesArray = Array.from(selectedDates);
                const time1 = document.getElementById('time1').value;
                const time2 = document.getElementById('time2').value;
                const time3 = document.getElementById('time3').value;

                if (selectedDatesArray.length === 0) {
                    Swal.fire("Error", "Please select at least one date.", "error");
                    return;
                }

                if (!time1 && !time2 && !time3) {
                    Swal.fire("Error", "Please enter at least one time slot.", "error");
                    return;
                }

                // Get doctor ID from URL and decode it
                const urlParams = new URLSearchParams(window.location.search);
                const encodedDoctorId = urlParams.get('dl');
                const doctorId = atob(encodedDoctorId); // Decode Base64

                // Prepare data for AJAX request
                const formData = {
                    doctor_id: doctorId,
                    selected_dates: selectedDatesArray,
                    time_slots: [time1, time2, time3].filter(slot => slot !== "") // Remove empty slots
                };

                // Send AJAX request
                $.ajax({
                    url: "inc/saveSchedule.php",
                    type: "POST",
                    data: formData,
                    dataType: "json",
                    success: function(response) {
                        if (response.status === "success") {
                            Swal.fire("Success", response.message, "success").then(() => {
                                location.reload(); // Reload page after successful insertion
                            });
                        } else {
                            Swal.fire("Error", response.message, "error");
                        }
                    },
                    error: function() {
                        Swal.fire("Error", "Something went wrong. Please try again.", "error");
                    }
                });

                // Close modal after sending request
                modalOverlay.classList.remove('show');
                eventModal.classList.remove('show');
            });

            // Initial render
            renderCalendar();
        });
    </script>