<?php
include_once("../../config/config.php");
header('Content-Type: application/json');

$fromDateRaw = $_POST['fromDate'] ?? '';
$toDateRaw   = $_POST['toDate'] ?? '';

$fromDate = date('Y-m-d', strtotime($fromDateRaw));
$toDate   = date('Y-m-d', strtotime($toDateRaw));

$fromDate = mysqli_real_escape_string($conn, $fromDate);
$toDate   = mysqli_real_escape_string($conn, $toDate);

/* =========================
   QUERY: PATIENT LOGIN REPORT
========================= */
$query = "
    SELECT 
        pl.patient_id,
        p.patient_id AS patientCode,
        CONCAT(p.fname, ' ', p.lname) AS patient_name,
        COUNT(pl.id) AS login_count,
        MAX(CONCAT(pl.login_date, ' ', pl.login_time)) AS last_login,
        MAX(CONCAT(pl.logout_date, ' ', pl.logout_time)) AS last_logout
    FROM patient_login pl
    INNER JOIN patients p ON p.id = pl.patient_id
    WHERE pl.login_date BETWEEN '$fromDate' AND '$toDate'
    GROUP BY pl.patient_id
    ORDER BY pl.id DESC
";

$result = mysqli_query($conn, $query);

/* =========================
   BUILD TABLE
========================= */
$tableHtml = "
<thead class='thead-dark'>
<tr class='center aligned'>
    <th>Sl</th>
    <th>Patient Name</th>
    <th>Patient ID</th>
    <th>Total Logins</th>
    <th>Last Login</th>
    <th>Last Logout</th>
</tr>
</thead>
<tbody>
";

$slno = 1;

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {

        $lastLogout = (!empty($row['last_logout'])) ? $row['last_logout'] : '-';

        $tableHtml .= "
        <tr class='center aligned'>
            <td>{$slno}</td>
            <td>{$row['patient_name']}</td>
            <td>{$row['patientCode']}</td>
            <td>{$row['login_count']}</td>
            <td>{$row['last_login']}</td>
            <td>{$lastLogout}</td>
        </tr>
        ";

        $slno++;
    }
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
