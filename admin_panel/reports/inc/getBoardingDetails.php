<?php
include_once("../../config/config.php");

$id = $_POST['id'];

// Fetch data based on the ID
$query = "SELECT * FROM clinics WHERE executive_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
echo '<h2 class="text-center">Onboarding Details</h2>';
echo '<table class="table table-bordered text-center">
            <thead class="thead-dark">
                <tr>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Category</th>
                    <th>Contact</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $name = htmlspecialchars($row['clinic_name']);
        $clinicCode = htmlspecialchars($row['clinicCode']);

        $contact = htmlspecialchars($row['phoneNumber']);
        $address = htmlspecialchars($row['addressLine1']);
        $category = htmlspecialchars($row['category']);


        echo "
                <tr>
                    <td>$name</td>
                    <td>$clinicCode</td>

                    <td>$category</td>
                    <td>$contact</td>
                    <td>$address</td>
                </tr>";
    }
} else {
    echo '
                <tr>
                    <td colspan="4" class="text-center">No details found.</td>
                </tr>';
}

echo '
            </tbody>
        </table>';

$stmt->close();
$conn->close();
