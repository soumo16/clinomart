<?php
include 'header.php';
include_once './templates/search-helpers.php';
?>

<?php

$ads = [];

// detect current page
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
//
$currentPage = ($currentPage === 'index') ? 'home' : $currentPage;

// basic escaping for safety
$currentPage = mysqli_real_escape_string($conn, $currentPage);

$sql = "
    SELECT file_path, ad_link, ad_format
    FROM advertisements
    WHERE ad_type = 'banner'
      AND ad_format IN ('image', 'video')
      AND status = 'active'
      AND FIND_IN_SET('$currentPage', pages)
    ORDER BY created_at DESC
    LIMIT 3
";

$res = mysqli_query($conn, $sql);

if (!$res) {
    die("Query failed: " . mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($res)) {
    $ads[] = $row;
}

?>


<style>
    .ads-wrapper {
        display: flex;
        flex-direction: column;
        gap: 20px;
        /* space between ads */
        margin: 25px 0;
        /* gap from top & bottom */
    }

    .ad-box {
        display: block;
        border-radius: 10px;
        overflow: hidden;
    }

    .ad-box img,
    .ad-box video {
        width: 100%;
        height: 100%;
        /* adjust if needed */
        object-fit: cover;
        border-radius: 10px;
        cursor: pointer;
    }


    .ad-box img:hover {
        transform: scale(1.03);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .ads-wrapper {
            grid-template-columns: 1fr;
        }
    }


    .clinic-booking a+a {
        margin-top: 4px;
    }

    /* Container for both sections */
    .clinic-info-sections {
        background-color: #f9fdfb;
        border: 1px solid #e3f2ed;
        border-radius: 10px;
        padding: 10px 15px;
    }

    /* Section Header */
    .section-header {
        display: flex;
        align-items: center;
        margin-bottom: 6px;
    }

    .section-icon {
        width: 18px;
        height: 18px;
        margin-right: 8px;
        opacity: 0.8;
    }

    .section-title {
        color: #00796b;
        font-size: 14px;
        font-weight: 500;
        letter-spacing: 0.3px;
    }

    /* Tag styling */
    .section-content {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .tag-badge {
        background: #e9f7f3;
        color: #00695c;
        border: 1px solid #b2dfdb;
        border-radius: 20px;
        padding: 4px 10px;
        font-size: 12px;
        transition: all 0.3s ease;
    }

    .tag-badge:hover {
        background: #b2dfdb;
        color: #004d40;
    }

    /* View more link */
    .view-more-link {
        color: #0288d1;
        font-size: 13px;
        text-decoration: none;
        font-weight: 500;
    }

    .view-more-link:hover {
        text-decoration: underline;
    }

    .doc-bio {
        position: relative;
        margin-top: 8px;
    }

    /* Show only first 5–6 lines of bio */
    .bio-preview {
        max-height: 7.5em;
        /* roughly 5–6 lines */
        overflow: hidden;
        position: relative;
        line-height: 1.4em;
    }

    /* Soft fade effect at bottom */
    .bio-preview::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 2em;
        background: linear-gradient(to bottom, rgba(255, 255, 255, 0), rgba(255, 255, 255, 1));
    }

    /* View More link */
    .view-more-link {
        color: #0288d1;
        font-size: 13px;
        text-decoration: none;
        font-weight: 500;
    }

    .view-more-link:hover {
        text-decoration: underline;
        color: #01579b;
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<style>
    .clinic-speciality-slider {
        padding: 20px 0;
    }

    .speciality-card {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 25px 15px;
        text-align: center;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    }

    .speciality-card:hover {
        background: #0d6efd;
        color: #fff;
        transform: translateY(-5px);
    }

    .search-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        border-bottom: 1px solid #eee;
    }

    .search-item:hover {
        background: #f8f9fa;
    }

    .search-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
    }

    .search-info strong {
        display: block;
        font-size: 14px;
    }

    .search-type {
        font-size: 12px;
        color: #777;
    }
</style>





<?php
$locationData = build_serviceable_locations($conn);
$locationsByState = $locationData['states'];
$cityToState = $locationData['city_to_state'];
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
                <form action="./doctor_search.php" method="GET" id="homeDoctorSearchForm">

                    <div class="form-group search-location" style="">
                        <select class="form-control mb-2" id="state" name="state" required>
                            <option value="">Select state first</option>
                            <?php foreach ($locationsByState as $stateName => $cities): ?>
                                <option value="<?= htmlspecialchars($stateName) ?>"><?= htmlspecialchars($stateName) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select class="form-control" id="area" name="city" required>
                            <option value="">Select city</option>
                        </select>
                        <span class="form-text">Select state and city for accurate results</span>
                    </div>

                    <div class="form-group search-info">
                        <input type="text"
                            class="form-control"
                            id="liveSearch"
                            name="q"
                            placeholder="Search Doctors, Clinics, Categories, Specialist"
                            autocomplete="off">
                        <span class="form-text">Ex : Homeopathy Or Urology</span>

                        <!-- Result Box -->
                        <div id="searchResult" class="search-result-box"></div>
                    </div>


                    <button type="submit" class="btn btn-primary search-btn">
                        <i class="fas fa-search"></i> <span>Search</span>
                    </button>


                </form>
            </div>
            <div id="doctorPreviewSection" class="mt-4" style="display:none;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="mb-0">Matching Doctors</h4>
                    <a id="showMoreDoctorsBtn" href="./doctor_search.php" class="btn btn-sm btn-outline-primary">Show More</a>
                </div>
                <div class="row" id="doctorPreviewContainer"></div>
                <div id="doctorPreviewEmpty" class="text-center text-muted py-3" style="display:none;">No doctors found for this search.</div>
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
                        <a href="./clinic_search.php?type=homeopathy">
                            <img class="img-fluid" alt="User Image" src="./1.png">
                        </a>


                    </div>

                </div>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-4">
                <div class="profile-widget">
                    <div class="doc-img">
                        <a href="./clinic_search.php?type=allopathy">
                            <img class="img-fluid" alt="User Image" src="./2.png">
                        </a>

                    </div>

                </div>
            </div>
            <div class="col-md-6 col-lg-4 col-xl-4">
                <div class="profile-widget">
                    <div class="doc-img">
                        <a href="./clinic_search.php?type=ayurveda">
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

                <!-- Clinic Speciality Slider -->
                <div class="swiper clinic-speciality-slider">
                    <div class="swiper-wrapper">

                        <div class="swiper-slide">
                            <a href="clinic_search.php?speciality=general" class="text-decoration-none">
                                <div class="speciality-card">General Medicine</div>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="clinic_search.php?speciality=cardiology" class="text-decoration-none">
                                <div class="speciality-card">Cardiology</div>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="clinic_search.php?speciality=neurology" class="text-decoration-none">
                                <div class="speciality-card">Neurology</div>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="clinic_search.php?speciality=orthopaedics" class="text-decoration-none">
                                <div class="speciality-card">Orthopaedics</div>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="clinic_search.php?speciality=dermatology" class="text-decoration-none">
                                <div class="speciality-card">Dermatology</div>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="clinic_search.php?speciality=ent" class="text-decoration-none">
                                <div class="speciality-card">ENT</div>
                            </a>
                        </div>

                    </div>

                    <!-- Navigation -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                <!-- /Clinic Speciality Slider -->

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
<!-- <script>
    $(document).ready(function() {

        $('.search-btn').on('click', function(e) {
            e.preventDefault();
            performSearch();
        });

        $(document).on('keydown', function(e) {
            if (e.keyCode === 13) {
                e.preventDefault();
                performSearch();
            }
        });

        function performSearch() {
            // 👉 Get selected AREA NAME (not ID)
            const selectedArea = $('#area option:selected').text().trim();

            // Search input
            const searchTerm = $('.search-info input').val().trim();

            const data = JSON.stringify({
                area: selectedArea,
                term: searchTerm
            });

            const encryptedData = btoa(data);

            window.location.href = `./clinic_search.php?dl=${encryptedData}`;
        }
    });
</script> -->

<script>
    $(document).ready(function() {
        const isLoggedIn = <?php echo (isset($_SESSION['login']) && $_SESSION['login'] === true) ? 'true' : 'false'; ?>;
        const locationsByState = <?php echo json_encode($locationsByState, JSON_UNESCAPED_UNICODE); ?>;
        const cityToState = <?php echo json_encode($cityToState, JSON_UNESCAPED_UNICODE); ?>;
        const citySelect = $('#area');
        const stateSelect = $('#state');
        const allCities = Object.keys(cityToState).sort((a, b) => a.localeCompare(b));

        function populateCities(stateName, selectedCity = '') {
            citySelect.empty().append('<option value="">Select city</option>');
            const cities = (!stateName || !locationsByState[stateName]) ? allCities : locationsByState[stateName];
            cities.forEach(function(city) {
                const isSelected = selectedCity && selectedCity === city ? 'selected' : '';
                citySelect.append(`<option value="${city}" ${isSelected}>${city}</option>`);
            });
        }

        stateSelect.on('change', function() {
            populateCities($(this).val());
        });

        citySelect.on('change', function() {
            const city = $(this).val();
            if (city && cityToState[city]) {
                stateSelect.val(cityToState[city]);
                populateCities(stateSelect.val(), city);
            }
        });

        populateCities('');

        function runDoctorPreviewSearch() {
            const state = stateSelect.val();
            const city = citySelect.val();
            const keyword = ($('#liveSearch').val() || '').trim();

            if (!state || !city) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Missing Selection', 'Please select state and city to get accurate result', 'warning');
                } else {
                    alert('Please select state and city to get accurate result');
                }
                if (!state) {
                    stateSelect.focus();
                } else {
                    citySelect.focus();
                }
                return;
            }

            $.ajax({
                url: 'ajax/home_doctor_preview.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    state: state,
                    city: city,
                    search: keyword
                },
                beforeSend: function() {
                    $('#doctorPreviewSection').show();
                    $('#doctorPreviewContainer').html('<div class="col-12 text-center py-3"><img src="loading.gif" alt="Loading" style="height:70px;"></div>');
                    $('#doctorPreviewEmpty').hide();
                },
                success: function(res) {
                    if (res && res.success) {
                        $('#showMoreDoctorsBtn').attr('href', res.show_all_url || './doctor_search.php');
                        if (res.count > 0) {
                            $('#doctorPreviewContainer').html(res.html || '');
                            // Hard clamp to 5 cards even if backend payload changes.
                            $('#doctorPreviewContainer > div').slice(5).remove();
                            $('#doctorPreviewEmpty').hide();
                        } else {
                            $('#doctorPreviewContainer').empty();
                            $('#doctorPreviewEmpty').show();
                        }
                    } else {
                        $('#doctorPreviewContainer').empty();
                        $('#doctorPreviewEmpty').show();
                    }
                },
                error: function() {
                    $('#doctorPreviewContainer').empty();
                    $('#doctorPreviewEmpty').show();
                }
            });
        }

        $('#homeDoctorSearchForm').on('submit', function(e) {
            e.preventDefault();
            const state = stateSelect.val();
            const city = citySelect.val();
            const keyword = ($('#liveSearch').val() || '').trim();

            if (!isLoggedIn) {
                const redirectUrl = './doctor_search.php?state=' + encodeURIComponent(state || '') +
                    '&city=' + encodeURIComponent(city || '') +
                    '&q=' + encodeURIComponent(keyword);
                window.location.href = redirectUrl;
                return;
            }
            runDoctorPreviewSearch();
        });

        $('#homeSearchResetBtn').on('click', function() {
            $('#liveSearch').val('');
            stateSelect.val('');
            populateCities('');
            citySelect.val('');
            $('#searchResult').hide().html('');
            $('#doctorPreviewContainer').empty();
            $('#doctorPreviewEmpty').hide();
            $('#doctorPreviewSection').hide();
        });

        $('#liveSearch').on('keyup', function() {
            let query = $(this).val().trim();

            if (query.length < 2) {
                $('#searchResult').hide().html('');
                return;
            }

            $.ajax({
                url: 'ajax/live_search.php',
                type: 'POST',
                data: {
                    query: query
                },
                success: function(data) {
                    $('#searchResult').html(data).show();
                }
            });
        });

        // hide on outside click
        $(document).on('click', function() {
            $('#searchResult').hide();
        });

    });
</script>


<script>
    var swiper = new Swiper(".clinic-speciality-slider", {
        slidesPerView: 4,
        spaceBetween: 20,
        loop: true,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            0: {
                slidesPerView: 1
            },
            576: {
                slidesPerView: 2
            },
            768: {
                slidesPerView: 3
            },
            992: {
                slidesPerView: 4
            }
        }
    });
</script>