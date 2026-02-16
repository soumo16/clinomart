<?php
session_start();
include('../header.php');
include_once("../config.php");
include_once("../sessionValidation.php");

?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.8.9/themes/base/jquery-ui.css" type="text/css" media="all" />
<style>
    #calendar-container {
        max-width: 1100px;
        margin: 40px auto;
    }

    .fc-daygrid-day:hover {
        background: #f0f0f0;
        cursor: pointer;
    }
</style>



<link href='src/jquery-customselect.css' rel='stylesheet' />

<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/themes/smoothness/jquery-ui.min.css"
    rel="stylesheet" type="text/css" />


<link href="
https://cdn.jsdelivr.net/npm/tui-calendar@1.15.3/dist/tui-calendar.min.css
" rel="stylesheet">
<div class="page-wrapper">
    <div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="scheduleModalLabel">Set Timings</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="scheduleForm">
                        <div id="timingFields">
                            <label>Time Slots (Max 3):</label>
                            <input type="time" class="form-control mb-2" name="timing[]" required>
                            <input type="time" class="form-control mb-2" name="timing[]">
                            <input type="time" class="form-control mb-2" name="timing[]">
                        </div>
                        <input type="hidden" id="selectedDate">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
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
            <div class="card-body">
                <!-- <div class="row mb-3">
                    <div style="text-align: center; margin-bottom: 10px;">
                        <label for="year">Year:</label>
                        <select id="year"></select>

                        <label for="month">Month:</label>
                        <select id="month">
                            <option value="1">January</option>
                            <option value="2">February</option>
                            <option value="3">March</option>
                            <option value="4">April</option>
                            <option value="5">May</option>
                            <option value="6">June</option>
                            <option value="7">July</option>
                            <option value="8">August</option>
                            <option value="9">September</option>
                            <option value="10">October</option>
                            <option value="11">November</option>
                            <option value="12">December</option>
                        </select>
                    </div>

                    <div id="calendar-container">
                        <div id="calendar"></div>
                    </div>
                </div> -->

                <!-- Calendar -->
                <div id="calendar"></div>
                <button id="addScheduleButton" style="margin-top: 20px;">Add Schedule</button>

                <!-- Modal -->
                <div class="modal fade" id="eventModal" tabindex="-1" role="dialog" aria-labelledby="eventModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="eventModalLabel">Add Schedule</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <label for="selectedDates">Selected Dates:</label>
                                <input type="text" id="selectedDates" readonly class="form-control" style="margin-bottom: 10px;">

                                <label for="time1">Time Slot 1:</label>
                                <input type="text" id="time1" class="form-control" style="margin-bottom: 10px;">

                                <label for="time2">Time Slot 2:</label>
                                <input type="text" id="time2" class="form-control" style="margin-bottom: 10px;">

                                <label for="time3">Time Slot 3:</label>
                                <input type="text" id="time3" class="form-control" style="margin-bottom: 10px;">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary" id="saveSchedule">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- Bootstrap Modal -->


    <?php
    include('../footer.php');
    ?>


    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/hrwjbctjyqabcbkyjn5vpdxg5ssfacuass8i3pf1ussse12h/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <!-- FullCalendar CSS -->

    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@4.2.0/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@4.2.0/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@4.2.0/main.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/core@4.2.0/main.min.css" rel="stylesheet" />
    <!-- jQuery (Latest Version) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let calendarEl = document.getElementById('calendar');
            let selectedDates = new Set(); // To store selected dates
            let isCtrlPressed = false; // To track if Ctrl is pressed

            // Event array
            let eventsArray = [{
                    title: 'Event 1',
                    start: '2024-07-20'
                },
                {
                    title: 'Event 2',
                    start: '2024-08-05',
                    end: '2024-08-07'
                },
                {
                    title: 'Event 3',
                    start: '2024-09-03'
                },
                {
                    title: 'Event 4',
                    start: '2024-10-05'
                }
            ];

            let calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 600,
                plugins: ['dayGrid', 'timeGrid', 'interaction'],
                selectable: true,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },

                // Handle date click
                dateClick: function(info) {
                    const dateStr = info.dateStr;

                    if (isCtrlPressed) {
                        // Toggle selection for Ctrl + Click
                        if (selectedDates.has(dateStr)) {
                            selectedDates.delete(dateStr);
                            info.dayEl.style.backgroundColor = ''; // Remove highlight
                        } else {
                            selectedDates.add(dateStr);
                            info.dayEl.style.backgroundColor = 'blue'; // Highlight in blue
                        }
                    } else {
                        // Single selection (without Ctrl)
                        // Clear all previously selected dates
                        selectedDates.forEach(date => {
                            const dayEl = calendar.getDateCell(date);
                            if (dayEl) dayEl.style.backgroundColor = ''; // Remove highlight
                        });
                        selectedDates.clear();

                        // Select the new date
                        selectedDates.add(dateStr);
                        info.dayEl.style.backgroundColor = 'blue'; // Highlight in blue
                    }
                },

                // Show event details on click
                eventClick: function(info) {
                    alert("Event: " + info.event.title);
                },

                // Load events from array
                events: eventsArray
            });

            calendar.render();

            // Track Ctrl key press
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Control') {
                    isCtrlPressed = true;
                }
            });

            document.addEventListener('keyup', function(e) {
                if (e.key === 'Control') {
                    isCtrlPressed = false;
                }
            });

            // Add Schedule Button Click
            document.getElementById('addScheduleButton').addEventListener('click', function() {
                if (selectedDates.size > 0) {
                    $('#selectedDates').val(Array.from(selectedDates).join(', '));
                    $('#eventModal').modal('show');
                } else {
                    alert('Please select at least one date by holding Ctrl and clicking on the dates.');
                }
            });

            // Save Schedule Button Click
            document.getElementById('saveSchedule').addEventListener('click', function() {
                const selectedDatesArray = Array.from(selectedDates);
                const time1 = document.getElementById('time1').value;
                const time2 = document.getElementById('time2').value;
                const time3 = document.getElementById('time3').value;

                console.log('Selected Dates:', selectedDatesArray);
                console.log('Time Slot 1:', time1);
                console.log('Time Slot 2:', time2);
                console.log('Time Slot 3:', time3);

                $('#eventModal').modal('hide');
            });

            // Initialize Flatpickr for time pickers
            flatpickr("#time1, #time2, #time3", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
            });
        });
    </script>