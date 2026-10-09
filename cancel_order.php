<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'image');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    // Fetch order details to check time difference and retrieve medicines
    $stmt = $conn->prepare("SELECT medicine_name, quantity, order_date, status FROM orders WHERE order_id = ?");
    $stmt->bind_param("s", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    if (!$orders) {
        die("Order not found.");
    }

    // Check cancellation eligibility
    $order_time = strtotime($orders[0]['order_date']);
    $current_time = time();
    $time_diff = ($current_time - $order_time) / 60; // Convert to minutes

    if ($orders[0]['status'] == 'Processing' && $time_diff <= 10) {
        // Add the stock back for each medicine in the order
        foreach ($orders as $order) {
            $update_stock_stmt = $conn->prepare("UPDATE upload SET stock = stock + ? WHERE name = ?");
            $update_stock_stmt->bind_param("is", $order['quantity'], $order['medicine_name']);
            $update_stock_stmt->execute();
            $update_stock_stmt->close();
        }

        // Update order status to "Cancelled"
        $update_order_stmt = $conn->prepare("UPDATE orders SET status = 'Cancelled' WHERE order_id = ?");
        $update_order_stmt->bind_param("s", $order_id);
        if ($update_order_stmt->execute()) {
            echo "<script>alert('Order Cancelled Successfully! Stock has been restored.'); window.location.href='medicine1.php?order_id=$order_id';</script>";
        } else {
            echo "<script>alert('Failed to cancel the order.'); window.location.href='tracking_page.php?order_id=$order_id';</script>";
        }
        $update_order_stmt->close();
    } else {
        echo "<script>alert('Cancellation time expired or order is already processed.'); window.location.href='tracking_page.php?order_id=$order_id';</script>";
    }
}

$conn->close();
?>
