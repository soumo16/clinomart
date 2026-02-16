<?php
include '../config/config.php';

header('Content-Type: text/html; charset=UTF-8');

if (!isset($_POST['doctorId'])) {
    echo "<tr><td colspan='3'>Invalid request</td></tr>";
    exit;
}

$doctorId = intval($_POST['doctorId']);

// Validate doctor exists
$stmt = $conn->prepare("SELECT id FROM doctors WHERE id = ?");
$stmt->bind_param("i", $doctorId);
$stmt->execute();
$doctorResult = $stmt->get_result();

if ($doctorResult->num_rows === 0) {
    echo "<tr><td colspan='3'>Doctor not found</td></tr>";
    exit;
}

// Fetch clinics mapped to this doctor
$query = "
SELECT c.id AS clinic_id, c.clinic_name, c.addressLine1, c.city, c.clinicImg, c.clinicCode
FROM clinics c
INNER JOIN clinic_mapping cm ON c.id = cm.clinic_id
WHERE cm.doctor_id = '$doctorId'
ORDER BY c.clinic_name
";

$res = mysqli_query($conn, $query);

if (!$res || mysqli_num_rows($res) === 0) {
    echo "<tr><td colspan='3'>No clinics found</td></tr>";
    exit;
}

// Build rows
while ($row = mysqli_fetch_assoc($res)) {

    $clinicProfileLink = "clinic-profile.php?dl=" . base64_encode($row['clinicCode']);
    $address = $row['addressLine1'] . ", " . $row['city'];

   echo "
<tr>
    <td>
        <h2 class='table-avatar'>
            
            <a href='$clinicProfileLink'>{$row['clinic_name']} <span>$address</span></a>
        </h2>
    </td>

    <td>$address</td>

    <td>
        <td>
    <a href='$clinicProfileLink' class='btn btn-sm bg-primary-light'>
        <i class='fas fa-hospital'></i> View Clinic
    </a>
</td>

    </td>
</tr>
";

}
?>
