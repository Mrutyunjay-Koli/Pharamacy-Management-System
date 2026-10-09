<?php
header('Content-Type: application/json');
$conn = new mysqli('localhost', 'root', '', 'image');

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $conn->connect_error]);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['tracking_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Tracking ID missing']);
    exit();
}

$tracking_id = $data['tracking_id'];

$conn->begin_transaction();
try {
    // Get all ordered items for this tracking ID
    $result = $conn->query("SELECT medicine_name, quantity FROM orders WHERE tracking_id = '$tracking_id'");

    while ($row = $result->fetch_assoc()) {
        $name = $row['medicine_name'];
        $quantity = $row['quantity'];

        // Reduce stock
        $update_stmt = $conn->prepare("UPDATE upload SET stock = stock - ? WHERE name = ?");
        $update_stmt->bind_param("is", $quantity, $name);
        $update_stmt->execute();
        $update_stmt->close();
    }

    // Update order status
    $conn->query("UPDATE orders SET order_status = 'Confirmed' WHERE tracking_id = '$tracking_id'");

    $conn->commit();
    echo json_encode(['status' => 'success', 'message' => 'Stock updated successfully']);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>
