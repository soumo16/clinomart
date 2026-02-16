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
$query = "SELECT * FROM subscription";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$subscriptions = [];
while ($row = mysqli_fetch_assoc($result)) {
    $subscriptions[] = $row;
}

// Prepare the second query using mysqli to check if the subscription is active
$querySub = "SELECT COUNT(*) FROM onboardings WHERE subId = ? AND id = ?";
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

        <div class="comp-sec-wrapper py-5">
            <section class="comp-section">
                <div class="col-12">
                    <div class="comp-sec-wrapper py-5">
                        <section class="comp-section">
                            <div class="col-12">
                                <div id="subscriptionCardSlider" class="owl-carousel owl-theme">
                                    <?php
                                    // Assume $userId is defined earlier in your code
                                    $specialSubscription = null;

                                    // Function to check if a value exists in a comma-separated list
                                    function isUserInClinicIds($clinicIds, $userId)
                                    {
                                        $clinicIdsArray = array_map('trim', explode(',', $clinicIds)); // Convert the comma-separated string into an array and trim any whitespace
                                        return in_array($userId, $clinicIdsArray);
                                    }

                                    // Find if there's a subscription with custom == 1 and matching clinicId
                                    foreach ($subscriptions as $subscription) {
                                        if ($subscription['custom'] == 1 && isUserInClinicIds($subscription['clinicId'], $userId)) {
                                            $specialSubscription = $subscription;
                                            break; // Stop searching once we find the special subscription
                                        }
                                    }

                                    // Display the special subscription if it exists and matches the criteria
                                    if ($specialSubscription) {
                                        echo '<div class="item custom-border special-item">';
                                        echo '    <div class="card flex-fill mx-2 shadow-sm border-0">';
                                        echo '        <div class="card-header bg-warning text-dark text-center">';
                                        echo '            <h5 class="card-title mb-0">' . htmlspecialchars($specialSubscription['name']) . '</h5>';
                                        echo '        </div>';
                                        echo '        <div class="card-body text-center">';
                                        echo '            <p class="card-text text-muted">' . htmlspecialchars($specialSubscription['time']) . ' Days</p>';
                                        echo '            <p class="card-text font-weight-bold">' . htmlspecialchars($specialSubscription['amount']) . '/-</p>';
                                        if ($specialSubscription['isActive']) {
                                            echo '            <button type="button" class="btn btn-secondary" disabled>Current Active</button>';
                                        } else {
                                            echo '            <button type="button" class="btn btn-success" onclick="addSubscription(' . htmlspecialchars($specialSubscription['id']) . ')">Buy Now</button>';
                                        }
                                        echo '        </div>';
                                        echo '    </div>';
                                        echo '</div>';
                                    }

                                    // Display all other subscriptions
                                    foreach ($subscriptions as $subscription) {
                                        // Check if the subscription matches the criteria for being displayed
                                        if (isUserInClinicIds($subscription['clinicId'], $userId) || ($subscription['custom'] == 0 && $subscription['clinicId'] == 0)) {
                                            // Avoid displaying the special subscription again
                                            if ($specialSubscription && $subscription['id'] == $specialSubscription['id']) {
                                                continue;
                                            }

                                            echo '<div class="item custom-border">';
                                            echo '    <div class="card flex-fill mx-2 shadow-sm border-0">';
                                            echo '        <div class="card-header bg-primary text-white text-center">';
                                            echo '            <h5 class="card-title mb-0">' . htmlspecialchars($subscription['name']) . '</h5>';
                                            echo '        </div>';
                                            echo '        <div class="card-body text-center">';
                                            echo '            <p class="card-text text-muted">' . htmlspecialchars($subscription['time']) . ' Days</p>';
                                            echo '            <p class="card-text font-weight-bold">' . htmlspecialchars($subscription['amount']) . '/-</p>';
                                            if ($subscription['isActive']) {
                                                echo '            <button type="button" class="btn btn-secondary" disabled>Current Active</button>';
                                            } else {
                                                echo '            <button type="button" class="btn btn-success" onclick="addSubscription(' . htmlspecialchars($subscription['id']) . ')">Buy Now</button>';
                                            }
                                            echo '        </div>';
                                            echo '    </div>';
                                            echo '</div>';
                                        }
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




    function addSubscription(id) {
        window.location.href = "http://localhost/clinomart/clinic/subPayment.php?id=" + id;
    }


</script>