<?php
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Use prepared statement to prevent SQL injection
    $query = "SELECT images FROM onboardings WHERE id = ? ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id); // 'i' indicates the parameter is an integer
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        
        while ($row = $result->fetch_assoc()) {
            $imagesJson = $row['images'];
            $imagesArray = json_decode($imagesJson, true); // Decode JSON data
        
            // Output the images inside a table
            echo '<table class="table text-center">';
            echo '<tr>';
            foreach ($imagesArray as $image) {
                $imagePath = 'inc/' . htmlspecialchars($image['path']);
                echo '<td>';
                echo '<div class="image-container">';
                echo '<img src="' . $imagePath . '" alt="Doctor Image" style="width:150px;height:150px;"/> ';
                echo '</div>';
                echo '</td>';
            }
            echo '</tr>';
            echo '</table>';
        }
        
    } else {
        echo "<h3 class='text-center text-danger'>No image found for this doctor.</h3>";
    }

    // Close the statement
    $stmt->close();
} else {
    echo "<p>Invalid request.</p>";
}
?>
