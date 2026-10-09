<?php
// Connect to the database
$conn = new mysqli('localhost', 'root', '', 'image');

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all image paths, prices, and dates from the database
$sql = "SELECT images, price, date FROM upload";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Start the image container div
    echo "<div class='image-grid'>";
    
    // Loop through all the rows to display multiple images with additional data
    while ($row = $result->fetch_assoc()) {
        // Assuming the image is stored in a directory named 'images'
        $imagePath = 'images/' . $row['images'];
        $price = htmlspecialchars($row['price']); // Sanitize output
        $date = htmlspecialchars($row['date']); // Sanitize output
        
        // Check if the image path is not empty
        if (!empty($row['images']) && file_exists($imagePath)) {
            // Display each image with additional information inside a grid item
            echo "<div class='image-item'>";
            echo "<img src='$imagePath' alt='Image' />";
            echo "<div class='image-info'>";
            echo "<p>Price: $$price</p>"; // Assuming price is a numeric value
            echo "<p>Date: $date</p>"; // Display date
            echo "</div>";
            echo "</div>";
        }
    }
    
    // Close the image container div
    echo "</div>";
} else {
    echo "No images found";
}

$conn->close();
?>
