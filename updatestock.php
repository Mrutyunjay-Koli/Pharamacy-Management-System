<?php
// update-stock.php

// Connect to database
$conn = mysqli_connect("localhost", "username", "password", "database");

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// Update stock quantity
if (isset($_POST['action']) && $_POST['action'] == 'add') {
  $medicineId = $_POST['medicineId'];
  $quantity = $_POST['quantity'];
  $query = "UPDATE medicines SET stock_quantity = stock_quantity - $quantity WHERE id = $medicineId";
  mysqli_query($conn, $query);
} elseif (isset($_POST['action']) && $_POST['action'] == 'order') {
  $cartItems = $_POST['cartItems'];
  foreach ($cartItems as $item) {
    $medicineId = $item['medicineId'];
    $quantity = $item['quantity'];
    $query = "UPDATE medicines SET stock_quantity = stock_quantity - $quantity WHERE id = $medicineId";
    mysqli_query($conn, $query);
  }
  // Update order status in database
  $query = "UPDATE orders SET order_status = 'pending' WHERE id = LAST_INSERT_ID()";
  mysqli_query($conn, $query);
}

mysqli_close($conn);
?>