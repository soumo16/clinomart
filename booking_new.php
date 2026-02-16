<?php
include 'header.php';
include('config/config.php');
include_once './templates/login-check.php';
if (!isset($_SESSION['booking_doctor']) || empty($_SESSION['booking_doctor']) || !isset($_SESSION['booking_clinic'])) {
	// If not set, redirect to view_clinics.php
	echo "<script>window.location.href = 'clinic_search.php';</script>";
	exit;
}
$sql_qry = "select *,CONCAT('Dr. ', firstName, ' ', lastName) AS doctorName from doctors where id='" . $_SESSION['booking_doctor'] . "'";
$res1 = $conn->query($sql_qry);
if ($res1->num_rows > 0) {
	$row = $res1->fetch_assoc();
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

	.day-slot ul {
		display: flex;
		list-style: none;
		padding: 0;
		margin: 0;
		justify-content: center;
	}

	.day-slot li.left-arrow,
	.day-slot li.right-arrow {
		top: -20px !important;
	}

	.timing.disabled {

		/* Red */
		color: white;
		cursor: not-allowed;
		opacity: 0.7;
		border-radius: 5px;
		pointer-events: none;
		/* Optional: fully disable clicking */
	}

	.day-slot li {
		padding: 10px 15px;
		text-align: center;
		border: 1px solid #ddd;
		margin: 0 2px;
		min-width: 80px;
	}

	.day-slot li.left-arrow,
	.day-slot li.right-arrow {
		display: flex;
		align-items: center;
		justify-content: center;
		cursor: pointer;
	}

	.time-slot ul {
		display: flex;
		list-style: none;
		padding: 0;
		margin: 0;
		justify-content: center;
	}

	.time-slot li {
		padding: 10px;
		border: 1px solid #ddd;
		margin: 0 2px;
		min-width: 120px;
		text-align: center;
	}

	.timing {
		display: block;
		padding: 5px;
		margin: 5px 0;
		background: #f5f5f5;
		color: #333;
		text-decoration: none;
		border-radius: 4px;
	}

	.timing:hover,
	.timing.selected {
		background: #1a73e8;
		color: white;
	}

	.no-slots {
		color: #999;
		font-style: italic;
	}
</style>
<div class="breadcrumb-bar">
	<div class="container-fluid">
		<div class="row align-items-center">
			<div class="col-md-12 col-12">
				<nav aria-label="breadcrumb" class="page-breadcrumb">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="#">Home</a></li>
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
							<a href="doctor-profile.php?dl=<?php echo base64_encode($row['doctorCode']); ?>" class="booking-doc-img">
								<img src="./admin_panel/doctor/inc/<?php echo $row['doctorImg']; ?>" alt="User Image">
							</a>
							<div class="booking-info">
								<h4 class="doc-name"><a href="doctor-profile.php?dl=<?php echo base64_encode($row['doctorCode']); ?>"><?php echo $row['doctorName']; ?></a></h4>
								<h5> <?php echo htmlspecialchars($row['doctorCode']); ?><?php
																						// Assuming you have fetched the doctor's data into $row
																						$verified = $row['verified']; // Get the value of the 'verified' column

																						// Check if 'verified' column is not null and is 'yes'
																						if ($verified !== null && strtolower($verified) === 'yes') {
																							// Display the verified image if the condition is met
																							echo '<img src="https://cdn-icons-png.flaticon.com/128/6784/6784655.png" style="height:25px;" title="Verified" class="img-fluid" alt="Speciality">';
																						}
																						?></h5>
								<p class="doc-speciality"><?php echo $row['specialist']; ?></p>


							</div>
						</div>
					</div>

					<!-- Schedule Widget -->
					<div class="card booking-schedule schedule-widget">


						<div class="schedule-header">
							<div class="row">
								<div class="col-md-12">
									<!-- Day Slot -->
									<div class="day-slot">
										<ul>
											<li class="left-arrow" id="prev-week">
												<a href="#">
													<i class="fa fa-chevron-left"></i>
												</a>
											</li>
											<!-- Days will be populated by JavaScript -->
											<li class="right-arrow" id="next-week">
												<a href="#">
													<i class="fa fa-chevron-right"></i>
												</a>
											</li>
										</ul>
									</div>
									<!-- /Day Slot -->
								</div>
							</div>
						</div>

						<div class="schedule-cont">
							<div class="row">
								<div class="col-md-12">
									<!-- Time Slot -->
									<div class="time-slot">
										<ul class="clearfix" id="time-slots-container">
											<!-- Time slots will be populated by JavaScript -->
										</ul>
									</div>
									<!-- /Time Slot -->
								</div>
							</div>
						</div>




					</div>
					<!-- /Schedule Widget -->

					<!-- Submit Section -->
					<div class="submit-section proceed-btn text-right">
						<a href="#" class="btn btn-primary submit-btn">Confirm Slot</a>
					</div>
					<!-- /Submit Section -->

				</div>
			</div>
		</div>

	</div>
	<!-- /Page Content -->
	<?php
	include 'footer.php';
	?>

	<script>
		$(document).ready(function() {
			let currentWeekStart = getMonday(new Date());
			let today = new Date();
			today.setHours(0, 0, 0, 0); // Reset time part for accurate date comparison
			let selectedSlot = null;

			// Load initial schedule
			loadSchedule(currentWeekStart);

			// Navigation handlers
			$('#prev-week').click(function(e) {
				if ($(this).hasClass('disabled')) {
					e.preventDefault();
					return; // Do nothing
				}
				e.preventDefault();
				let newWeekStart = new Date(currentWeekStart);
				newWeekStart.setDate(newWeekStart.getDate() - 7);

				let newWeekEnd = new Date(newWeekStart);
				newWeekEnd.setDate(newWeekEnd.getDate() + 6);

				if (newWeekEnd >= today) {
					currentWeekStart = newWeekStart;
					loadSchedule(currentWeekStart);
				}
			});


			$('#next-week').click(function(e) {
				e.preventDefault();
				currentWeekStart = new Date(currentWeekStart);
				currentWeekStart.setDate(currentWeekStart.getDate() + 7);
				loadSchedule(currentWeekStart);
			});

			// Function to load schedule
			function loadSchedule(weekStart) {
				const dateStr = formatDate(weekStart);

				$.ajax({
					url: 'ajax/get_schedule.php',
					type: 'GET',
					data: {
						week_start: dateStr
					},
					dataType: 'json',
					success: function(response) {
						updateDaySlots(response.week_dates);
						updateTimeSlots(response);

						// Disable previous week button if this is the current week
						let weekEnd = new Date(response.week_dates[6]);
						if (weekEnd <= today) {
							$('#prev-week').addClass('disabled');
						} else {
							$('#prev-week').removeClass('disabled');
						}

					},
					error: function(xhr, status, error) {
						console.error("Error loading schedule:", error);
					}
				});
			}

			// Update day slots in the header
			function updateDaySlots(weekDates) {
				const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
				let daysHtml = '';

				weekDates.forEach((dateStr, index) => {
					const date = new Date(dateStr);
					const dayName = dayNames[date.getDay()];
					const dayNum = date.getDate();
					const month = getMonthName(date.getMonth());
					const year = date.getFullYear();

					daysHtml += `
                <li data-date="${dateStr}" class="${date < today ? 'past-date' : ''}">
                    <span>${dayName}</span>
                    <span class="slot-date">${dayNum} ${month} <small class="slot-year">${year}</small></span>
                </li>
            `;
				});

				$('.day-slot ul li:not(.left-arrow):not(.right-arrow)').remove();
				$(daysHtml).insertBefore('.day-slot ul li.right-arrow');
			}

			// Update time slots
			function getIndianTime() {
				let now = new Date();
				let utcOffset = now.getTimezoneOffset() * 60000;
				let istOffset = 5.5 * 60 * 60000;
				return new Date(now.getTime() + istOffset + utcOffset);
			}

			function updateTimeSlots(response) {
				const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
				let slotsHtml = '';
				let now = getIndianTime(); // Get current time
				let currentHour = now.getHours();
				let currentMinute = now.getMinutes();
				let today = getIndianTime();
				let todayStr = today.toISOString().slice(0, 10); // 'YYYY-MM-DD'
				let blockTime = parseInt(response.blockTime) || 0; // Block time in minutes

				response.week_dates.forEach((dateStr) => {
					const date = new Date(dateStr);
					const schedule = response.schedules[dateStr] || null;

					const isPastDate = dateStr < todayStr;

					slotsHtml += `<li data-date="${dateStr}" class="${isPastDate ? 'past-date' : ''}">`;

					if (schedule && schedule.time_slots && schedule.time_slots.length > 0) {
						schedule.time_slots.forEach(slotObj => {
							const time = slotObj.time;
							const availableSlots = parseInt(slotObj.slots);

							const [hour, minute] = time.split(':');
							const hour12 = hour > 12 ? hour - 12 : hour;
							const ampm = hour >= 12 ? 'PM' : 'AM';

							// Create the slot time without adding 5.5 hours (IST adjustment)
							let slotDateTime = new Date(dateStr + 'T' + time + ':00');

							let isPast = false;

							if (dateStr < todayStr) {
								isPast = true;
							} else if (dateStr === todayStr) {
								// Same day - check time
								if (parseInt(hour) < currentHour || (parseInt(hour) === currentHour && parseInt(minute) < currentMinute)) {
									isPast = true;
								}
							}

							let slotColor = availableSlots <= 2 ? 'red' : 'blue';
							let disabled = (availableSlots <= 0 || isPast) ? 'disabled' : '';

							// Calculate the difference in minutes
							let minutesDiff = Math.floor((slotDateTime - now) / 60000);

							if (minutesDiff < blockTime && minutesDiff >= 0 && dateStr === todayStr) {
								slotsHtml += `
                        <a class="timing disabled" href="#"
                            data-date="${dateStr}" data-time="${time}" onclick="return false;">
                            <span>${hour12}:${minute} ${ampm}</span>
                            <br>
                            <span style="color:red; font-size: 12px;">Booking Closed</span>
                        </a>
                    `;
							} else if (isPast) {
								// For past slots, do not show the slot count
								slotsHtml += `
                        <a class="timing disabled" href="#"
                            data-date="${dateStr}" data-time="${time}" onclick="return false;">
                            <span>${hour12}:${minute} ${ampm}</span>
                            <br>
                            <span style="color:red; font-size: 12px;"></span>
                        </a>
                    `;
							} else {
								slotsHtml += `
                        <a class="timing ${disabled}" href="#"
                            data-date="${dateStr}" data-time="${time}"
                            ${disabled ? 'onclick="return false;"' : ''}>
                            <span>${hour12}:${minute} ${ampm}</span>
                            <br>
                            <span style="color:${slotColor}; font-size: 12px;">
                                ${availableSlots > 0 ? availableSlots + ' slot' + (availableSlots > 1 ? 's' : '') + ' left' : 'No slots'}
                            </span>
                        </a>
                    `;
							}

						});
					} else {
						slotsHtml += `<span class="no-slots">No available slots</span>`;
					}

					slotsHtml += `</li>`;
				});

				$('#time-slots-container').html(slotsHtml);

				$('.timing').off('click').on('click', function(e) {
					e.preventDefault();

					if ($(this).hasClass('disabled')) {
						return false;
					}

					$('.timing').removeClass('selected');
					$(this).addClass('selected');

					selectedSlot = {
						date: $(this).data('date'),
						time: $(this).data('time')
					};
				});
			}




			$('.submit-btn').off('click').on('click', function(e) {
				e.preventDefault();

				if (!selectedSlot || !selectedSlot.date || !selectedSlot.time) {
					Swal.fire({
						icon: 'error',
						title: 'No Slot Selected',
						text: 'Please select a slot first!'
					});
					return;
				}

				// Format the selected date and time
				const selectedDate = new Date(selectedSlot.date);
				const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
				const dayName = dayNames[selectedDate.getDay()];
				const formattedDate = `${selectedDate.getDate().toString().padStart(2, '0')}/${(selectedDate.getMonth() + 1).toString().padStart(2, '0')}/${selectedDate.getFullYear()}`;

				const [hour, minute] = selectedSlot.time.split(':');
				const hour12 = (parseInt(hour) % 12) || 12;
				const ampm = parseInt(hour) >= 12 ? 'PM' : 'AM';
				const formattedTime = `${hour12}:${minute} ${ampm}`;

				Swal.fire({
					title: 'Confirm Slot?',
					text: `You have selected ${formattedDate} (${dayName}) at ${formattedTime}. Proceed?`,
					icon: 'question',
					showCancelButton: true,
					confirmButtonText: 'Yes, Confirm'
				}).then((result) => {
					if (result.isConfirmed) {
						// Show loading while sending the AJAX request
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

						$.ajax({
							url: 'ajax/confirm_slot.php',
							type: 'POST',
							data: {
								date: selectedSlot.date,
								time: selectedSlot.time
							},
							success: function(response) {
								let res = JSON.parse(response);

								if (res.status == 'success') {
									Swal.fire({
										icon: 'success',
										title: 'Slot Confirmed',
										text: 'Your booking has been confirmed!'
									}).then(() => {
										window.location.href = 'checkout.php';
									});
								} else if (res.status == 'error' && res.booking_no) {
									// If a pending booking exists
									Swal.fire({
										icon: 'warning',
										title: 'Booking Already Initiated',
										text: res.message,
										showCancelButton: true,
										confirmButtonText: 'Complete Booking',
										cancelButtonText: 'Cancel'
									}).then((result) => {
										if (result.isConfirmed) {
											// Redirect to checkout page to complete booking
											window.location.href = 'checkout.php';
											// Set the session booking number (This part may need to be handled in the backend or through an additional AJAX request)

										}
									});
								} else {
									Swal.fire({
										icon: 'error',
										title: 'Booking Failed',
										text: res.message
									});
								}
							},
							error: function() {
								Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
							}
						});


					}
				});
			});


			// Helper functions
			function getMonday(d) {
				d = new Date(d);
				const day = d.getDay();
				const diff = d.getDate() - day + (day === 0 ? -6 : 1); // adjust when day is Sunday
				return new Date(d.setDate(diff));
			}

			function formatDate(date) {
				const d = new Date(date);
				let month = '' + (d.getMonth() + 1);
				let day = '' + d.getDate();
				const year = d.getFullYear();

				if (month.length < 2) month = '0' + month;
				if (day.length < 2) day = '0' + day;

				return [year, month, day].join('-');
			}

			function getMonthName(monthIndex) {
				const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
				return months[monthIndex];
			}

		});
	</script>
