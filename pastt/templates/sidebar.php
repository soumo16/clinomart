<?php
// Get the current script name
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<?php include_once './templates/login-check.php';
?>
<!-- Profile Sidebar -->
<div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">
    <div class="profile-sidebar">
        <div class="widget-profile pro-widget-content">
            <div class="profile-info-widget">
                <a href="#" class="booking-doc-img">
                    <img src="https://cdn-icons-png.flaticon.com/128/1430/1430453.png" alt="User Image">
                </a>
                <div class="profile-det-info">
                    <h3><?= htmlspecialchars($fname . ' ' . $lname); ?></h3>
                    <div class="patient-details">
                        <h5>
                            <i class="fas fa-birthday-cake"></i>
                            <?= htmlspecialchars(date("d M Y", strtotime($dob))) . ', ' . htmlspecialchars($age) . ' years'; ?>
                        </h5>
                        <h5 class="mb-0">
                            <i class="fas fa-map-marker-alt"></i>
                            <?= htmlspecialchars($address . ', ' . $city . ', ' . $state . ' - ' . $zipcode); ?>
                        </h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="dashboard-widget">
            <nav class="dashboard-menu">
                <ul>
                    <li class="<?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?> d-none">
                        <a href="./dashboard.php">
                            <i class="fas fa-columns"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="<?php echo ($currentPage == 'bookings.php') ? 'active' : ''; ?> d-none">
                        <a href="./bookings.php">
                            <i class="fas fa-hand-pointer"></i>
                            <span>Bookings</span>
                            <small class="unread-msg">23</small>
                        </a>
                    </li>
                    <li class="<?php echo ($currentPage == 'profile-settings.php') ? 'active' : ''; ?>">
                        <a href="./profile-settings.php">
                            <i class="fas fa-user-cog"></i>
                            <span>Profile Settings</span>
                        </a>
                    </li>
                    <li class="<?php echo ($currentPage == 'change-password.php') ? 'active' : ''; ?> d-none">
                        <a href="./change-password.php">
                            <i class="fas fa-lock"></i>
                            <span>Change Password</span>
                        </a>
                    </li>
                    <li class="d-none <?php echo ($currentPage == 'my-testimonials.php') ? 'active' : ''; ?> upcoming-feature">
                        <a href="#">
                            <i class="fas fa-comments"></i>
                            <span>My Reviews</span>
                        </a>
                    </li>

                    <li>
                        <a href="./logout.php">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
<!-- /Profile Sidebar -->