<?php
include 'header.php';
?>
<section class="section section-search">
    <div class="container-fluid">
        <div class="banner-wrapper">
            <div class="banner-header text-center">
                <h1>Search Doctor, Make an Appointment</h1>
                <p>Discover the best doctors, clinic in the city nearest to you.</p>
            </div>

            <!-- Search -->
            <div class="search-box">
                <form action="./clinic_search.php">
                    <div class="form-group search-location">
                        <select class="form-control" id="area" required="">
                              <option value="">Choose area</option>
                            <option value="Alipurduar">Alipurduar</option>
                            <option value="Bankura">Bankura</option>
                            <option value="Birbhum">Birbhum</option>
                            <option value="Cooch Behar">Cooch Behar</option>
                            <option value="Dakshin Dinajpur">Dakshin Dinajpur</option>
                            <option value="Darjeeling">Darjeeling</option>
                            <option value="Hooghly">Hooghly</option>
                            <option value="Howrah">Howrah</option>
                            <option value="Jalpaiguri">Jalpaiguri</option>
                            <option value="Jhargram">Jhargram</option>
                            <option value="Kalimpong">Kalimpong</option>
                            <option value="Kolkata">Kolkata</option>
                            <option value="Malda">Malda</option>
                            <option value="Murshidabad">Murshidabad</option>
                            <option value="Nadia">Nadia</option>
                            <option value="North 24 Parganas">North 24 Parganas</option>
                            <option value="Paschim Bardhaman">Paschim Bardhaman</option>
                            <option value="Paschim Medinipur">Paschim Medinipur</option>
                            <option value="Purba Bardhaman">Purba Bardhaman</option>
                            <option value="Purba Medinipur">Purba Medinipur</option>
                            <option value="Purulia">Purulia</option>
                            <option value="South 24 Parganas">South 24 Parganas</option>
                            <option value="Uttar Dinajpur">Uttar Dinajpur</option>
                        </select>
                        <span class="form-text">Based on your Location</span>
                    </div>
                    <div class="form-group search-info">
                        <input type="text" class="form-control" placeholder="Search Doctors, Clinics, Categories, Specialist">
                        <span class="form-text">Ex : Homeopathy Or Urology</span>
                    </div>
                    <button type="button" class="btn btn-primary search-btn"><i class="fas fa-search"></i> <span>Search</span></button>
                </form>
            </div>
            <!-- /Search -->

        </div>
    </div>
</section>
<!-- /Home Banner -->
<!-- <img src="./banner.png" class="" alt="" style="width:100%;"> -->
<section class="section section-specialities" style="padding:20px !important;">
    <div class="container-fluid">

        <div class="row row-grid">
            <div class="col-md-6 col-lg-4 col-xl-4">
                <div class="profile-widget">
                    <div class="doc-img">
                        <a href="./clinic_search.php">
                            <img class="img-fluid" alt="User Image" src="./1.png">
                        </a>

                    </div>

                </div>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-4">
                <div class="profile-widget">
                    <div class="doc-img">
                        <a href="./clinic_search.php">
                            <img class="img-fluid" alt="User Image" src="./2.png">
                        </a>

                    </div>

                </div>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-4">
                <div class="profile-widget">
                    <div class="doc-img">
                        <a href="./clinic_search.php">
                            <img class="img-fluid" alt="User Image" src="./3.png">
                        </a>

                    </div>

                </div>
            </div>




        </div>
    </div>
</section>

<!-- Clinic and Specialities -->
<section class="section section-specialities">
    <div class="container-fluid">
        <div class="section-header text-center">
            <h2>Clinic and Specialities</h2>
            <p class="sub-title">
                Clinomart brings together trusted clinics and experienced doctors under one platform.

            </p>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-9">
                <!-- Slider -->
                <?php

                $query = "SELECT name, image_url FROM specialist WHERE status = 'active'";
                $result = mysqli_query($conn, $query);

                if ($result && mysqli_num_rows($result) > 0): ?>
                    <div class="specialities-slider slider">
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <!-- Slider Item -->
                            <div class="speicality-item text-center">
                                <div class="speicality-img">
                                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($row['name']); ?>">
                                    <span><i class="fa fa-circle" aria-hidden="true"></i></span>
                                </div>
                                <p><?php echo htmlspecialchars($row['name']); ?></p>
                            </div>
                            <!-- /Slider Item -->
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p>No specialities found.</p>
                <?php endif; ?>
                <!-- /Slider -->

            </div>
        </div>
    </div>
</section>
<!-- Clinic and Specialities -->





<!-- Popular Section -->
<section class="section section-doctor">


    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-4">
                <div class="section-header">
                    <h2>Associate Clinics</h2>
                    <p>Consult trusted doctors across Allopathy, Homeopathy, and Ayurveda</p>
                </div>
                <div class="about-content">
                    <p>
                        Clinomart makes healthcare simple and accessible. With just a few clicks,
                        patients can book appointments with qualified doctors from reputed clinics
                        across multiple specialities.
                    </p>
                    <p>
                        Whether you are seeking modern Allopathic treatments, holistic Homeopathy,
                        or traditional Ayurvedic care, our platform ensures a hassle-free booking
                        experience through the Clinomart website and mobile app.
                    </p>
                    <a href="./clinic_search.php">Book Now</a>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="doctor-slider slider">
                    <?php

                    // Fetch only the most recent approved clinics for slider
                    $query = "
    SELECT * 
    FROM clinics
    WHERE status = 'approved'
    ORDER BY date_created DESC 
    LIMIT 10
";
                    $result = mysqli_query($conn, $query);

                    if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <?php
                            $imagePath = !empty($row['clinicImg'])
                                ? './admin_panel/onboardings/inc/' . $row['clinicImg']
                                : 'https://img.freepik.com/premium-vector/store-shopping-front-cartoon_18591-43963.jpg?ga=GA1.1.857499716.1701782999&semt=ais_hybrid';

                            $isVerified = (!empty($row['verified']) && strtolower($row['verified']) === 'yes');
                            ?>
                            <!-- Clinic Widget -->
                            <div class="profile-widget">
                                <div class="doc-img">
                                    <a href="clinic-profile.php?dl=<?php echo base64_encode($row['clinicCode']); ?>">
                                        <img class="img-fluid img-thumbnail" alt="Clinic Image" src="<?php echo htmlspecialchars($imagePath); ?>">
                                    </a>
                                    <?php if ($isVerified): ?>
                                        <span class="fav-btn">
                                            <i class="fas fa-check-circle verified" style="color: green;" title="Verified Clinic"></i>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="pro-content">
                                    <h3 class="title">
                                        <a href="clinic-profile.php?dl=<?php echo base64_encode($row['clinicCode']); ?>">
                                            <?php echo htmlspecialchars($row['clinic_name']); ?>
                                        </a>
                                    </h3>
                                    <p class="speciality"><?php echo htmlspecialchars($row['category']); ?></p>
                                    <div class="rating">
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star filled"></i>
                                        <i class="fas fa-star"></i>
                                        <span class="d-inline-block average-rating">(17)</span>
                                    </div>
                                    <ul class="available-info">
                                        <li>
                                            <i class="fas fa-map-marker-alt"></i>
                                            <?php echo htmlspecialchars($row['addressLine1'] . ', ' . $row['city']); ?>
                                        </li>
                                        <li>
                                            <i class="far fa-clock"></i> Recently Added
                                        </li>
                                    </ul>
                                    <div class="row row-sm">
                                        <div class="col-6">
                                            <a href="clinic-profile.php?dl=<?php echo base64_encode($row['clinicCode']); ?>" class="btn view-btn">View Profile</a>
                                        </div>
                                        <div class="col-6">
                                            <a href="https://www.google.com/maps?q=<?php echo $row['latitude']; ?>,<?php echo $row['longitude']; ?>" class="btn book-btn">Location</a>
                                        
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Clinic Widget -->
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No recent clinics found.</p>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>


</section>
<!-- /Popular Section -->

<!-- Availabe Features -->
<section class="section section-features">
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-7">
                <div class="section-header">
                    <h2 class="mt-2">Why Choose Clinomart?</h2>
                    <p>Clinomart is designed to make healthcare simple, fast, and reliable. From booking appointments to connecting with trusted doctors, everything is just a tap away.</p>
                </div>
                <div class="features-slider slider">
                    <!-- Slider Item -->
                    <div class="feature-item text-center">
                        <img src="https://cdn-icons-png.flaticon.com/128/2664/2664669.png" class="img-fluid" alt="Feature">
                        <p>Easy Booking</p>
                    </div>
                    <!-- /Slider Item -->

                    <!-- Slider Item -->
                    <div class="feature-item text-center">
                        <img src="https://cdn-icons-png.flaticon.com/128/2721/2721291.png" class="img-fluid" alt="Feature">
                        <p>User-Friendly UI</p>
                    </div>
                    <!-- /Slider Item -->

                    <!-- Slider Item -->
                    <div class="feature-item text-center">
                        <img src="https://cdn-icons-png.flaticon.com/128/609/609437.png" class="img-fluid" alt="Feature">
                        <p>24/7 Availability</p>
                    </div>
                    <!-- /Slider Item -->

                    <!-- Slider Item -->
                    <div class="feature-item text-center">
                        <img src="https://cdn-icons-png.flaticon.com/128/4289/4289742.png" class="img-fluid" alt="Feature">
                        <p>Secure Payments</p>
                    </div>
                    <!-- /Slider Item -->

                    <!-- Slider Item -->
                    <div class="feature-item text-center">
                        <img src="https://cdn-icons-png.flaticon.com/128/9601/9601674.png" class="img-fluid" alt="Feature">
                        <p>Expert Doctors</p>
                    </div>
                    <!-- /Slider Item -->


                </div>

            </div>
            <div class="col-md-5 features-img text-center">
                <img src="./mockup.png" class="img-fluid" style="height: 400px;" alt="Feature">
            </div>
        </div>
    </div>
</section>
<!-- Availabe Features -->

<?php
include 'footer.php';
?>
<script>
    $(document).ready(function() {
        // Handle the search button click
        $('.search-btn').on('click', function(e) {
            e.preventDefault(); // Prevent default form submission
            performSearch(); // Perform the search
        });

        // Handle the Enter key press
        $(document).on('keydown', function(e) {
            if (e.keyCode === 13) { // If the Enter key is pressed
                e.preventDefault(); // Prevent form submission (if any)
                performSearch(); // Perform the search
            }
        });

        // Function to handle the search logic
        function performSearch() {
            // Get the selected area and entered search term
            const selectedArea = $('#area').val().trim();
            const searchTerm = $('.search-info input').val().trim();

            // Combine the data into a single object for encryption
            const data = JSON.stringify({
                area: selectedArea,
                term: searchTerm
            });

            // Encrypt the data using Base64 encoding
            const encryptedData = btoa(data);

            // Construct the new URL with encrypted data
            const formAction = `./clinic_search.php?dl=${encryptedData}`;

            // Redirect the user to the updated URL
            window.location.href = formAction;
        }
    });
</script>