<?php
session_start();
include('header.php');
include_once("config/config.php");
include_once("sessionValidation.php");

$pendingClinics   = $conn->query("SELECT COUNT(*) c FROM clinics WHERE status='pending'")->fetch_assoc()['c'];
$approvedClinics  = $conn->query("SELECT COUNT(*) c FROM clinics WHERE status='approved'")->fetch_assoc()['c'];
$approvedDoctors  = $conn->query("SELECT COUNT(*) c FROM doctors WHERE status='approved'")->fetch_assoc()['c'];
$pendingDoctors   = $conn->query("SELECT COUNT(*) c FROM doctors WHERE status='pending'")->fetch_assoc()['c'];

?>

<style>
  .dash-widget-link {
    text-decoration: none;
    color: inherit;
    display: block;
  }

  .dash-widget-link:hover {
    text-decoration: none;
  }
</style>


<div class="page-wrapper">

  <div class="content container-fluid">

    <!-- Page Header -->
    <div class="page-header">
      <div class="row">
        <div class="col-sm-12">
          <h3 class="page-title">Welcome Admin!</h3>

        </div>
      </div>
    </div>
    <!-- /Page Header -->

    <div class="row">

      <!-- Pending Clinics -->
      <div class="col-xl-3 col-sm-6 col-12">
        <a href="onboardings/pendingClinics.php" class="dash-widget-link">
          <div class="card">
            <div class="card-body">
              <div class="dash-widget-header">
                <span class="dash-widget-icon text-warning border-warning">
                  <i class="fe fe-clock"></i>
                </span>
                <div class="dash-count">
                  <h3><?= $pendingClinics ?></h3>
                </div>
              </div>
              <div class="dash-widget-info">
                <h6 class="text-muted">Pending Clinics</h6>
                <div class="progress progress-sm">
                  <div class="progress-bar bg-warning w-50"></div>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Approved Clinics -->
      <div class="col-xl-3 col-sm-6 col-12">
        <a href="onboardings/viewOnboardings.php" class="dash-widget-link">
          <div class="card">
            <div class="card-body">
              <div class="dash-widget-header">
                <span class="dash-widget-icon text-success border-success">
                  <i class="fe fe-check-circle"></i>
                </span>
                <div class="dash-count">
                  <h3><?= $approvedClinics ?></h3>
                </div>
              </div>
              <div class="dash-widget-info">
                <h6 class="text-muted">Approved Clinics</h6>
                <div class="progress progress-sm">
                  <div class="progress-bar bg-success w-50"></div>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Approved Doctors -->
      <div class="col-xl-3 col-sm-6 col-12">
        <a href="doctor/approvedDoctors.php" class="dash-widget-link">
          <div class="card">
            <div class="card-body">
              <div class="dash-widget-header">
                <span class="dash-widget-icon text-primary border-primary">

                  <i class="fe fe-check-circle"></i>
                </span>
                <div class="dash-count">
                  <h3><?= $approvedDoctors ?></h3>
                </div>
              </div>
              <div class="dash-widget-info">
                <h6 class="text-muted">Approved Doctors</h6>
                <div class="progress progress-sm">
                  <div class="progress-bar bg-primary w-50"></div>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>

      <!-- Pending Doctors -->
      <div class="col-xl-3 col-sm-6 col-12">
        <a href="doctor/pendingDoctors.php" class="dash-widget-link">
          <div class="card">
            <div class="card-body">

              <div class="dash-widget-header">
                <span class="dash-widget-icon text-danger border-danger">
                  <i class="fe fe-clock"></i>
                </span>
                <div class="dash-count">
                  <h3><?= $pendingDoctors ?></h3>
                </div>
              </div>

              <div class="dash-widget-info">
                <h6 class="text-muted">Pending Doctors</h6>
                <div class="progress progress-sm">
                  <div class="progress-bar bg-danger w-50"></div>
                </div>
              </div>

            </div>
          </div>
        </a>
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
      currentDate: date
    };

    $.ajax({
      url: 'fetchData.php',
      type: 'POST',
      data: postData,
      dataType: 'json',
      success: function(response) {
        $("#applicationsToday").text(response.applicationsToday);
        $("#applicationsTotal").text(response.applicationsTotal);
        $("#onboardingsTotal").text(response.boardings);
        $("#excount").text(response.excount);

      },
      error: function(xhr, status, error) {
        console.error(xhr.responseText);
      }
    });
  }
</script>