<?php
include_once ("config/config.php");

session_start();
$usertype = $_SESSION["inv_usertype"];
$userId = null;
if (isset($_SESSION["inv_usertype"])) {
    switch ($_SESSION["inv_usertype"]) {
        case 'executive':
            $userId = $_SESSION["inv_executiveId"] ?? null;
            break;
        case 'clinic':
            $userId = $_SESSION["inv_clinicId"] ?? null;
            break;
    }
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $todayDate = $_POST["currentDate"];
    if ($usertype == 'admin') {
        $querySubscribers = "SELECT COUNT(name) AS boardings FROM onboardings";
        $resultSubscribers = mysqli_query($conn, $querySubscribers);
        $rowSubscribers = mysqli_fetch_assoc($resultSubscribers);
        $boardings = $rowSubscribers['boardings'];
        
        $queryOutOfStock = "SELECT COUNT(*) as appcount FROM executive_table WHERE creationDate = '$todayDate' AND status = 'Pending'";
        $resultOutOfStock = mysqli_query($conn, $queryOutOfStock);
        $rowOutOfStock = mysqli_fetch_assoc($resultOutOfStock);
        $outOfStockCount = $rowOutOfStock['appcount'];

        $query = "SELECT COUNT(*) as excount FROM executive_table WHERE creationDate = '$todayDate'";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
        $excount = $row['excount'];
        
        $queryOutOfStock2 = "SELECT COUNT(*) as statusCount FROM executive_table";
        $resultOutOfStock2 = mysqli_query($conn, $queryOutOfStock2);
        $rowOutOfStock2 = mysqli_fetch_assoc($resultOutOfStock2);
        $outOfStockCount2 = $rowOutOfStock2['statusCount'];

        $dataToSend = array(
            'boardings' => $boardings,
            'applicationsToday' => $outOfStockCount,
            'applicationsTotal' => $outOfStockCount2,
            'excount' => $excount,
            'userid' => $userId

        );

    } else if ($usertype == 'clinic') {
        
        $queryDoctors = "SELECT COUNT(name) AS doctors FROM doctor WHERE clinicId = '$userId'";
        $resultDoctors = mysqli_query($conn, $queryDoctors);
        $rowDoctors = mysqli_fetch_assoc($resultDoctors);
        $doctors = $rowDoctors['doctors'];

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
