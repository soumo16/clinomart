<?php
session_start();
include('header.php');
include_once("config/config.php");
include_once("sessionValidation.php");
?>
<div class="page-wrapper">
			
            <div class="content container-fluid">
      
      <!-- Page Header -->
      <div class="page-header">
        <div class="row">
          <div class="col-sm-12">
            <h3 class="page-title">Welcome!</h3>
            <ul class="breadcrumb">
              <li class="breadcrumb-item active">Dashboard</li>
            </ul>
          </div>
        </div>
      </div>
      <!-- /Page Header -->
      
      <div class="row">
        <div class="col-xl-3 col-sm-6 col-12">
          <div class="card">
            <div class="card-body">
              <div class="dash-widget-header">
                <span class="dash-widget-icon text-primary border-primary">
                  <i class="fe fe-users"></i>
                </span>
                <div class="dash-count">
                <h3 id="onboardingsToday"></h3>
                </div>
              </div>
              <div class="dash-widget-info">
                <h6 class="text-muted">Total Booking</h6>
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
                <span class="dash-widget-icon text-warning border-warning">
                  <i class="fe fe-folder"></i>
                </span>
                <div class="dash-count">
                  <h3 id="onboardingsTotal"></h3>
                </div>
              </div>
              <div class="dash-widget-info">
                
                <h6 class="text-muted">Pending Bookings</h6>
                <div class="progress progress-sm">
                  <div class="progress-bar bg-warning w-50"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      
      </div>			
      </div>

<?php 
include ('footer.php');
?>