<?php
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => false, "msg" => "Invalid request"]);
    exit;
}

$id     = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if (!$id || !in_array($status, ['approved', 'rejected'])) {
    echo json_encode(["status" => false, "msg" => "Invalid parameters"]);
    exit;
}

/* ================= FETCH REQUEST ================= */
$q = $conn->query("SELECT * FROM profile_requests WHERE id = $id");

if (!$q || $q->num_rows === 0) {
    echo json_encode(["status" => false, "msg" => "Request not found"]);
    exit;
}

$req  = $q->fetch_assoc();
$type = $req['profileType'];

/* ================= APPLY CHANGES ================= */

/* ========= ESCAPE ALL VALUES ========= */
function esc($conn, $val)
{
    return $conn->real_escape_string($val ?? '');
}
foreach ($req as $k => $v) {
    $req[$k] = esc($conn, $v);
}

$type = $req['profileType'];

/* ================= APPLY CHANGES ================= */
if ($status === 'approved') {

    if ($type === 'clinic') {

        $clinicId = (int)$req['clinic_id'];

        $sql = "
            UPDATE clinics SET
                clinic_name = '{$req['clinic_name']}',
                email = '{$req['email']}',
                phoneNumber = '{$req['phoneNumber']}',
                altphoneNumber = '{$req['altphoneNumber']}',
                addressLine1 = '{$req['addressLine1']}',
                addressLine2 = '{$req['addressLine2']}',
                city = '{$req['city']}',
                state = '{$req['state']}',
                country = '{$req['country']}',
                postalCode = '{$req['postalCode']}',
                longitude = '{$req['longitude']}',
                latitude = '{$req['latitude']}',
                services = '{$req['services']}',
                specialist = '{$req['specialist']}',
                bio = '{$req['bio']}',
                clinicImg = '{$req['clinicImg']}',
                additional_images = '{$req['additional_images']}',
                liveConsult = '{$req['liveConsult']}',
                location = '{$req['location']}'
            WHERE id = $clinicId
        ";
        if (!$conn->query($sql)) {
            echo json_encode(["status" => false, "msg" => $conn->error]);
            exit;
        }
    } elseif ($type === 'doctor') {

        $doctorId = (int)$req['doctor_id'];

        $sql = "
            UPDATE doctors SET
                firstName = '{$req['firstName']}',
                lastName = '{$req['lastName']}',
                email = '{$req['email']}',
                phoneNumber = '{$req['phoneNumber']}',
                gender = '{$req['gender']}',
                dob = '{$req['dob']}',
                regNumber = '{$req['regNumber']}',
                category = '{$req['category']}',
                education = '{$req['education']}',
                experience = '{$req['experience']}',
                addressLine1 = '{$req['addressLine1']}',
                addressLine2 = '{$req['addressLine2']}',
                city = '{$req['city']}',
                state = '{$req['state']}',
                country = '{$req['country']}',
                postalCode = '{$req['postalCode']}',
                services = '{$req['services']}',
                specialist = '{$req['specialist']}',
                bio = '{$req['bio']}',
                doctorImg = '{$req['doctorImg']}',
                liveconsult = '{$req['liveConsult']}'
            WHERE id = $doctorId
        ";
        if (!$conn->query($sql)) {
            echo json_encode(["status" => false, "msg" => $conn->error]);
            exit;
        }
    }
}


/* ================= UPDATE REQUEST STATUS ================= */
$conn->query("
    UPDATE profile_requests
    SET status = '$status'
    WHERE id = $id
");

echo json_encode([
    "status" => true,
    "msg"    => "Request successfully $status"
]);
