<?php
header('Content-Type: application/json');
$conn = new mysqli('localhost', 'root', '', 'image');

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit();
}

// Read raw JSON input
$raw_data = file_get_contents("php://input");
$data = json_decode($raw_data, true);

// Validate JSON input
if ($data === null) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON input: ' . json_last_error_msg()]);
    exit();
}

$order_id = $data['order_id'] ?? null;
$new_status = $data['status'] ?? null;

if (!$order_id || !$new_status) {
    echo json_encode(['status' => 'error', 'message' => 'Missing order_id or status']);
    exit();
}

// Update the order status
$stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
$stmt->bind_param("ss", $new_status, $order_id);
$stmt->execute();
$stmt->close();

// Ensure clean JSON response
ob_clean();

echo json_encode(['status' => 'success', 'message' => 'Order status updated successfully']);

$conn->close();
?>
