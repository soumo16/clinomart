<?php
include_once("../../config/config.php");

$executive = $_POST['executive'];
$fromDate = $_POST['fromDate'];
$toDate = $_POST['toDate'];

// Sanitize input (you should implement a more robust sanitization method)
$fromDate = $conn->real_escape_string($fromDate);
$toDate = $conn->real_escape_string($toDate);
$executive = $conn->real_escape_string($executive);

$query = "SELECT b.date_created, b.status AS boardStatus, e.name AS executiveName, b.id, b.executive_id AS executiveId, COUNT(b.id) AS onboardingCount
          FROM clinics AS b
          JOIN users AS e ON b.executive_id = e.sl_no
          WHERE b.date_created BETWEEN '$fromDate' AND '$toDate'";

// Add condition for customer name only if it is provided
if (!empty($executive)) {
    $query .= " AND b.executive_id = '$executive'";
}

$query .= " GROUP BY b.executive_id ORDER BY b.id";


$result = $conn->query($query);



// Format the result as an HTML table
$tableHtml = "<thead class='thead-dark'><tr class='center aligned'><th>Sl</th><th>Date</th><th>Name</th><th>Onboardings</th><th>View More</th></tr></thead>";
$slno = 1;

while ($row = $result->fetch_assoc()) {
    $executiveId = $row['executiveId'];
    $tableHtml .= "<tr class='center aligned'>";
    $tableHtml .= "<td align=center>$slno</td>";
    $tableHtml .= "<td align=center class=''>{$row['date_created']}</td>";
    $tableHtml .= "<td align=center>{$row['executiveName']}</td>";
    $tableHtml .= "<td align=center>{$row['onboardingCount']}</td>";
    $tableHtml .= "<td align='center'><button type='button' class='btn btn-primary' onclick='fetchBoarding($executiveId)'>View More</button></td>";
    $tableHtml .= "</tr>";
    $slno++;
}

if ($slno == 1) {
    $response['message'] = 'No data found in the given date range.';
} else {
    // Add the HTML table to the response array
    $response['tableHtml'] = $tableHtml;

    // Add a success flag to the response array
    $response['success'] = true;
    $response['message'] = 'success';
}
echo json_encode($response);
$conn->close();
