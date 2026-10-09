<?php
header('Content-Type: application/json'); // Make sure the response is JSON

// Connect to your database or storage system
$conn = mysqli_connect('localhost', 'root', '', 'stockupdate');

// Check connection
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Get the medicine name and quantity from the request
$medicineName = $_POST['medicineName'];
$quantity = $_POST['quantity'];

// Prepare the SELECT statement
$stmt = $conn->prepare("SELECT stock FROM medicinesup WHERE name = ?");
$stmt->bind_param("s", $medicineName);

if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Error executing query: ' . $stmt->error]);
    exit;
}

$result = $stmt->get_result();
$row = $result->fetch_assoc();
if (!$row) {
    echo json_encode(['success' => false, 'message' => 'Medicine not found']);
    exit;
}

$current_stock = $row['stock'];

// Check if there's enough stock
if ($current_stock < $quantity) {
    echo json_encode(['success' => false, 'message' => 'Not enough stock available. Current stock: ' . $current_stock]);
    exit;
}

// Prepare the UPDATE statement
$update_stmt = $conn->prepare("UPDATE medicinesup SET stock = stock - ? WHERE name = ?");
$update_stmt->bind_param("is", $quantity, $medicineName);

if (!$update_stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Error updating stock: ' . $update_stmt->error]);
} else {
    echo json_encode(['success' => true, 'message' => 'Stock updated successfully!']);
}

// Close the connections
$stmt->close();
$update_stmt->close();
$conn->close();
?>
