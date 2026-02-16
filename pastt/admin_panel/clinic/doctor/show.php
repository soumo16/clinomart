<?php
include_once("../config.php");

session_start();
$clinic_id = $_SESSION["clinic_userid"]; // Get clinic ID from session
if (!isset($_GET['dl']) || empty($_GET['dl'])) {
    die("<div class='alert alert-danger text-center'>Invalid doctor ID.</div>");
}

$doctor_id = base64_decode($_GET['dl']); // Decoding doctor ID
$today = date('Y-m-d');

// Fetch all schedules from today onwards (excluding past dates)
$sql = "SELECT schedule_date, time_slots, slots FROM doctor_scheduling 
        WHERE doctor_id = '$doctor_id' AND clinic_id = '$clinic_id' 
        AND schedule_date >= '$today' 
        ORDER BY schedule_date ASC";

$result = $conn->query($sql);
$schedules = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $date = $row['schedule_date'];
        $slots = json_decode($row['time_slots'], true); // Convert JSON to array
        $schedules[$date] = [
            'time_slots' => $slots,
            'slots' => $row['slots'] // Add slots value
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Doctor Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"></script>

    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
            font-family: 'Poppins', sans-serif;
        }

        .schedule-card {
            transition: transform 0.3s ease-in-out;
            border: none;
            border-radius: 10px;
        }

        .schedule-card:hover {
            transform: scale(1.05);
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
        }

        .schedule-card .card-header {
            font-size: 1.2rem;
            font-weight: bold;
        }

        .badge-slot {
            font-size: 1rem;
            font-weight: 500;
            padding: 10px 15px;
            border-radius: 30px;
            background: #007bff;
            color: white;
            transition: 0.3s;
        }

        .badge-slot:hover {
            background: #0056b3;
            cursor: pointer;
        }

        .slot-boxes {
            display: flex;
            gap: 5px;
            margin-top: 10px;
            justify-content: center;
        }

        .slot-box {
            width: 20px;
            height: 20px;
            background-color: green;
            border-radius: 3px;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">
            <i class="fas fa-calendar-alt"></i> Doctor's Quick Schedule View
        </h2>

        <?php if (!empty($schedules)) : ?>
            <div class="row justify-content-center">
                <?php foreach ($schedules as $date => $schedule) : ?>
                    <div class="col-md-6">
                        <div class="card schedule-card shadow-sm mb-4">
                            <div class="card-header bg-primary text-white text-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-calendar-day"></i>
                                    <?= ($date == $today) ? 'Today' : date('l, d M Y', strtotime($date)) ?>
                                </h5>
                            </div>
                            <div class="card-body text-center">
                                <?php if (!empty($schedule['time_slots'])) : ?>
                                    <?php foreach ($schedule['time_slots'] as $slot) : ?>
                                        <div class="mb-3">
                                            <span class="badge badge-slot"><?= $slot ?></span>
                                            <div class="slot-boxes">
                                                <?php
                                                // Display green boxes based on the slots value
                                                for ($i = 0; $i < $schedule['slots']; $i++) {
                                                    echo '<div class="slot-box"></div>';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <p class="text-danger mt-2">No slots available.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-circle"></i> No upcoming schedules available.
            </div>
        <?php endif; ?>
    </div>
</body>

</html>