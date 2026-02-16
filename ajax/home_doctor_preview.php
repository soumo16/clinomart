<?php
include '../config/config.php';
include_once '../templates/search-helpers.php';

header('Content-Type: application/json');

$state = trim((string)($_POST['state'] ?? ''));
$city = trim((string)($_POST['city'] ?? ''));
$searchTextRaw = trim((string)($_POST['search'] ?? ''));

if ($state === '' || $city === '') {
    echo json_encode([
        'success' => false,
        'message' => 'State and city are required.'
    ]);
    exit;
}

$safeState = mysqli_real_escape_string($conn, $state);
$safeCity = mysqli_real_escape_string($conn, $city);
$searchText = mysqli_real_escape_string($conn, strtolower($searchTextRaw));

$categories = infer_categories_from_inputs('', $searchTextRaw, []);
$categoryFilter = '';
if (!empty($categories)) {
    $categoryParts = [];
    foreach ($categories as $cat) {
        $safeCat = mysqli_real_escape_string($conn, strtolower($cat));
        if ($safeCat === 'ayurveda' || $safeCat === 'ayurvedic') {
            $categoryParts[] = "(LOWER(d.category) LIKE '%ayurveda%' OR LOWER(d.category) LIKE '%ayurvedic%')";
        } else {
            $categoryParts[] = "LOWER(d.category) LIKE '%$safeCat%'";
        }
    }
    $categoryFilter = ' AND (' . implode(' OR ', $categoryParts) . ')';
}

$searchFilter = '';
if ($searchText !== '') {
    $searchFilter = " AND (
        LOWER(d.firstName) LIKE '%$searchText%' OR
        LOWER(d.lastName) LIKE '%$searchText%' OR
        LOWER(d.services) LIKE '%$searchText%' OR
        LOWER(d.specialist) LIKE '%$searchText%' OR
        LOWER(d.category) LIKE '%$searchText%' OR
        CONCAT(LOWER(d.firstName), ' ', LOWER(d.lastName)) LIKE '%$searchText%'
    )";
}

$referencePostal = 700001;
$pinRes = mysqli_query(
    $conn,
    "SELECT CAST(postalCode AS UNSIGNED) AS pin
     FROM doctors
     WHERE status = 'approved'
       AND state = '$safeState'
       AND city = '$safeCity'
       AND postalCode REGEXP '^[0-9]+$'
     ORDER BY CAST(doctor_order AS UNSIGNED) ASC, id ASC
     LIMIT 1"
);
if ($pinRes && mysqli_num_rows($pinRes) > 0) {
    $referencePostal = (int)mysqli_fetch_assoc($pinRes)['pin'];
}

$sql = "
    SELECT
        d.id,
        d.doctorCode,
        d.firstName,
        d.lastName,
        d.doctorImg,
        d.category,
        d.city,
        d.state,
        d.doctor_order,
        ABS((CASE WHEN d.postalCode REGEXP '^[0-9]+$' THEN CAST(d.postalCode AS SIGNED) ELSE $referencePostal END) - $referencePostal) AS pin_distance,
        CASE
            WHEN d.state = '$safeState' AND d.city = '$safeCity' THEN 0
            WHEN d.state = '$safeState' AND ABS((CASE WHEN d.postalCode REGEXP '^[0-9]+$' THEN CAST(d.postalCode AS SIGNED) ELSE $referencePostal END) - $referencePostal) <= 20 THEN 1
            WHEN d.state = '$safeState' THEN 2
            ELSE 3
        END AS location_tier
    FROM doctors d
    WHERE d.status = 'approved'
      $categoryFilter
      $searchFilter
    ORDER BY
      location_tier ASC,
      CASE
          WHEN d.doctor_order REGEXP '^[0-9]+$' AND CAST(d.doctor_order AS UNSIGNED) > 0 AND CAST(d.doctor_order AS UNSIGNED) <= 20 THEN 0
          ELSE 1
      END ASC,
      CASE
          WHEN d.doctor_order REGEXP '^[0-9]+$' AND CAST(d.doctor_order AS UNSIGNED) > 0 AND CAST(d.doctor_order AS UNSIGNED) <= 20 THEN CAST(d.doctor_order AS UNSIGNED)
          ELSE 999999
      END ASC,
      pin_distance ASC,
      d.firstName ASC,
      d.lastName ASC
    LIMIT 5
";

$res = mysqli_query($conn, $sql);

$cards = '';
$count = 0;
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        if ($count >= 5) {
            break;
        }
        $count++;
        $name = 'Dr. ' . trim(($row['firstName'] ?? '') . ' ' . ($row['lastName'] ?? ''));
        $category = htmlspecialchars((string)($row['category'] ?? ''));
        $location = htmlspecialchars(trim(($row['city'] ?? '') . ', ' . ($row['state'] ?? ''), ', '));
        $img = !empty($row['doctorImg']) ? htmlspecialchars($row['doctorImg']) : 'default-doctor.png';
        $dl = urlencode(base64_encode((string)$row['doctorCode']));

        $cards .= '
        <div class="col-md-6 col-lg-4 col-xl-3">
            <div class="card">
                <div class="card-body text-center">
                    <img src="./admin_panel/doctor/inc/' . $img . '" alt="Doctor" style="width:90px;height:90px;border-radius:50%;object-fit:cover;">
                    <h5 class="mt-2 mb-1"><a href="doctor-profile.php?dl=' . $dl . '">' . htmlspecialchars($name) . '</a></h5>
                    <p class="mb-1" style="font-size:13px;color:#666;">' . $category . '</p>
                    <p class="mb-2" style="font-size:12px;color:#888;">' . $location . '</p>
                    <a class="btn btn-sm btn-primary" href="doctor-profile.php?dl=' . $dl . '">View Profile</a>
                </div>
            </div>
        </div>';
    }
}

$showAllUrl = './doctor_search.php?state=' . urlencode($state) . '&city=' . urlencode($city) . '&q=' . urlencode($searchTextRaw);

echo json_encode([
    'success' => true,
    'count' => $count,
    'html' => $cards,
    'show_all_url' => $showAllUrl
]);
