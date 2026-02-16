<?php
session_start();
date_default_timezone_set('Asia/Kolkata');
include('header.php');
include_once("../config/config.php");

$clinic_id = $_SESSION["clinic_userid"];
$today = date('Y-m-d');

// Fetch all doctors associated with the clinic
$doctorQuery = "
    SELECT 
        d.id, 
        CONCAT('Dr. ', d.firstName, ' ', d.lastName) AS doctor_name
    FROM doctors d
    JOIN clinic_mapping cm 
        ON d.id = cm.doctor_id
    WHERE 
        cm.clinic_id = '$clinic_id'
        AND d.status = 'approved'
        AND cm.discontinuestatus != 'Y'
        AND cm.status = 'active'
    ORDER BY d.firstName ASC
";


$doctorResult = $conn->query($doctorQuery);
?>
<style>
  .doctor-card {
    border-radius: 10px;
    overflow: hidden;
  }

  .schedule-day-card {
    border-radius: 8px;
    transition: transform 0.3s ease;
  }

  .schedule-day-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
  }

  .time-slot-group {
    padding: 15px;
    background-color: #f8f9fa;
    border-radius: 8px;
  }

  .slot-box {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 5px;
    font-weight: bold;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  }

  .slot-box.vip {
    background: linear-gradient(135deg, #28a745, #218838);
    border: 2px solid #ffc107;
  }
</style>
<canvas id="canvas34"></canvas>
<div class="page-wrapper">

  <div class="content container-fluid">
    <style>
      #canvas34 {
        overflow-y: hidden;
        overflow-x: hidden;
        position: absolute;
        z-index: 200;
        width: 100%;
        margin: 0;
        display: none;
      }
    </style>


    <script>
      document.addEventListener('DOMContentLoaded', function() {
        let W = window.innerWidth;
        let H = window.innerHeight;
        const canvas = document.getElementById("canvas34");
        const context = canvas.getContext("2d");
        const maxConfettis = 150;
        const particles = [];

        const possibleColors = [
          "DodgerBlue", "OliveDrab", "Gold", "Pink", "SlateBlue", "LightBlue",
          "Gold", "Violet", "PaleGreen", "SteelBlue", "SandyBrown", "Chocolate", "Crimson"
        ];

        function randomFromTo(from, to) {
          return Math.floor(Math.random() * (to - from + 1) + from);
        }

        function confettiParticle() {
          this.x = Math.random() * W; // x
          this.y = Math.random() * H - H; // y
          this.r = randomFromTo(11, 33); // radius
          this.d = Math.random() * maxConfettis + 11;
          this.color = possibleColors[Math.floor(Math.random() * possibleColors.length)];
          this.tilt = Math.floor(Math.random() * 33) - 11;
          this.tiltAngleIncremental = Math.random() * 0.07 + 0.05;
          this.tiltAngle = 0;

          this.draw = function() {
            context.beginPath();
            context.lineWidth = this.r / 2;
            context.strokeStyle = this.color;
            context.moveTo(this.x + this.tilt + this.r / 3, this.y);
            context.lineTo(this.x + this.tilt, this.y + this.tilt + this.r / 5);
            return context.stroke();
          };
        }

        let animationFrameId;

        function Draw() {
          context.clearRect(0, 0, W, window.innerHeight);

          for (var i = 0; i < maxConfettis; i++) {
            particles[i].draw();
          }

          let particle = {};
          let remainingFlakes = 0;
          for (var i = 0; i < maxConfettis; i++) {
            particle = particles[i];

            particle.tiltAngle += particle.tiltAngleIncremental;
            particle.y += (Math.cos(particle.d) + 3 + particle.r / 2) / 2;
            particle.tilt = Math.sin(particle.tiltAngle - i / 3) * 15;

            if (particle.y <= H) remainingFlakes++;

            if (particle.x > W + 30 || particle.x < -30 || particle.y > H) {
              particle.x = Math.random() * W;
              particle.y = -30;
              particle.tilt = Math.floor(Math.random() * 10) - 20;
            }
          }

          animationFrameId = requestAnimationFrame(Draw);
        }

        window.addEventListener(
          "resize",
          function() {
            W = window.innerWidth;
            H = window.innerHeight;
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
          },
          false
        );

        for (var i = 0; i < maxConfettis; i++) {
          particles.push(new confettiParticle());
        }

        canvas.width = W;
        canvas.height = H;

        function startConfetti() {
          Draw();
          setTimeout(function() {
            cancelAnimationFrame(animationFrameId);
            context.clearRect(0, 0, W, H);
            canvas.style.display = 'none';
          }, 3000); // Stop after 5 seconds
        }

        <?php if ($row_user['loginTimes'] == "1") : ?>
          canvas.style.display = 'block';
          startConfetti();
        <?php endif; ?>
      });
    </script>

    <!-- Page Header -->
    <div class="page-header">
      <div class="row">
        <div class="col-sm-12">
          <h3 class="page-title">Welcome Clinic!</h3>
          <ul class="breadcrumb">
            <li class="breadcrumb-item active">Dashboard</li>
          </ul>
        </div>
      </div>
    </div>
    <!-- /Page Header -->



    <div class="row">
      <?php if ($doctorResult->num_rows > 0): ?>
        <div class="col-md-12">
          <div class="accordion" id="doctorsAccordion">
            <?php
            $first = true; // <--- Track first item
            while ($doctor = $doctorResult->fetch_assoc()): ?>
              <?php

              $doctor_id = $doctor['id'];
              // Fetch doctor's schedules from today onwards
              $scheduleQuery = "SELECT id AS schedule_id, schedule_date, time_slots, slots, vip_slots 
                  FROM doctor_scheduling 
                  WHERE doctor_id = '$doctor_id' AND clinic_id = '$clinic_id'
                  AND schedule_date >= '$today'
                  ORDER BY schedule_date ASC";

              $scheduleResult = $conn->query($scheduleQuery);
              $schedules = [];

              while ($row = $scheduleResult->fetch_assoc()) {
                $date = $row['schedule_date'];
                $schedules[$date] = [
                  'schedule_id' => $row['schedule_id'],
                  'time_slots' => json_decode($row['time_slots'], true),
                  'slots' => $row['slots'],
                  'vip_slots' => $row['vip_slots'] ?? 2
                ];
              }
              ?>

              <div class="card doctor-accordion mb-3 shadow-sm">
                <div class="card-header bg-primary text-white <?= $first ? '' : 'collapsed' ?>"
                  id="heading<?= $doctor_id ?>"
                  data-toggle="collapse"
                  data-target="#collapse<?= $doctor_id ?>"
                  aria-expanded="<?= $first ? 'true' : 'false' ?>"
                  aria-controls="collapse<?= $doctor_id ?>">
                  <h4 class="mb-0 d-flex justify-content-between align-items-center">
                    <span>
                      <?= $doctor['doctor_name'] ?>
                      <span class="badge badge-light ml-2"><?= count($schedules) ?> schedule(s)</span>
                    </span>
                    <i class="fas fa-chevron-down"></i>
                  </h4>
                </div>

                <div id="collapse<?= $doctor_id ?>"
                  class="collapse <?= $first ? 'show' : '' ?>"
                  aria-labelledby="heading<?= $doctor_id ?>"
                  data-parent="#doctorsAccordion">
                  <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
                    <?php if (!empty($schedules)): ?>
                      <div class="row">
                        <?php foreach ($schedules as $date => $schedule): ?>
                          <div class="col-md-6 col-lg-6 mb-4">
                            <div class="card schedule-day-card h-100">
                              <div class="card-header <?= ($date == $today) ? 'bg-info' : 'bg-secondary' ?> text-white">
                                <h5 class="mb-0">
                                  <i class="fas fa-calendar-day"></i>
                                  <?= ($date == $today) ? 'Today' : date('l, d M Y', strtotime($date)) ?>
                                </h5>
                              </div>
                              <div class="card-body">
                                <?php if (!empty($schedule['time_slots'])): ?>
                                  <div class="time-slots-container">
                                    <?php foreach ($schedule['time_slots'] as $time_slot): ?>
                                      <div class="time-slot-group mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                          <?php
                                          $timeSlot = $time_slot;
                                          $scheduleDate = $date;
                                          $scheduleId = $schedule['schedule_id'];
                                          // Prepare base64 encoded btoa value: schedule_id|time_slot
                                          $btoa_val = base64_encode($scheduleId . '|' . $timeSlot);
                                          ?>

                                          <a href="booking-list.php?btoa=<?= urlencode($btoa_val) ?>" target="_blank" class="btn btn-danger btn-sm  mt-1 ">
                                            <i class="fas fa-calendar-check"></i> &nbsp; <?= date('h:i A', strtotime($time_slot)) ?> - Bookings
                                          </a>
                                          <small class="text-muted">
                                            <?= $schedule['slots'] ?> regular slots
                                          </small>
                                        </div>

                                        <!-- Regular Slots -->
                                        <div class="slot-boxes d-flex flex-wrap gap-2 mb-3">
                                          <?php



                                          // Get number of successful bookings for this time slot and schedule
                                          $bookingCountQuery = "SELECT status, date_created FROM booking_table 
                WHERE doctor_id = '$doctor_id' 
                AND clinic_id = '$clinic_id' 
                AND schedule_date = '$scheduleDate' 
                AND time_slot = '$timeSlot' 
                AND schedule_id = '$scheduleId'
                ORDER BY date_created ASC";

                                          $bookingResult = $conn->query($bookingCountQuery);

                                          $bookedCount = 0;
                                          $pendingCount = 0;

                                          $now = new DateTime('now', new DateTimeZone('Asia/Kolkata'));

                                          while ($booking = $bookingResult->fetch_assoc()) {
                                            $status = $booking['status'];
                                            $created = new DateTime($booking['date_created'], new DateTimeZone('Asia/Kolkata'));
                                            $interval = $now->getTimestamp() - $created->getTimestamp();

                                            if ($status == 'success') {
                                              $bookedCount++;
                                            } elseif ($status == 'pending' && $interval < 900) {
                                              $pendingCount++;
                                            }
                                          }

                                          $totalSlots = $schedule['slots'];

                                          for ($i = 1; $i <= $totalSlots; $i++) {
                                            if ($i <= $bookedCount) {
                                              $slotColor = 'bg-primary';
                                              $slotStatus = 'booked';
                                            } elseif ($i <= $bookedCount + $pendingCount) {
                                              $slotColor = 'bg-warning';
                                              $slotStatus = 'on hold';
                                            } else {
                                              $slotColor = 'bg-success';
                                              $slotStatus = 'available';
                                            }
                                          ?>
                                            <div class="slot-box text-white mx-2 <?= $slotColor ?>" title="Slot <?= $i ?> - <?= ucfirst($slotStatus) ?>">
                                              <?= $i ?>
                                            </div>
                                          <?php } ?>
                                        </div>

                                        <!-- View Booking Button -->

                                        <!-- VIP Slots -->
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                          <small class="text-muted">
                                            <?= $schedule['vip_slots'] ?> Emergency slots
                                          </small>
                                        </div>

                                        <div class="slot-boxes d-flex flex-wrap gap-2">
                                          <?php
                                          // Get VIP booking counts from emergency_booking_table
                                          $vipBookingQuery = "SELECT status, date_created FROM emergency_booking_table 
    WHERE doctor_id = '$doctor_id' 
    AND clinic_id = '$clinic_id' 
    AND schedule_date = '$scheduleDate' 
    AND time_slot = '$timeSlot' 
    AND schedule_id = '$scheduleId'
    ORDER BY date_created ASC";

                                          $vipResult = $conn->query($vipBookingQuery);

                                          $vipBookedCount = 0;
                                          $vipPendingCount = 0;

                                          $now = new DateTime('now', new DateTimeZone('Asia/Kolkata'));

                                          while ($vipBooking = $vipResult->fetch_assoc()) {
                                            $vipStatus = $vipBooking['status'];
                                            $vipCreated = new DateTime($vipBooking['date_created'], new DateTimeZone('Asia/Kolkata'));
                                            $vipInterval = $now->getTimestamp() - $vipCreated->getTimestamp();

                                            if ($vipStatus === 'success') {
                                              $vipBookedCount++;
                                            } elseif ($vipStatus === 'pending' && $vipInterval < 900) {
                                              $vipPendingCount++;
                                            }
                                          }

                                          $vipTotalSlots = $schedule['vip_slots'];

                                          for ($i = 1; $i <= $vipTotalSlots; $i++) {
                                            if ($i <= $vipBookedCount) {
                                              $vipColor = 'bg-primary';
                                              $vipStatus = 'booked';
                                            } elseif ($i <= $vipBookedCount + $vipPendingCount) {
                                              $vipColor = 'bg-warning';
                                              $vipStatus = 'on hold';
                                            } else {
                                              $vipColor = 'bg-success';
                                              $vipStatus = 'available';
                                            }
                                          ?>
                                            <div class="slot-box mx-2 text-white <?= $vipColor ?>"
                                              style="border: 2px solid gold;"
                                              title="Emergency Slot E-<?= $i ?> - <?= ucfirst($vipStatus) ?>"
                                              data-slot-no="E-<?= $i ?>"
                                              data-time-slot="<?= $timeSlot ?>"
                                              data-vip="1"
                                              data-schedule-id="<?= $scheduleId ?>"
                                              data-schedule-date="<?= $scheduleDate ?>"
                                              data-slot-status="<?= $vipStatus ?>">
                                              E-<?= $i ?>
                                            </div>
                                          <?php } ?>

                                        </div>


                                      </div>
                                    <?php endforeach; ?>
                                  </div>
                                <?php else: ?>
                                  <div class="alert alert-warning text-center py-2 mb-0">
                                    No time slots available
                                  </div>
                                <?php endif; ?>
                              </div>

                            </div>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    <?php else: ?>
                      <div class="alert alert-info text-center">
                        No upcoming schedules available for this doctor
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
          </div>
        </div>
      <?php else: ?>
        <div class="col-md-12">
          <div class="alert alert-danger text-center">
            No doctors found associated with your clinic
          </div>
        </div>
      <?php endif; ?>
    </div>

    <style>
      .doctor-accordion {
        border-radius: 8px;
        overflow: hidden;
      }

      .doctor-accordion .card-header {
        cursor: pointer;
        transition: background-color 0.3s;
      }

      .doctor-accordion .card-header:hover {
        background-color: #0069d9 !important;
      }

      .doctor-accordion .card-header h4 i {
        transition: transform 0.3s;
      }

      .doctor-accordion .card-header[aria-expanded="true"] h4 i {
        transform: rotate(180deg);
      }

      .schedule-day-card {
        border-radius: 8px;
        transition: transform 0.3s ease;
      }

      .schedule-day-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      }

      .time-slot-group {
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 8px;
      }

      .slot-box {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 5px;
        font-weight: bold;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      }
    </style>




  </div>
</div>
<!-- /Page Wrapper -->

</div>



<?php
include('footer.php');
?>

<script>
  $(document).ready(function() {
    fetchData();
  });

  function fetchData() {
    var date = new Date().toISOString().slice(0, 10);

    var postData = {
      currentDate: date // Specify a key for the currentDate
    };

    $.ajax({
      url: 'fetchData.php',
      type: 'POST',
      data: postData,
      dataType: 'json',
      success: function(response) {
        if (response.pack == 'trial pack') {
          $("#subStatus").addClass("bg-success");
        }
        $("#totalDoctors").text(response.totalDoctors);
        $("#activeDoctors").text(response.activeDoctors);

        $("#startDate").text("Start Date: " + response.startDate).css("color", "green");;
        $("#endDate").text("End Date: " + response.endDate).css("color", "red");
        $("#activationDate").text("Activation Date: " + response.startDate);
        $("#clinicName").text("Clinic Name: " + response.clinicName);
      },
      error: function(xhr, status, error) {
        // Handle errors here
        console.error(xhr.responseText);
      }
    });
  }
</script>