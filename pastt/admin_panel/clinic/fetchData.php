<?php
include_once("../config/config.php");
session_start();
$usertype = $_SESSION["clinic_usertype"];
$userId = null;
if (isset($_SESSION["clinic_usertype"])) {
    switch ($_SESSION["clinic_usertype"]) {
        case 'executive':
            $userId = $_SESSION["clinic_executiveId"] ?? null;
            break;
        case 'clinic':
            $userId = $_SESSION["clinicId"] ?? null;
            break;
    }
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $todayDate = $_POST["currentDate"];
    if ($usertype == 'clinic') {
        $queryDoctors = "SELECT COUNT(name) AS doctors FROM doctor WHERE clinicId = '$userId'";
        $resultDoctors = mysqli_query($conn, $queryDoctors);
        $rowDoctors = mysqli_fetch_assoc($resultDoctors);
        $doctors = $rowDoctors['doctors'];

        $queryActive = "SELECT COUNT(name) AS activeDoctors FROM doctor WHERE status = 'active' AND clinicId = '$userId'";
        $resultActive = mysqli_query($conn, $queryActive);
        $rowActive = mysqli_fetch_assoc($resultActive);
        $activeDoctors = $rowActive['activeDoctors'];

        $subscription = "SELECT o.subId, o.subcount, o.subTime, cu.slotTime, s.time, s.trialPeriod, sl.duration, o.name AS clinicName, s.name AS subName
    FROM clinicusers cu
    JOIN onboardings o ON cu.userId = o.id
    JOIN subscription s ON o.subId = s.id
    JOIN slot sl ON cu.slot = sl.id
    WHERE cu.userId = '$userId'";

        $subActive = mysqli_query($conn, $subscription);
        $rowSub = mysqli_fetch_assoc($subActive);

        $subId = $rowSub['subId'] ?? 0;
        $subcount = $rowSub['subcount'] ?? 0;
        $time = $rowSub['time'] ?? 0;
        $duration = $rowSub['duration'] ?? 0;
        $subTime = $rowSub['subTime'] ?? 0;
        $clinicName = $rowSub['clinicName'] ?? '';
        $subName = $rowSub['subName'] ?? '';
        $trialPeriod = $rowSub['trialPeriod'] ?? 0;  // Fetch trial period

        // Calculate subscription end date based on $time
        if ($time == 30) {
            $subscriptionEndDate = date('d-m-y', strtotime($subTime . ' +30 days'));
        } else if ($time == 28) {
            $subscriptionEndDate = date('d-m-y', strtotime($subTime . ' +28 days'));
        } else if ($time == 42) {
            $subscriptionEndDate = date('d-m-y', strtotime($subTime . ' +42 days'));
        } else {
            $subscriptionEndDate = '00-00-00';
        }

        // Format subscription start date
        $subTimeFormatted = date('d-m-y', strtotime($subTime));

        // Only calculate trial end date if trialPeriod is greater than 0
        if ($trialPeriod > 0) {
            $trialEndDate = date('Y-m-d', strtotime($subTime . " +{$trialPeriod} days"));
            $currentDate = date('Y-m-d');

            // Check if the trial period is still active
            if ($currentDate <= $trialEndDate) {
                $dataToSend['pack'] = 'Trial Pack';  // Trial pack active
            } else {
                $dataToSend['pack'] = $subName;  // After trial, show actual subscription name
            }
        } else {
            $dataToSend['pack'] = $subName;  // No trial period, just show subscription name
        }

        // Prepare data to send
        $dataToSend = array(
            'totalDoctors' => $doctors ?? 0,
            'activeDoctors' => $activeDoctors ?? 0,
            'subId' => $subId,
            'clinicName' => $clinicName,
            'startDate' => $subTimeFormatted,
            'endDate' => $subscriptionEndDate,
            'pack' => $dataToSend['pack'],
        );


    } else if ($usertype == 'doctor') {
        $queryActive = "SELECT COUNT(name) AS activeDoctors FROM doctor WHERE status = 'active' AND clinicId = '$userId'";
        $resultActive = mysqli_query($conn, $queryActive);
        $rowActive = mysqli_fetch_assoc($resultActive);
        $activeDoctors = $rowActive['activeDoctors'];
        $dataToSend = array(
            'totalDoctors' => $doctors ?? 0,
            'activeDoctors' => $activeDoctors ?? 0
        );

    } else {
        $querySubscribers = "SELECT COUNT(name) AS boardings FROM onboardings WHERE date = '$todayDate' AND executive = '$userId'";
        $resultSubscribers = mysqli_query($conn, $querySubscribers);
        $rowSubscribers = mysqli_fetch_assoc($resultSubscribers);
        $boardings = $rowSubscribers['boardings'];

        $queryTotal = "SELECT COUNT(name) AS totalBoardings FROM onboardings WHERE executive = '$userId'";
        $result = mysqli_query($conn, $queryTotal);
        $row = mysqli_fetch_assoc($result);
        $totalBoardings = $row['totalBoardings'];

        $dataToSend = array(
            'todayBoardings' => $boardings,
            'totalBoardings' => $totalBoardings,
            'userId' => $userId
        );
    }

    echo json_encode($dataToSend);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>