<?php
require_once "db.php";

// Fetch orders grouped by order_id
$sql = "SELECT order_id, customer_name, phone, address, status, 
GROUP_CONCAT(CONCAT(medicine_name, ' (Qty: ', quantity, ') - ₹', total_price) SEPARATOR '<br>') AS medicines
FROM orders 
WHERE status != 'Cancelled' 
GROUP BY order_id 
ORDER BY order_date DESC";


$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Orders</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin: 20px; background: #f8f8f8; }
        h2 { color: #333; }
        table { width: 90%; margin: auto; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #4CAF50; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        select { padding: 5px; }
    </style>
<script>
    function goBack() {
        window.history.back();
    }
</script>
</head>
<body>

    <h2>Admin - Orders List</h2>
    <button onclick="goBack()" style="position: absolute; left: 20px; top: 20px; font-size: 18px; padding: 10px 20px; background: #333; color: white; border: none; cursor: pointer; border-radius: 5px;">
    ← Go Back
</button>

    <div class="container">
        <table>
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Medicines Ordered</th>
                <th>Status</th>
            </tr>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['order_id'] ?></td>
                        <td><?= htmlspecialchars($row['customer_name']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['address']) ?></td>
                        <td><?= $row['medicines'] ?></td>
                        <td>
                            <select class="status-dropdown" data-order-id="<?= $row['order_id'] ?>">
                                <option value="Processing" <?= $row['status'] == 'Processing' ? 'selected' : '' ?>>Processing</option>
                                <option value="Shipped" <?= $row['status'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                                <option value="Delivered" <?= $row['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                            </select>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No orders found.</td></tr>
            <?php endif; ?>
        </table>
    </div>

    <script>
        document.querySelectorAll(".status-dropdown").forEach(dropdown => {
            dropdown.addEventListener("change", function() {
                let orderId = this.getAttribute("data-order-id");
                let newStatus = this.value;

                fetch("update_status.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ order_id: orderId, status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status !== "success") {
                        alert("Failed to update order status: " + data.message);
                    }
                })
                .catch(error => {
                    alert("Error: " + error.message);
                });
            });
        });
    </script>

</body>
</html>

<?php
$conn->close();
?>
