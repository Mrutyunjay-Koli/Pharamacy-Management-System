<?php
// Connect to the database
$conn = mysqli_connect("localhost", "root", "", "medicines");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get the medicine information from the form
$medicine_id = $_POST['medicine_id'];
$quantity = $_POST['quantity'];

// Check if the medicine already exists in the stock
$sql = "SELECT * FROM stock WHERE medicine_id = '$medicine_id'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    // Update the existing stock quantity
    $sql = "UPDATE stock SET quantity = quantity + '$quantity' WHERE medicine_id = '$medicine_id'";
    mysqli_query($conn, $sql);
} else {
    // Add a new stock entry
    $sql = "INSERT INTO stock (medicine_id, quantity, date_added) VALUES ('$medicine_id', '$quantity', NOW())";
    mysqli_query($conn, $sql);
}

// Close the connection
mysqli_close($conn);
?>