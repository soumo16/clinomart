<?php
include 'header.php';
?>

<style>
    /* Mission & Vision Cards */
    .mv-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 30px;
        height: 100%;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease;
    }

    .mv-card:hover {
        transform: translateY(-5px);
    }

    .mv-card h4 {
        margin-bottom: 15px;
        color: #0d6efd;
    }

    .mv-card p {
        color: #555;
        line-height: 1.7;
    }

    /* Director Cards */
    .director-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 35px 25px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .director-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.15);
    }

    /* BIGGER IMAGE */
    .director-card img {
        width: 220px;
        height: 220px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 20px;
        border: 5px solid #0d6efd;
    }

    /* Text styling */
    .director-card h5 {
        font-size: 20px;
        margin-bottom: 6px;
        font-weight: 600;
    }

    .director-card span {
        font-size: 15px;
        color: #0d6efd;
    }

    .contact-info {
        margin-top: 18px;
        font-size: 15px;
    }

    .contact-info p {
        margin: 6px 0;
        color: #555;
    }

    .contact-info i {
        color: #0d6efd;
        margin-right: 8px;
    }

    @media (max-width: 576px) {
        .director-card img {
            width: 180px;
            height: 180px;
        }
    }

    .company-info {
        background: linear-gradient(135deg, #5b21b6, #7c3aed);
        padding: 25px 20px;
        border-radius: 14px;
        color: #ffffff;
        box-shadow: 0 10px 30px rgba(124, 58, 237, 0.35);
    }

    .company-info h3,
    .company-info p {
        color: #ffffff;
    }
</style>

<div class="content">

    <!-- Mission & Vision -->
    <div class="container my-5">

        <!-- Company Info -->
        <div class="company-info mb-5 text-center">
            <h3 class="fw-bold mb-1">Swasthyadharaa Heath Tech LLP</h3>
            <p class=" mb-0">(LLP Identification No – ACI-1124)</p>
        </div>

        <!-- Mission & Vision -->
        <div class="text-center mb-5">
            <h2 class="fw-bold">Mission & Vision</h2>
            <p class="text-muted">Our purpose and direction</p>
        </div>

        <div class="row g-4">
            <!-- Mission -->
            <div class="col-md-6">
                <div class="mv-card">
                    <h4>Our Mission</h4>
                    <p>
                        We aim to simplify the health care journey through a trusted digital platform that ensures transparency,
                        accuracy, and convenience in finding the right medical professionals, booking appointments, and
                        accessing essential health information.
                    </p>
                </div>
            </div>

            <!-- Vision -->
            <div class="col-md-6">
                <div class="mv-card">
                    <h4>Our Vision</h4>
                    <p>
                        We aspire to set new standards in digital healthcare by promoting trust, accessibility,
                        and excellence in medical services.
                    </p>
                </div>
            </div>
        </div>

    </div>


    <!-- Directors Section -->
    <div class="container my-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Directors</h2>
            <p class="text-muted">Leadership behind our vision</p>
        </div>

        <div class="row g-4 justify-content-center">

            <!-- Director 1 -->
            <div class="col-md-5 col-lg-4">
                <div class="director-card">
                    <img src="assets/img/client.jpg" alt="Director 1">
                    <h5>Mr. Srikanta Kundu </h5>
                    <span>Director</span>

                    <div class="contact-info">
                        <p> DIN - 10690008</p>
                    </div>
                </div>
            </div>

            <!-- Director 2 -->
            <div class="col-md-5 col-lg-4">
                <div class="director-card">
                    <img src="assets/img/client.jpg" alt="Director 2">
                    <h5>MR. Dinobandhu Dey </h5>
                    <span>Director</span>

                    <div class="contact-info">
                        <p> DIN - 10690007</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>


<?php
include 'footer.php';
?>