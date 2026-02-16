<?php
include_once("../config/config.php");

$query = trim($_POST['query'] ?? '');
if ($query === '') {
    exit;
}

$query = mysqli_real_escape_string($conn, $query);

$sql = "
(
    SELECT 
        id,
        doctorCode AS code,
        CONCAT(firstName, ' ', lastName) AS title,
        doctorImg AS image,
        'Doctor' AS type
    FROM doctors
    WHERE CONCAT(firstName, ' ', lastName) LIKE '%$query%'
       OR firstName LIKE '%$query%'
       OR lastName LIKE '%$query%'
       OR services LIKE '%$query%'
       OR specialist LIKE '%$query%'
       OR category LIKE '%$query%'
)
UNION
(
    SELECT 
        id,
        clinicCode AS code,
        clinic_name AS title,
        clinicImg AS image,
        'Clinic' AS type
    FROM clinics
    WHERE clinic_name LIKE '%$query%'
       OR services LIKE '%$query%'
       OR specialist LIKE '%$query%'
       OR category LIKE '%$query%'
)
LIMIT 5
";

$res = mysqli_query($conn, $sql);

if (!$res || mysqli_num_rows($res) === 0) {
    echo '<div class="no-result">No results found</div>';
    exit;
}

while ($row = mysqli_fetch_assoc($res)) {

    // image fallback
    $imageName = !empty($row['image']) ? htmlspecialchars($row['image']) : 'default-avatar.png';

    if ($row['type'] === 'Doctor') {
        $imagePath = './admin_panel/doctor/inc/' . $imageName;
        $encodedId = base64_encode($row['code']);
        $profileUrl = 'doctor-profile.php?dl=' . urlencode($encodedId);
    } else {
        $imagePath = './admin_panel/onboardings/inc/' . $imageName;
        $encodedId = base64_encode($row['code']);
        $profileUrl = 'clinic-profile.php?dl=' . urlencode($encodedId);
    }

    echo '
        <div class="search-item d-flex align-items-center">
            
            <img src="' . $imagePath . '" class="search-avatar" alt="Profile">

            <div class="search-info flex-grow-1">
                <a href="' . $profileUrl . '" class="search-name">
                    <strong>' . htmlspecialchars($row['title']) . '</strong>
                </a>
                <div class="search-type">' . $row['type'] . '</div>
            </div>

        </div>
    ';
}
