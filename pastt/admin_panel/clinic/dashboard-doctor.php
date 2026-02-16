<?php
session_start();
include('header.php');
include_once("../config/config.php");
?>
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
          <h3 class="page-title">Welcome Doctor!</h3>
          <ul class="breadcrumb">
            <li class="breadcrumb-item active">Dashboard</li>
          </ul>
        </div>
      </div>
    </div>
    <!-- /Page Header -->

    <div class="row d-none">
      <div class="col-xl-3 col-sm-6 col-12">
        <div class="card">
          <div class="card-body">
            <div class="dash-widget-header">
              <span class="dash-widget-icon text-primary border-primary">
                <i class="fe fe-users"></i>
              </span>
              <div class="dash-count">
                <h3 id="totalDoctors"></h3>
              </div>
            </div>
            <div class="dash-widget-info">
              <h6 class="text-muted">Today Booking</h6>
              <div class="progress progress-sm">
                <div class="progress-bar bg-primary w-50"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-sm-6 col-12">
        <div class="card">
          <div class="card-body">
            <div class="dash-widget-header">
              <span class="dash-widget-icon text-success">
                <i class="fe fe-credit-card"></i>
              </span>
              <div class="dash-count">
                <h3 id="activeDoctors"></h3>
              </div>
            </div>
            <div class="dash-widget-info">

              <h6 class="text-muted">Active Patient</h6>
              <div class="progress progress-sm">
                <div class="progress-bar bg-success w-50"></div>
              </div>
            </div>
          </div>
        </div>
      </div>






    </div>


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