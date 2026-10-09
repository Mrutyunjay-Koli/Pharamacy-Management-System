<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'image');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;

if (!$order_id) {
    die("Invalid order ID.");
}

// Fetch all medicines related to this order_id
$stmt = $conn->prepare("SELECT medicine_name, quantity, total_price, order_date, status FROM orders WHERE order_id = ?");
$stmt->bind_param("s", $order_id);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();

if (empty($orders)) {
    die("Order not found.");
}



// Calculate time difference
$order_time = strtotime($orders[0]['order_date']);
$current_time = time();
$time_diff = ($current_time - $order_time) / 60; // Convert to minutes
?>

<?php if ($orders[0]['status'] == 'Processing' && $time_diff <= 10): ?>
    <form action="cancel_order.php" method="POST">
        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
        <button type="submit" class="cancel-btn">Cancel Order</button>
    </form>
<?php endif; 






$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            text-align: center;
            padding: 20px;
        }

        .tracking-container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #333;
        }

        .order-details {
            text-align: left;
            margin-bottom: 20px;
        }

        .order-details p {
            margin: 5px 0;
        }

        .status-tracker {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding: 10px;
            background: #eaeaea;
            border-radius: 10px;
            position: relative;
        }

        .status-step {
            text-align: center;
            flex: 1;
            position: relative;
        }

        .status-step .icon {
            display: inline-block;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #ccc;
            color: white;
            line-height: 30px;
            font-weight: bold;
        }

        .status-step.active .icon {
            background: #4CAF50;
        }

        .status-step span {
            display: block;
            font-size: 12px;
            margin-top: 5px;
            color: #666;
        }

        .status-bar {
            position: absolute;
            top: 15px;
            left: 15%;
            width: 70%;
            height: 5px;
            background: #ccc;
            z-index: -1;
        }

        .status-bar.active {
            background: #4CAF50;
        }

        .print-btn {
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 16px;
            color: white;
            background: #4CAF50;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .print-btn:hover {
            background: #45a049;
        }

        .message{
            h2{
                color: #45a049;
            }
        }



        .nav-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background: #007bff;
            color: white;
            border: none;
            padding: 12px 15px;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
            transition: background 0.3s ease-in-out;
        }

        .nav-button:hover {
            background: #0056b3;
        }



        .cancel-btn {
        margin-top: 20px;
        padding: 10px 20px;
        font-size: 16px;
        color: white;
        background: red;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .cancel-btn:hover {
        background: darkred;
    }

    
    </style>
</head>
<body>

<div class="tracking-container" id="tracking-container">
    <h2>Order Tracking</h2>
    
    <div class="order-details">
        <h3>Order Details:</h3>
        <p><strong>Order ID:</strong> <?php echo $order_id; ?></p>
        <?php foreach ($orders as $order): ?>
            <p><strong>Medicine:</strong> <?php echo $order['medicine_name']; ?></p>
            <p><strong>Quantity:</strong> <?php echo $order['quantity']; ?></p>
            <p><strong>Total Price:</strong> ₹<?php echo number_format($order['total_price'], 2); ?></p>
            <hr>
        <?php endforeach; ?>

        <p><strong>Order Date:</strong> <?php echo date('d M Y, H:i A', strtotime($orders[0]['order_date'])); ?></p>
        <p><strong>Status:</strong> <?php echo $orders[0]['status']; ?></p>
    </div>
    
    <div class="message">
        <h2>Pay After Order Is Delivered</h2>
        <h3>(Download your Bill or Remember your Order Id for tracking your order)</h3>
    </div>



    <div class="status-tracker">
        <div class="status-bar <?php if ($orders[0]['status'] != 'Processing') echo 'active'; ?>"></div>

        <div class="status-step <?php if ($orders[0]['status'] == 'Processing' || $orders[0]['status'] == 'Shipped' || $orders[0]['status'] == 'Delivered') echo 'active'; ?>">
            <span class="icon">✓</span>
            <span>Processing</span>
        </div>

        <div class="status-step <?php if ($orders[0]['status'] == 'Shipped' || $orders[0]['status'] == 'Delivered') echo 'active'; ?>">
            <span class="icon">🚚</span>
            <span>Shipped</span>
        </div>

        <div class="status-step <?php if ($orders[0]['status'] == 'Delivered') echo 'active'; ?>">
            <span class="icon">📦</span>
            <span>Delivered</span>
        </div>
    </div>

    <button class="print-btn" onclick="printOrder()">Print</button>
</div>


<button class="nav-button">
<a href="medicine1.php">Go to Home Page</a>

    </button>

<script>
    function printOrder() {
        let printContents = document.getElementById("tracking-container").innerHTML;
        let originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>

</body>
</html>
