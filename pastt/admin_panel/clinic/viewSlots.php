<?php
session_start();
include('header.php');
include_once("../config/config.php");

if (isset($_SESSION["clinic_usertype"])) {
    $userId = $_SESSION["clinicId"];
} else {
    die("User type is not set.");
}

// First query using mysqli to fetch all subscriptions
$query = "SELECT * FROM slot";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$subscriptions = [];
while ($row = mysqli_fetch_assoc($result)) {
    $subscriptions[] = $row;
}

// Prepare the second query using mysqli to check if the subscription is active
$querySub = "SELECT COUNT(*) FROM clinicusers WHERE slot = ? AND userId = ?";
$stmt = mysqli_prepare($conn, $querySub);

if (!$stmt) {
    die("Prepared statement failed: " . mysqli_error($conn));
}

foreach ($subscriptions as $key => $subscription) {
    mysqli_stmt_bind_param($stmt, "ii", $subscription['id'], $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    $isActive = $count > 0;

    // Store the isActive status in the subscriptions array
    $subscriptions[$key]['isActive'] = $isActive;
}

mysqli_stmt_close($stmt); // Close the prepared statement
mysqli_close($conn); // Close the MySQL connection

// Now $subscriptions contains all the subscriptions with the added 'isActive' status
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

        <div class="comp-sec-wrapper">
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
                            echo '            <p class="card-text text-muted">' . htmlspecialchars($subscription['quantity']) . ' Days</p>';
                            echo '            <p class="card-text font-weight-bold">' . htmlspecialchars($subscription['duration']) . '</p>';
                            echo '            <p class="card-text font-weight-bold">' . htmlspecialchars($subscription['price']) . '/-</p>';
                            if ($subscription['isActive']) {
                                echo '            <button type="button" class="btn btn-secondary" disabled>Current Active</button>';
                            } else {
                                echo '            <button type="button" class="btn btn-success" onclick="addSlot(' . htmlspecialchars($subscription['id']) . ')">Buy Now</button>';
                            }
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

    <?php include('footer.php'); ?>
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


        function openModal(id) {
            $('#paymentModal').modal('show');
            $('#subId').val(id);
        }

        function addSlot(id) {
            window.location.href = "http://localhost/clinomart/clinic/slotPayment.php?id=" + id;
        }


    </script>