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
                            <li class="breadcrumb-item active" aria-current="page">Doctor Mapping</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>



        <!-- Basic Information -->
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Basic Information</h4>
                <div class="row form-row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="change-avatar">
                                <div class="profile-img">
                                    <img src="<?php echo $base_url; ?>assets/img/doctors/doctor-thumb-02.jpg" alt="User Image">
                                </div>
                                <div class="upload-img">
                                    <small id="reg-id" class="text-muted" style="font-weight: bold;">Reg ID will be generated automatically</small>

                                    <div class="change-photo-btn mt-2">
                                        <span><i class="fa fa-upload"></i> Upload Photo</span>
                                        <input type="file" class="upload">
                                    </div>

                                    <small class="form-text text-muted">Allowed JPG, GIF or PNG. Max size of 2MB</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="username" placeholder="Enter username" oninput="validateUsername()">
                            <div class="invalid-feedback">Username should not contain special characters.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="first-name" oninput="generateRegId()">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="last-name" oninput="generateRegId()">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Phone Number <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="phone-number" maxlength="10" placeholder="Enter phone number" oninput="validatePhoneOrAadhaar()">
                            <div class="invalid-feedback">Phone number should be exactly 10 digits.</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Gender</label>
                            <select class="form-control ">

                                <option>Male</option>
                                <option>Female</option>
                                <option>Others</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label>Date of Birth</label>
                            <input type="date" class="form-control datetimepicker">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Aadhaar Number <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="aadhaar-number" maxlength="12" placeholder="Enter Aadhaar number" oninput="validatePhoneOrAadhaar()">
                            <div class="invalid-feedback">Aadhaar number should be exactly 12 digits.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Basic Information -->

        <!-- About Me -->
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">About Doctor</h4>
                <div class="form-group mb-0">
                    <label>Biography</label>
                    <textarea id="bio" name="bio" class="form-control"></textarea>
                </div>
            </div>
        </div>
        <!-- /About Me -->



        <!-- Contact Details -->
        <div class="card contact-card">
            <div class="card-body">
                <h4 class="card-title">Contact Details</h4>
                <div class="row form-row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Address Line 1</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Address Line 2</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">City</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">State / Province</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Country</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Postal Code</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Contact Details -->

        <!-- Pricing -->
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Documents</h4>

                <div class="form-group mb-0">
                    <div id="pricing_select">
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="price_free" name="rating_option" class="custom-control-input" value="price_free" checked>
                            <label class="custom-control-label" for="price_free">Free</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="price_custom" name="rating_option" value="custom_price" class="custom-control-input">
                            <label class="custom-control-label" for="price_custom">Custom Price (per hour)</label>
                        </div>
                    </div>

                </div>

                <div class="row custom_price_cont" id="custom_price_cont" style="display: none;">
                    <div class="col-md-4">
                        <input type="text" class="form-control" id="custom_rating_input" name="custom_rating_count" value="" placeholder="20">
                        <small class="form-text text-muted">Custom price you can add</small>
                    </div>
                </div>

            </div>
        </div>
        <!-- /Pricing -->

        <!-- Services and Specialization -->
        <div class="card services-card">
            <div class="card-body">
                <h4 class="card-title">Services and Specialization</h4>
                <div class="form-group">
                    <label>Services</label>
                    <input type="text" data-role="tagsinput" class="input-tags form-control" placeholder="Enter Services" name="services" value="Tooth cleaning" id="services">
                    <small class="form-text text-muted">Note: Type & Press enter to add new services</small>
                </div>
                <div class="form-group">
                    <label>Specialization</label>
                    <input class="input-tags form-control" type="text" data-role="tagsinput" placeholder="Enter Specialization" name="specialist" value="Children Care,Dental Care" id="specialist">
                    <small class="form-text text-muted">Note: Type & Press enter to add new specialization</small>
                </div>
                <div class="form-group mb-0">
                    <label>Category</label>
                    <select class="form-control" name="category" id="category">
                        <option value="" disabled selected>Select Category</option>
                        <option value="Homeopathy">Homeopathy</option>
                        <option value="Allopathy">Allopathy</option>
                        <option value="Ayurveda">Ayurveda</option>
                    </select>
                    <small class="form-text text-muted">Note: Select the appropriate category</small>
                </div>
            </div>
        </div>
        <!-- /Services and Specialization -->


        <!-- Education -->
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Education</h4>
                <div class="education-info">
                    <div class="row form-row education-cont">
                        <div class="col-12 col-md-10 col-lg-11">
                            <div class="row form-row">
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="form-group">
                                        <label>Degree</label>
                                        <input type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="form-group">
                                        <label>College/Institute</label>
                                        <input type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="form-group">
                                        <label>Year of Completion</label>
                                        <input type="text" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="add-more">
                    <a href="javascript:void(0);" class="add-education"><i class="fa fa-plus-circle"></i> Add More</a>
                </div>
            </div>
        </div>
        <!-- /Education -->

        <!-- Experience -->
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Experience</h4>
                <div class="experience-info">
                    <div class="row form-row experience-cont">
                        <div class="col-12 col-md-10 col-lg-11">
                            <div class="row form-row">
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="form-group">
                                        <label>Hospital Name</label>
                                        <input type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="form-group">
                                        <label>From</label>
                                        <input type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="form-group">
                                        <label>To</label>
                                        <input type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="form-group">
                                        <label>Designation</label>
                                        <input type="text" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="add-more">
                    <a href="javascript:void(0);" class="add-experience"><i class="fa fa-plus-circle"></i> Add More</a>
                </div>
            </div>
        </div>
        <!-- /Experience -->

        <!-- Awards -->
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Awards</h4>
                <div class="awards-info">
                    <div class="row form-row awards-cont">
                        <div class="col-12 col-md-5">
                            <div class="form-group">
                                <label>Awards</label>
                                <input type="text" class="form-control">
                            </div>
                        </div>
                        <div class="col-12 col-md-5">
                            <div class="form-group">
                                <label>Year</label>
                                <input type="text" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="add-more">
                    <a href="javascript:void(0);" class="add-award"><i class="fa fa-plus-circle"></i> Add More</a>
                </div>
            </div>
        </div>
        <!-- /Awards -->

        <!-- Memberships -->
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Memberships</h4>
                <div class="membership-info">
                    <div class="row form-row membership-cont">
                        <div class="col-12 col-md-10 col-lg-5">
                            <div class="form-group">
                                <label>Memberships</label>
                                <input type="text" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="add-more">
                    <a href="javascript:void(0);" class="add-membership"><i class="fa fa-plus-circle"></i> Add More</a>
                </div>
            </div>
        </div>
        <!-- /Memberships -->

        <!-- Registrations -->
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Registrations</h4>
                <div class="registrations-info">
                    <div class="row form-row reg-cont">
                        <div class="col-12 col-md-5">
                            <div class="form-group">
                                <label>Registrations</label>
                                <input type="text" class="form-control">
                            </div>
                        </div>
                        <div class="col-12 col-md-5">
                            <div class="form-group">
                                <label>Year</label>
                                <input type="text" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="add-more">
                    <a href="javascript:void(0);" class="add-reg"><i class="fa fa-plus-circle"></i> Add More</a>
                </div>
            </div>
        </div>
        <!-- /Registrations -->

        <div class="submit-section submit-btn-bottom">
            <button type="submit" class="btn btn-primary submit-btn">Save Changes</button>
        </div>
        <div class="modal fade" id="doctorModal" tabindex="-1" role="dialog" aria-labelledby="doctorModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="doctorModalLabel">Matched Doctors</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- Doctor Card 1 -->
                            <div class="col-md-6 col-lg-6 col-xl-4">
                                <div class="card widget-profile pat-widget-profile">
                                    <div class="card-body">
                                        <div class="pro-widget-content">
                                            <div class="profile-info-widget">
                                                <a href="#" class="booking-doc-img">
                                                    <img src="<?php echo $base_url; ?>assets/img/doctors/doctor-thumb-04.jpg" alt="User Image">
                                                </a>
                                                <div class="profile-det-info">
                                                    <h3><a href="#">Richard Wilson</a></h3>
                                                    <div class="patient-details">
                                                        <h5><b>Doctor ID:</b> D0016</h5>
                                                        <h5 class="mb-0"><i class="fas fa-user-md"></i> Gender: Male</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row row-sm">
                                            <div class="col-6">
                                                <a href="#" style="background-color: #84C347;color:white;" class="btn view-btn" tabindex="0">View Profile</a>
                                            </div>
                                            <div class="col-6">
                                                <a href="#" style="background-color: #01cae4;color:white;" class="btn book-btn" tabindex="0">Select Doctor</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Doctor Card 2 -->
                            <div class="col-md-6 col-lg-6 col-xl-4">
                                <div class="card widget-profile pat-widget-profile">
                                    <div class="card-body">
                                        <div class="pro-widget-content">
                                            <div class="profile-info-widget">
                                                <a href="#" class="booking-doc-img">
                                                    <img src="<?php echo $base_url; ?>assets/img/doctors/doctor-thumb-05.jpg" alt="User Image">
                                                </a>
                                                <div class="profile-det-info">
                                                    <h3><a href="#">Charlene Reed</a></h3>
                                                    <div class="patient-details">
                                                        <h5><b>Doctor ID:</b> D0001</h5>
                                                        <h5 class="mb-0"><i class="fas fa-user-md"></i> Gender: Female</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row row-sm">
                                            <div class="col-6">
                                                <a href="#" style="background-color: #84C347;color:white;" class="btn view-btn" tabindex="0">View Profile</a>
                                            </div>
                                            <div class="col-6">
                                                <a href="#" style="background-color: #01cae4;color:white;" class="btn book-btn" tabindex="0">Select Doctor</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Create New Profile Button -->
                        <div class="text-center mt-4">
                            <a href="#" class="nav-link" data-dismiss="modal">Create New Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>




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