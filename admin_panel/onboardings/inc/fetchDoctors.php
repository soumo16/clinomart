<?php
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Use prepared statement to prevent SQL injection
    $query = "SELECT * FROM doctor WHERE clinicId = ? ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id); // 'i' indicates the parameter is an integer
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Start the form for selecting invoices
        echo '<table class="table text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Registration</th>
                            <th>Joining Date</th>
                            <th>Username</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>';

        // Loop through each record
        while ($row = $result->fetch_assoc()) {
            $name = $row['name'];
            $address = $row['address'];
            $email = $row['email'];
            $mobile = $row['mobile'];
            $regId = $row['regId'];
            $joiningDate = $row['joiningDate'];
            $username = $row['username'];
            $status = $row['status'];

            
            

            echo '<tr>
                    <td class="invoice-number">' . $name . '</td>
                    <td class="invoice-number">' . $address . '</td>
                    <td>' . $email . '</td>
                    <td>' . $mobile . '</td>
                    <td>' . $regId . '</td>
                    <td>' . $joiningDate . '</td>
                    <td>' . $username . '</td>
                    <td>' . $status . '</td>
                  </tr>';

            
        }

        // Close the table and form for selecting invoices
        echo '</tbody>
              </table>';

        
    } else {
        echo "<h3 class='ui header center aligned'>No doctor found for this clinic.</h3>";
    }

    // Close the statement
    $stmt->close();
} else {
    echo "<p>Invalid request.</p>";
}
?>
