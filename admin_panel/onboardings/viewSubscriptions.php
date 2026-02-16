<?php
session_start();
include('../header.php');
include_once("../config/config.php");

if (isset($_SESSION["inv_useraccess"]) && $_SESSION["inv_useraccess"] === "no") {
    header("Location: ../dashboard-executive.php");
    exit();
}

$clinicId = $_GET['id'];

// First query using mysqli to fetch all subscriptions
$query = "SELECT * FROM subscription";
$result = mysqli_query($conn, $query);


$subscriptions = [];
while ($row = mysqli_fetch_assoc($result)) {
    $subscriptions[] = $row;
}





?>
<style>
    .custom-nav {
        text-align: center;
        margin-top: 10px;
    }

    .custom-prev,
    .custom-next {
        display: inline-block;
        cursor: pointer;
        padding: 10px 20px;
        margin: 0 10px;
    }

    .comp-sec-wrapper {
        background-color: #f8f9fa;
        padding: 40px 0;
    }

    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 10px;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        border-bottom: none;
        padding: 15px 10px;
    }

    .card-body {
        padding: 20px 10px;
    }

    .btn-success {
        background-color: #28a745;
        border: none;
        transition: background-color 0.3s ease;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .custom-nav {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .custom-nav button {
        width: 100px;
        height: 40px;
        font-size: 16px;
        transition: background-color 0.3s ease;
    }

    .custom-nav button:hover {
        background-color: #007bff;
        color: #fff;
    }

    .custom-border {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="page-wrapper">

    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-12">
                    <h3 class="page-title">View Subscriptions</h3>
                </div>
            </div>
        </div>

        <div class="comp-sec-wrapper py-5">
            <section class="comp-section">
                <div class="col-12">
                    <div class="comp-sec-wrapper py-5">
                        <section class="comp-section">
                            <div class="col-12">
                                <div id="subscriptionCardSlider" class="owl-carousel owl-theme">
                                    <?php
                                    foreach ($subscriptions as $subscription) {
                                        echo '<div class="item custom-border">';
                                        echo '    <div class="card flex-fill mx-2 shadow-sm border-0">';
                                        echo '        <div class="card-header bg-primary text-white text-center">';
                                        echo '            <h5 class="card-title mb-0">' . htmlspecialchars($subscription['name']) . '</h5>';
                                        echo '        </div>';
                                        echo '        <div class="card-body text-center">';
                                        echo '            <p class="card-text text-muted">' . htmlspecialchars($subscription['time']) . ' Days / ' . htmlspecialchars($subscription['trialPeriod']) . ' Day Trial</p>';
                                        echo '            <p class="card-text font-weight-bold">' . htmlspecialchars($subscription['amount']) . '/-</p>';

                                        echo '            <button type="button" class="btn btn-success" onclick="addSubscription(' . htmlspecialchars($subscription['id']) . ')">Buy Now</button>';

                                        echo '        </div>';
                                        echo '    </div>';
                                        echo '</div>';
                                    }
                                    ?>
                                </div>
                                <!-- Custom navigation controls -->
                                <div class="custom-nav text-center mt-4">
                                    <button class="custom-prev btn btn-outline-primary mx-2">‹ Prev</button>
                                    <button class="custom-next btn btn-outline-primary mx-2">Next ›</button>
                                </div>
                            </div>
                        </section>
                    </div>


                </div>
            </section>
        </div>



    </div>
</div>
<?php include('../footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function () {
        var owl = $('#subscriptionCardSlider').owlCarousel({
            loop: false,
            margin: 10,
            nav: false, // Disable default navigation
            dots: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                }
            }
        });

        // Custom navigation events
        $('.custom-next').click(function () {
            owl.trigger('next.owl.carousel');
        });

        $('.custom-prev').click(function () {
            owl.trigger('prev.owl.carousel');
        });
    });




    function addSubscription(id) {
    var clinicId = "<?php echo $clinicId; ?>";
    window.location.href = '<?php echo $base_url ?>' + "onboardings/subPayment.php?id=" + id + "&clinicId=" + clinicId;
}


</script>