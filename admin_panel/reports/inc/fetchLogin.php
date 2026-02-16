<?php
include_once("../../config/config.php");

header('Content-Type: application/json');

$type     = $_POST['type']     ?? 'all';
$fromDate = $_POST['fromDate'] ?? '';
$toDate   = $_POST['toDate']   ?? '';

$type     = mysqli_real_escape_string($conn, $type);
$fromDate = mysqli_real_escape_string($conn, $fromDate);
$toDate   = mysqli_real_escape_string($conn, $toDate);

/* =========================
   BASE QUERY
========================= */
$query = "
    SELECT 
        l.userid,
        l.userType,
        l.logintime,
        l.logouttime,
        l.status,
        l.ipaddress,
        CASE 
            WHEN l.userType = 'clinic' THEN c.clinic_name
            WHEN l.userType = 'doctor' THEN CONCAT(d.firstName, ' ', d.lastName)
        END AS userName
    FROM loginout l
    LEFT JOIN clinics c 
        ON l.userType = 'clinic' AND c.id = l.userid
    LEFT JOIN doctors d 
        ON l.userType = 'doctor' AND d.id = l.userid
    WHERE DATE(l.logintime) BETWEEN '$fromDate' AND '$toDate'
";

/* =========================
   TYPE FILTER
========================= */
if ($type !== 'all') {
    $query .= " AND l.userType = '$type'";
}

$query .= " ORDER BY l.logintime DESC";

$result = mysqli_query($conn, $query);

/* =========================
   BUILD TABLE
========================= */
$tableHtml = "
<thead class='thead-dark'>
<tr class='center aligned'>
    <th>Sl</th>
    <th>Name</th>
    <th>User Type</th>
    <th>Login Time</th>
    <th>Logout Time</th>
    <th>Status</th>
    <th>IP Address</th>
</tr>
</thead>
<tbody>
";

$slno = 1;

while ($row = mysqli_fetch_assoc($result)) {

    $logoutTime = $row['logouttime'] ?? '-';

    // User type label
    $userTypeLabel = ($row['userType'] === 'clinic')
        ? 'Clinic'
        : (($row['userType'] === 'doctor') ? 'Doctor' : '-');

    // Status badge
    $statusBadge = ($row['status'] === 'loggedIn')
        ? "<span class='badge badge-success'>Logged In</span>"
        : "<span class='badge badge-danger'>Logged Out</span>";

    // IP address fix (column name)
    $ipAddress = $row['ip_address'] ?? '-';

    $tableHtml .= "
    <tr class='center aligned'>
        <td>{$slno}</td>
        <td>{$row['userName']}</td>
        <td>{$userTypeLabel}</td>
        <td>{$row['logintime']}</td>
        <td>{$logoutTime}</td>
        <td>{$statusBadge}</td>
        <td>{$ipAddress}</td>
    </tr>
    ";

    $slno++;
}

$tableHtml .= "</tbody>";

/* =========================
   RESPONSE
========================= */
if ($slno === 1) {
    echo json_encode([
        'success' => false,
        'message' => 'No data found in the given date range.'
    ]);
} else {
    echo json_encode([
        'success'   => true,
        'message'   => 'success',
        'tableHtml' => $tableHtml
    ]);
}

$conn->close();
