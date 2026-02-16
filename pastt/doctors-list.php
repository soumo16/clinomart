<?php
include 'header.php';
include('config/config.php');
$sql_qry = "select * from onboardings where id='" . $_GET['id'] . "'";
$res1 = $conn->query($sql_qry);
if ($res1->num_rows > 0) {
    $row1 = $res1->fetch_assoc();
}

?>
<div class="breadcrumb-bar">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-12 col-12">
                <nav aria-label="breadcrumb" class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index-2.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Available Doctors</li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title">Available Doctors</h2>
            </div>
        </div>
    </div>
</div>
<!-- /Breadcrumb -->

<!-- Page Content -->
<div class="content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar dct-dashbd-lft">

                <!-- Profile Widget -->
                <div class="card widget-profile pat-widget-profile">
                    <div class="card-body">
                        <div class="pro-widget-content">
                            <div class="profile-info-widget">
                                <a href="#" class="booking-doc-img">
                                    <img src="https://img.freepik.com/premium-photo/world-health-day-medical-banner-doctors-patients-modern-clinic-illustration_1037362-37576.jpg?ga=GA1.1.857499716.1701782999&semt=ais_user"
                                        alt="User Image">
                                </a>
                                <div class="profile-det-info">
                                    <h3><?php echo $row1["name"]; ?> </h3>
                                    <div class="patient-details">
                                        <h5><b>Clinic ID :</b> <?php echo $row1["registrationId"]; ?></h5>

                                    </div>
                                    <div class="doc-info-cont">

                                        <p class="doc-speciality">We are giving world-class homoeopathic treatment for
                                            lorem ipsum etc
                                        </p>
                                        <h5 class="doc-department"><img
                                                src="https://cdn-icons-png.flaticon.com/128/1328/1328653.png"
                                                class="img-fluid" alt="Speciality"><?php echo $row1["category"]; ?></h5>
                                        <div class="rating">
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star filled"></i>
                                            <i class="fas fa-star"></i>
                                            <span class="d-inline-block average-rating">(17)</span>
                                        </div>
                                        <div class="clinic-details">
                                            <p class="doc-location"><i
                                                    class="fas fa-map-marker-alt"></i><?php echo $row1["address"]; ?></p>
                                            <ul class="clinic-gallery">
                                                <li>
                                                    <a href="assets/img/features/feature-01.jpg"
                                                        data-fancybox="gallery">
                                                        <img src="assets/img/features/feature-01.jpg" alt="Feature">
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="assets/img/features/feature-02.jpg"
                                                        data-fancybox="gallery">
                                                        <img src="assets/img/features/feature-02.jpg" alt="Feature">
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="assets/img/features/feature-03.jpg"
                                                        data-fancybox="gallery">
                                                        <img src="assets/img/features/feature-03.jpg" alt="Feature">
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="assets/img/features/feature-04.jpg"
                                                        data-fancybox="gallery">
                                                        <img src="assets/img/features/feature-04.jpg" alt="Feature">
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="clinic-services">
                                            <span>Easy Booking</span>
                                            <span>Minimum Waiting</span>&nbsp;&nbsp;


                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- <div class="patient-info">
                            <ul>
                                <li>Phone <span>+1 952 001 8563</span></li>
                                <li>Age <span>38 Years, Male</span></li>
                                <li>Blood Group <span>AB+</span></li>
                            </ul>
                        </div> -->
                    </div>
                </div>
                <!-- /Profile Widget -->

                <!-- Last Booking -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Related Clinics</h4>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <div class="media align-items-center">
                                <div class="mr-3">
                                    <img alt="Image placeholder" src="assets/img/doctors/doctor-thumb-02.jpg"
                                        class="avatar  rounded-circle">
                                </div>
                                <div class="media-body">
                                    <h5 class="d-block mb-0">A Clinic </h5>
                                    <span class="d-block text-sm text-muted">Homeopathy</span>
                                    <div class="rating">
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star"></i>
                                        <span class="d-inline-block average-rating">(299)</span>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="list-group-item">
                            <div class="media align-items-center">
                                <div class="mr-3">
                                    <img alt="Image placeholder" src="assets/img/doctors/doctor-thumb-02.jpg"
                                        class="avatar  rounded-circle">
                                </div>
                                <div class="media-body">
                                    <h5 class="d-block mb-0">B Clinic </h5>
                                    <span class="d-block text-sm text-muted">Alapathy</span>
                                    <div class="rating">
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star "></i>
                                        <i class="fas fa-star"></i>
                                        <span class="d-inline-block average-rating">(10)</span>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <!-- /Last Booking -->

            </div>

            <div class="col-md-7 col-lg-8 col-xl-9 dct-appoinment">
                <div class="card">
                    <div class="card-body pt-0">
                        <div class="user-tabs">
                            <ul class="nav nav-tabs nav-tabs-bottom nav-justified flex-wrap">
                                <li class="nav-item">
                                    <a class="nav-link active" href="#pat_appointments" data-toggle="tab">Available
                                        Doctors</a>
                                </li>

                            </ul>
                        </div>
                        <div class="tab-content">

                            <!-- Appointment Tab -->
                            <div id="pat_appointments" class="tab-pane fade show active">
                                <div class="card card-table mb-0">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-center mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Doctor</th>
                                                        <th>Ratings</th>
                                                        <th>Specialization</th>
                                                        <th>Fees</th>
                                                        <th>Qualifaction</th>
                                                        <th>Status</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <?php
                                                // Database connection
                                                include('config/config.php');

                                                // Get the clinic ID from the URL
                                                $clinic_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

                                                // Fetch doctor data from the doctor table where clinic_id matches the provided id
                                                $sql = "SELECT * FROM doctor WHERE clinicId = $clinic_id";
                                                $result = $conn->query($sql);

                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        ?>
                                                        <tr>
                                                            <td>
                                                                <h2 class="table-avatar">
                                                                    <a href="doctor-profile.php?id=<?php echo $row['id']; ?>"
                                                                        class="avatar avatar-sm mr-2">
                                                                        <img class="avatar-img rounded-circle"
                                                                            src="./admin_panel/clinic/doctor/inc/<?php echo $row['image']; ?>"
                                                                            alt="User Image">
                                                                    </a>
                                                                    <a href="doctor-profile.php?id=<?php echo $row['id']; ?>">
                                                                        <?php echo $row['name']; ?>
                                                                        <span><?php echo $row['speciality']; ?></span>
                                                                    </a>
                                                                </h2>
                                                            </td>
                                                            <td>
                                                            <div class="rating">
                                                                <i class="fas fa-star filled"></i>
                                                                <i class="fas fa-star filled"></i>
                                                                <i class="fas fa-star filled"></i>
                                                                <i class="fas fa-star "></i>
                                                                <i class="fas fa-star"></i>
                                                                <span class="d-inline-block average-rating">(10)</span>
                                                            </div>
                                                            </td>
                                                            <td><?php echo $row['speciality']; ?></td>
                                                            <td>₹<?php echo $row['fees']; ?></td>
                                                            <td><?php echo $row['qualification']; ?></td>
                                                            <td><span
                                                                    class="badge badge-pill bg-success-light"><?php echo $row['status'] ? 'Available' : 'Not Available'; ?></span>
                                                            </td>
                                                            <td class="text-left">
                                                                <div class="table-action">
                                                                    <a href="booking.php?doctor_id=<?php echo $row['id']; ?>"
                                                                        class="btn btn-sm bg-success-light">
                                                                        <i class="fa fa-plus" aria-hidden="true"></i> &nbsp;Book
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='7'>No doctors found for this clinic.</td></tr>";
                                                }

                                                // Close the connection
                                                $conn->close();
                                                ?>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Appointment Tab -->

                            <!-- Prescription Tab -->
                            <div class="tab-pane fade" id="pres">
                                <div class="text-right">
                                    <a href="add-prescription.html" class="add-new-btn">Add Prescription</a>
                                </div>
                                <div class="card card-table mb-0">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-center mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Date </th>
                                                        <th>Name</th>
                                                        <th>Created by </th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>14 Nov 2019</td>
                                                        <td>Prescription 1</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-01.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Ruby Perrin
                                                                    <span>Dental</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>13 Nov 2019</td>
                                                        <td>Prescription 2</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-02.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Darren Elder
                                                                    <span>Dental</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                                <a href="edit-prescription.html"
                                                                    class="btn btn-sm bg-success-light">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                </a>
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-danger-light">
                                                                    <i class="far fa-trash-alt"></i> Delete
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>12 Nov 2019</td>
                                                        <td>Prescription 3</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-03.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Deborah Angel
                                                                    <span>Cardiology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>11 Nov 2019</td>
                                                        <td>Prescription 4</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-04.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Sofia Brient
                                                                    <span>Urology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>10 Nov 2019</td>
                                                        <td>Prescription 5</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-05.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Marvin Campbell
                                                                    <span>Dental</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>9 Nov 2019</td>
                                                        <td>Prescription 6</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-06.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Katharine Berthold
                                                                    <span>Orthopaedics</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>8 Nov 2019</td>
                                                        <td>Prescription 7</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-07.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Linda Tobin
                                                                    <span>Neurology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>7 Nov 2019</td>
                                                        <td>Prescription 8</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-08.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Paul Richard
                                                                    <span>Dermatology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>6 Nov 2019</td>
                                                        <td>Prescription 9</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-09.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. John Gibbs
                                                                    <span>Dental</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>5 Nov 2019</td>
                                                        <td>Prescription 10</td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-10.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Olga Barlow
                                                                    <span>Dental</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Prescription Tab -->

                            <!-- Medical Records Tab -->
                            <div class="tab-pane fade" id="medical">
                                <div class="text-right">
                                    <a href="#" class="add-new-btn" data-toggle="modal"
                                        data-target="#add_medical_records">Add Medical Records</a>
                                </div>
                                <div class="card card-table mb-0">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-center mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Date </th>
                                                        <th>Description</th>
                                                        <th>Attachment</th>
                                                        <th>Created</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><a href="booking.php">#MR-0010</a></td>
                                                        <td>14 Nov 2019</td>
                                                        <td>Dental Filling</td>
                                                        <td><a href="#">dental-test.pdf</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-01.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Ruby Perrin
                                                                    <span>Dental</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="booking.php">#MR-0009</a></td>
                                                        <td>13 Nov 2019</td>
                                                        <td>Teeth Cleaning</td>
                                                        <td><a href="#">dental-test.pdf</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-02.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Darren Elder
                                                                    <span>Dental</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                                <a href="edit-prescription.html"
                                                                    class="btn btn-sm bg-success-light"
                                                                    data-toggle="modal"
                                                                    data-target="#add_medical_records">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                </a>
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-danger-light">
                                                                    <i class="far fa-trash-alt"></i> Delete
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="booking.php">#MR-0008</a></td>
                                                        <td>12 Nov 2019</td>
                                                        <td>General Checkup</td>
                                                        <td><a href="#">cardio-test.pdf</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-03.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Deborah Angel
                                                                    <span>Cardiology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="booking.php">#MR-0007</a></td>
                                                        <td>11 Nov 2019</td>
                                                        <td>General Test</td>
                                                        <td><a href="#">general-test.pdf</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-04.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Sofia Brient
                                                                    <span>Urology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="booking.php">#MR-0006</a></td>
                                                        <td>10 Nov 2019</td>
                                                        <td>Eye Test</td>
                                                        <td><a href="#">eye-test.pdf</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-05.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Marvin Campbell
                                                                    <span>Ophthalmology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="booking.php">#MR-0005</a></td>
                                                        <td>9 Nov 2019</td>
                                                        <td>Leg Pain</td>
                                                        <td><a href="#">ortho-test.pdf</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-06.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Katharine Berthold
                                                                    <span>Orthopaedics</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="booking.php">#MR-0004</a></td>
                                                        <td>8 Nov 2019</td>
                                                        <td>Head pain</td>
                                                        <td><a href="#">neuro-test.pdf</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-07.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Linda Tobin
                                                                    <span>Neurology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="booking.php">#MR-0003</a></td>
                                                        <td>7 Nov 2019</td>
                                                        <td>Skin Alergy</td>
                                                        <td><a href="#">alergy-test.pdf</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-08.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Paul Richard
                                                                    <span>Dermatology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="booking.php">#MR-0002</a></td>
                                                        <td>6 Nov 2019</td>
                                                        <td>Dental Removing</td>
                                                        <td><a href="#">dental-test.pdf</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-09.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. John Gibbs
                                                                    <span>Dental</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="booking.php">#MR-0001</a></td>
                                                        <td>5 Nov 2019</td>
                                                        <td>Dental Filling</td>
                                                        <td><a href="#">dental-test.pdf</a></td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-10.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Olga Barlow
                                                                    <span>Dental</span></a>
                                                            </h2>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Medical Records Tab -->

                            <!-- Billing Tab -->
                            <div class="tab-pane" id="billing">
                                <div class="text-right">
                                    <a class="add-new-btn" href="add-billing.html">Add Billing</a>
                                </div>
                                <div class="card card-table mb-0">
                                    <div class="card-body">
                                        <div class="table-responsive">

                                            <table class="table table-hover table-center mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Invoice No</th>
                                                        <th>Doctor</th>
                                                        <th>Amount</th>
                                                        <th>Paid On</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <a href="invoice-view.html">#INV-0010</a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-01.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Ruby Perrin
                                                                    <span>Dental</span></a>
                                                            </h2>
                                                        </td>
                                                        <td>$450</td>
                                                        <td>14 Nov 2019</td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a href="invoice-view.html">#INV-0009</a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-02.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Darren Elder
                                                                    <span>Dental</span></a>
                                                            </h2>
                                                        </td>
                                                        <td>$300</td>
                                                        <td>13 Nov 2019</td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                                <a href="edit-billing.html"
                                                                    class="btn btn-sm bg-success-light">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                </a>
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-danger-light">
                                                                    <i class="far fa-trash-alt"></i> Delete
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a href="invoice-view.html">#INV-0008</a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-03.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Deborah Angel
                                                                    <span>Cardiology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td>$150</td>
                                                        <td>12 Nov 2019</td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a href="invoice-view.html">#INV-0007</a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-04.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Sofia Brient
                                                                    <span>Urology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td>$50</td>
                                                        <td>11 Nov 2019</td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a href="invoice-view.html">#INV-0006</a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-05.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Marvin Campbell
                                                                    <span>Ophthalmology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td>$600</td>
                                                        <td>10 Nov 2019</td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a href="invoice-view.html">#INV-0005</a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-06.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Katharine Berthold
                                                                    <span>Orthopaedics</span></a>
                                                            </h2>
                                                        </td>
                                                        <td>$200</td>
                                                        <td>9 Nov 2019</td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a href="invoice-view.html">#INV-0004</a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-07.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Linda Tobin
                                                                    <span>Neurology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td>$100</td>
                                                        <td>8 Nov 2019</td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a href="invoice-view.html">#INV-0003</a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-08.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Paul Richard
                                                                    <span>Dermatology</span></a>
                                                            </h2>
                                                        </td>
                                                        <td>$250</td>
                                                        <td>7 Nov 2019</td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a href="invoice-view.html">#INV-0002</a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-09.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. John Gibbs
                                                                    <span>Dental</span></a>
                                                            </h2>
                                                        </td>
                                                        <td>$175</td>
                                                        <td>6 Nov 2019</td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a href="invoice-view.html">#INV-0001</a>
                                                        </td>
                                                        <td>
                                                            <h2 class="table-avatar">
                                                                <a href="doctor-profile.php"
                                                                    class="avatar avatar-sm mr-2">
                                                                    <img class="avatar-img rounded-circle"
                                                                        src="assets/img/doctors/doctor-thumb-10.jpg"
                                                                        alt="User Image">
                                                                </a>
                                                                <a href="doctor-profile.php">Dr. Olga Barlow
                                                                    <span>#0010</span></a>
                                                            </h2>
                                                        </td>
                                                        <td>$550</td>
                                                        <td>5 Nov 2019</td>
                                                        <td class="text-right">
                                                            <div class="table-action">
                                                                <a href="booking.php"
                                                                    class="btn btn-sm bg-primary-light">
                                                                    <i class="fas fa-print"></i> Print
                                                                </a>
                                                                <a href="booking.php" class="btn btn-sm bg-info-light">
                                                                    <i class="far fa-eye"></i> View
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Billing Tab -->

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<?php
include 'footer.php';
?>