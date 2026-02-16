<?php
include_once("../../config/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Use prepared statement to prevent SQL injection
    $query = "SELECT image FROM doctor WHERE id = ? ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id); // 'i' indicates the parameter is an integer
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        
        while ($row = $result->fetch_assoc()) {
            $imagePath = $row['image'];
            
            // Output the image inside a div
            echo '<div class="image-container text-center">';
            echo '<img src="./inc/' . htmlspecialchars($imagePath) . '" alt="Doctor Image" style="width:100px;height:100px;"/>';
            echo '</div>';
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
