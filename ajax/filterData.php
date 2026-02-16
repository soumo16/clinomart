<?php
include '../config/config.php';
session_start();
include_once '../templates/search-helpers.php';

/* ===============================
   TIMEZONE (IST)
================================ */
date_default_timezone_set('Asia/Kolkata');

$currentDate = date('Y-m-d');
$currentTs   = time();

/* ===============================
   INPUTS & SANITIZATION
================================ */
$categories = $_POST['categories'] ?? [];
$searchTerm = trim($_POST['search'] ?? '');
$state      = trim($_POST['state'] ?? '');
$city       = trim($_POST['city'] ?? ($_POST['area'] ?? ''));
$viewType   = strtolower(trim($_POST['view_type'] ?? 'all'));
$randomize  = (($_POST['randomize'] ?? '0') === '1');
if ($viewType !== 'live') {
  $viewType = 'all';
}

$locationData = build_serviceable_locations($conn);
$cityToState = $locationData['city_to_state'];
$statesMap = $locationData['states'];

if ($city !== '' && isset($cityToState[$city])) {
  $state = $cityToState[$city];
}

$state      = mysqli_real_escape_string($conn, $state);
$city       = mysqli_real_escape_string($conn, $city);
$searchTerm = mysqli_real_escape_string($conn, strtolower($searchTerm));

$patientId  = (int)($_SESSION['patient_id'] ?? 1);
$referencePostal = 0;

$refQuery = "
    SELECT CAST(postalCode AS UNSIGNED) AS ref_pin
    FROM doctors
    WHERE city = '$city'
      AND state = '$state'
      AND status = 'approved'
      AND postalCode REGEXP '^[0-9]+$'
    ORDER BY CAST(doctor_order AS UNSIGNED) ASC, id ASC
    LIMIT 1
";
$refRes = mysqli_query($conn, $refQuery);
if ($refRes && mysqli_num_rows($refRes) > 0) {
  $referencePostal = (int)mysqli_fetch_assoc($refRes)['ref_pin'];
}
if ($referencePostal <= 0) {
  $fallbackPinRes = mysqli_query($conn, "SELECT CAST(zipcode AS UNSIGNED) AS pin FROM patients WHERE patient_id = $patientId LIMIT 1");
  if ($fallbackPinRes && mysqli_num_rows($fallbackPinRes) > 0) {
    $referencePostal = (int)mysqli_fetch_assoc($fallbackPinRes)['pin'];
  }
}
if ($referencePostal <= 0) {
  $referencePostal = 700001;
}

/* ===============================
   CATEGORY FILTER
================================ */
$categoriesFilter = '';
if (!empty($categories)) {
  $catConditions = [];
  foreach ($categories as $cat) {
    $cat = mysqli_real_escape_string($conn, $cat);
    if (strtolower($cat) === 'ayurvedic' || strtolower($cat) === 'ayurveda') {
      $catConditions[] = "(LOWER(category) LIKE '%ayurvedic%' OR LOWER(category) LIKE '%ayurveda%')";
    } else {
      $catConditions[] = "LOWER(category) LIKE '%" . strtolower($cat) . "%'";
    }
  }
  $categoriesFilter = ' AND (' . implode(' OR ', $catConditions) . ')';
}

/* ===============================
   SEARCH FILTER
================================ */
$searchFilter = '';
if ($searchTerm !== '') {
  $searchFilter = " AND (
        LOWER(firstName) LIKE '%$searchTerm%' OR
        LOWER(lastName) LIKE '%$searchTerm%' OR
        LOWER(services) LIKE '%$searchTerm%' OR
        LOWER(specialist) LIKE '%$searchTerm%' OR
        LOWER(category) LIKE '%$searchTerm%' OR
        CONCAT(LOWER(firstName), ' ', LOWER(lastName)) LIKE '%$searchTerm%'
    )";
}

$locationFilter = '';
if ($state !== '') {
  $locationFilter .= " AND state = '$state'";
}
if ($city !== '') {
  $locationFilter .= " AND city = '$city'";
}

/* ===============================
   TOTAL COUNT
================================ */
$countSql = "
    SELECT COUNT(*) AS total
    FROM doctors
    WHERE status = 'approved'
      $categoriesFilter
      $searchFilter
";

$countRes = mysqli_query($conn, $countSql);
$totalDoctors = ($countRes) ? (int)mysqli_fetch_assoc($countRes)['total'] : 0;

/* ===============================
   MAIN QUERY
================================ */
$sql = "
    SELECT *,
           CONCAT('Dr. ', firstName, ' ', lastName) AS doctorName,
           CASE
               WHEN city = '$city' AND state = '$state' THEN 0
               WHEN state = '$state' AND ABS((CASE WHEN postalCode REGEXP '^[0-9]+$' THEN CAST(postalCode AS SIGNED) ELSE $referencePostal END) - $referencePostal) <= 20 THEN 1
               WHEN state = '$state' THEN 2
               ELSE 3
           END AS location_tier,
           ABS((CASE WHEN postalCode REGEXP '^[0-9]+$' THEN CAST(postalCode AS SIGNED) ELSE (
                SELECT zipcode
                FROM patients
                WHERE patient_id = $patientId
           ) END) - (
                SELECT zipcode
                FROM patients
                WHERE patient_id = $patientId
           )) AS pincode_distance
    FROM doctors
    WHERE status = 'approved'
      $categoriesFilter
      $searchFilter
";

if ($randomize) {
  $sql .= " ORDER BY RAND() ";
} else {
  $sql .= "
    ORDER BY
      location_tier ASC,
      CASE
          WHEN doctor_order REGEXP '^[0-9]+$' AND CAST(doctor_order AS UNSIGNED) > 0 AND CAST(doctor_order AS UNSIGNED) <= 20 THEN 0
          ELSE 1
      END ASC,
      CASE
          WHEN doctor_order REGEXP '^[0-9]+$' AND CAST(doctor_order AS UNSIGNED) > 0 AND CAST(doctor_order AS UNSIGNED) <= 20 THEN CAST(doctor_order AS UNSIGNED)
          ELSE 999999
      END ASC,
      pincode_distance ASC,
      doctorName ASC
  ";
}

$result = mysqli_query($conn, $sql);

/* ===============================
   BUILD HTML
================================ */
$html  = '';
$found = false;
$displayCount = 0;

if ($result && mysqli_num_rows($result) > 0) {

  while ($row = mysqli_fetch_assoc($result)) {

    /* ===============================
           BASIC DATA
        ================================ */
    $doctorImg = !empty($row['doctorImg'])
      ? htmlspecialchars($row['doctorImg'])
      : 'default-doctor.png';

    $doctorCode = base64_encode($row['doctorCode']);

    $services    = array_filter(array_map('trim', explode(',', $row['services'] ?? '')));
    $specialists = array_filter(array_map('trim', explode(',', $row['specialist'] ?? '')));

    /* ===============================
           FINAL LIVE CHECK (ALL CONDITIONS)
        ================================ */
    $isLive     = false;
    $liveClinic = '';

    $liveConsultRaw = strtolower(trim($row['liveConsult'] ?? 'off'));

    if ($liveConsultRaw === 'on') {

      // 1️⃣ clinic_mapping check
      $mapSql = "
                SELECT clinic_id
                FROM clinic_mapping
                WHERE doctor_id = {$row['id']}
                LIMIT 1
            ";
      $mapRes = mysqli_query($conn, $mapSql);

      if ($mapRes && mysqli_num_rows($mapRes) > 0) {

        // 2️⃣ schedule + time check
        $scheduleSql = "
                    SELECT ds.time_slots, c.clinic_name
                    FROM doctor_scheduling ds
                    INNER JOIN clinics c ON c.id = ds.clinic_id
                    WHERE ds.doctor_id = {$row['id']}
                      AND ds.schedule_date = '$currentDate'
                ";

        $scheduleRes = mysqli_query($conn, $scheduleSql);

        if ($scheduleRes && mysqli_num_rows($scheduleRes) > 0) {
          while ($sch = mysqli_fetch_assoc($scheduleRes)) {

            $times = json_decode($sch['time_slots'], true);
            if (!is_array($times)) continue;

            foreach ($times as $t) {

              $slotStart = strtotime("$currentDate $t");
              $slotEnd   = $slotStart + 3600; // +1 hour buffer

              if ($currentTs >= $slotStart && $currentTs <= $slotEnd) {
                $isLive     = true;
                $liveClinic = $sch['clinic_name'];
                break 2;
              }
            }
          }
        }
      }
    }

    if ($viewType === 'live' && !$isLive) {
      continue;
    }

    $found = true;
    $displayCount++;

    /* ===============================
           WHATSAPP
        ================================ */
    $whatsapp = preg_replace('/\D/', '', $row['whatsappNumber'] ?? '');
    $message  = urlencode("Hello {$row['doctorName']}, I got your contact from Clinomart. I would like to discuss something professional.");
    $waLink   = $whatsapp ? "https://wa.me/$whatsapp?text=$message" : '#';

    /* ===============================
           HTML OUTPUT
        ================================ */
    $html .= '
<div class="card">
  <div class="card-body">
    <div class="doctor-widget">

      <div class="doc-info-left">
        <div class="doctor-img">
          <a href="doctor-profile.php?dl=' . $doctorCode . '">
            <img src="./admin_panel/doctor/inc/' . $doctorImg . '" class="img-fluid" alt="Doctor">
          </a>
        </div>

        <div class="doc-info-cont">
          <h4 class="doc-name">
            <a href="doctor-profile.php?dl=' . $doctorCode . '">' . htmlspecialchars($row['doctorName']) . '</a>';

    if ($isLive) {
      $html .= '<span class="live-text-badge">LIVE</span>';
    }

    if (strtolower($row['verified']) === 'yes') {
      $html .= ' <img src="https://cdn-icons-png.flaticon.com/128/6784/6784655.png" style="height:22px" title="Verified">';
    }

    $html .= '
          </h4>

          <p class="doc-speciality">' . strip_tags($row['bio'], '<p><br><ul><ol><li><b><strong><i><u><span>') . '</p>';

    if ($isLive && $liveClinic) {
      $html .= '
          <p class="doc-availability">
            <span class="live-text">Live at:</span>
            <strong>' . htmlspecialchars($liveClinic) . '</strong>
          </p>';
    }

    $html .= '
          <p class="doc-location">
            <i class="fas fa-map-marker-alt"></i>
            ' . htmlspecialchars($row['addressLine1']) . ', ' . htmlspecialchars($row['city']) . ',
            ' . htmlspecialchars($row['state']) . ' ' . htmlspecialchars($row['postalCode']) . '
          </p>';

    if ($services) {
      $html .= '<div class="clinic-section"><span class="section-title">Services</span><div>';
      foreach ($services as $s) {
        $html .= '<span class="tag-badge">' . htmlspecialchars($s) . '</span>';
      }
      $html .= '</div></div>';
    }

    if ($specialists) {
      $html .= '<div class="clinic-section"><span class="section-title">Specialists</span><div>';
      foreach ($specialists as $sp) {
        $html .= '<span class="tag-badge">' . htmlspecialchars($sp) . '</span>';
      }
      $html .= '</div></div>';
    }

    $html .= '
        </div>
      </div>

      <div class="doc-info-right">
        <div class="clinic-booking">
          <a class="view-pro-btn" href="doctor-profile.php?dl=' . $doctorCode . '">View Profile</a>

          <a href="javascript:void(0);" 
             class="apt-btn associated-clinics-btn"
             data-doctor-id="' . (int)$row['id'] . '">
             Associated Clinics
          </a>';

    if ($whatsapp) {
      $html .= '
          <a href="' . $waLink . '" target="_blank"
             class="apt-btn whatsapp-btn"
             style="background:#25D366;color:#fff">
             <i class="fab fa-whatsapp"></i> Contact
          </a>';
    }

    $html .= '
        </div>
      </div>

    </div>
  </div>
</div>';
  }
  if (!$found) {
    $html = '<div class="text-center text-muted">No doctors found</div>';
  }
} else {
  $html = '<div class="text-center text-muted">No doctors found</div>';
}

if ($viewType === 'live') {
  $totalDoctors = $displayCount;
}

/* ===============================
   JSON RESPONSE
================================ */
echo json_encode([
  'found'        => $found,
  'html'         => $html,
  'totalDoctors' => $totalDoctors,
  'area'         => $city,
  'state'        => $state
]);
