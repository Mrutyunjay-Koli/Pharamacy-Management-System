<?php

session_start();
require_once "db.php";

/*
    Works against the flat `orders` table: one row per medicine per order,
    all rows of one checkout sharing the same string order_id (e.g. ORD1713802345).
    The order_id + phone pair acts as a simple verification.
*/

$errors = [];
$order = null;
$order_items = [];
$order_total = 0;
$searched = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $searched = true;

    $order_id = strtoupper(trim($_POST['order_id'] ?? ''));
    $phone    = trim($_POST['phone'] ?? '');

    if ($order_id === '') {
        $errors[] = "Please enter your Order ID.";
    }

    if ($phone === '') {
        $errors[] = "Please enter the phone number used for the order.";
    }

    if (empty($errors)) {

        $stmt = mysqli_prepare($conn,
            "SELECT customer_name, phone, address, payment_method, medicine_name,
                    quantity, total_price, status, order_date
             FROM orders
             WHERE order_id = ? AND phone = ?
             ORDER BY id ASC"
        );
        mysqli_stmt_bind_param($stmt, "ss", $order_id, $phone);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($result)) {
            if ($order === null) {
                // order-level fields are repeated on every row; take them from the first
                $order = [
                    'order_id'       => $order_id,
                    'customer_name'  => $row['customer_name'],
                    'address'        => $row['address'],
                    'payment_method' => $row['payment_method'],
                    'status'         => $row['status'],
                    'order_date'     => $row['order_date'],
                ];
            }
            $order_items[] = $row;
            $order_total += $row['total_price'];
        }
        mysqli_stmt_close($stmt);

        if ($order === null) {
            $errors[] = "No order found. Please check your Order ID and phone number.";
        }
    }
}

mysqli_close($conn);

$status_steps = ['Processing', 'Shipped', 'Delivered'];

$status_labels = [
    'Processing' => 'Order Placed',
    'Shipped'    => 'Shipped',
    'Delivered'  => 'Delivered',
];

$is_cancelled = $order && $order['status'] === 'Cancelled';

$current_step_index = 0;
if ($order && !$is_cancelled) {
    $idx = array_search($order['status'], $status_steps);
    $current_step_index = ($idx === false) ? 0 : $idx;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Track Order | Pharmacy</title>

    <link rel="stylesheet" href="track_order.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        /* status values now match the orders table: Processing / Shipped / Delivered / Cancelled */
        .status-processing { background: #fff4e0; color: #d98a00; }
        .status-shipped    { background: #eee6ff; color: #7a4fd9; }
        .status-delivered  { background: #e3f9e9; color: #2e8b57; }
        .status-cancelled  { background: #fdeeee; color: #c0392b; }
    </style>

</head>

<body>

<header class="header">

    <a href="home.html" class="logo">
        <img src="images/logo3.png" alt="Pharmacy Logo">
    </a>

    <nav class="navbar">
        <a href="home.html">Home</a>
        <a href="medicine2.php">Medicines</a>
        <a href="contact.php">Contact</a>
        <a href="faq.html">FAQ</a>
        <a href="#" class="active">Track Order</a>
    </nav>

    <div class="header-icons">
        <a href="cart.php">
            <i class="fa-solid fa-cart-shopping"></i>
        </a>
    </div>

</header>

<section class="track-wrapper">

    <div class="track-search-card">

        <h1>Track Your Order</h1>

        <p>
            Enter your Order ID and the phone number
            you used at checkout to see its status.
        </p>

        <?php if (!empty($errors)): ?>

            <div class="error-box">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

        <?php endif; ?>

        <form method="POST" class="track-form">

            <div class="form-row">

                <div>
                    <label for="order_id">Order ID</label>
                    <input
                        type="text"
                        id="order_id"
                        name="order_id"
                        placeholder="e.g. ORD1713802345"
                        value="<?php echo htmlspecialchars($_POST['order_id'] ?? ''); ?>"
                        required
                    >
                </div>

                <div>
                    <label for="phone">Phone Number</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="Used at checkout"
                        value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                        required
                    >
                </div>

            </div>

            <button type="submit" class="track-btn">
                <i class="fa-solid fa-magnifying-glass"></i>
                Track Order
            </button>

        </form>

    </div>

    <?php if ($order): ?>

        <div class="order-result-card">

            <div class="order-result-header">

                <div>
                    <span class="order-label">Order <?php echo htmlspecialchars($order['order_id']); ?></span>
                    <h2>
                        Placed on
                        <?php echo date("d M Y", strtotime($order['order_date'])); ?>
                    </h2>
                </div>

                <span class="status-pill status-<?php echo htmlspecialchars(strtolower($order['status'])); ?>">
                    <?php echo htmlspecialchars($order['status']); ?>
                </span>

            </div>

            <?php if ($is_cancelled): ?>

                <p style="color:#c0392b; font-weight:600; margin-bottom:1.5rem;">
                    This order has been cancelled.
                </p>

            <?php else: ?>

                <div class="status-tracker">

                    <?php foreach ($status_steps as $index => $step_key): ?>

                        <div class="status-step <?php echo ($index <= $current_step_index) ? 'completed' : ''; ?>">

                            <div class="status-dot">
                                <?php if ($index <= $current_step_index): ?>
                                    <i class="fa-solid fa-check"></i>
                                <?php endif; ?>
                            </div>

                            <span class="status-step-label">
                                <?php echo htmlspecialchars($status_labels[$step_key]); ?>
                            </span>

                        </div>

                        <?php if ($index < count($status_steps) - 1): ?>
                            <div class="status-line <?php echo ($index < $current_step_index) ? 'completed' : ''; ?>"></div>
                        <?php endif; ?>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <div class="order-items-list">

                <h3>Items in this order</h3>

                <?php foreach ($order_items as $item): ?>

                    <div class="order-item-row">

                        <span class="item-name">
                            <?php echo htmlspecialchars($item['medicine_name']); ?>
                        </span>

                        <span class="item-qty">
                            x<?php echo (int) $item['quantity']; ?>
                        </span>

                        <span class="item-subtotal">
                            ₹<?php echo number_format($item['total_price'], 2); ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="order-footer-info">

                <div>
                    <span class="label">Delivery Address</span>
                    <p><?php echo htmlspecialchars($order['address']); ?></p>
                </div>

                <div>
                    <span class="label">Payment Method</span>
                    <p><?php echo $order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Online Payment'; ?></p>
                </div>

                <div class="order-total">
                    <span class="label">Total</span>
                    <p>₹<?php echo number_format($order_total, 2); ?></p>
                </div>

            </div>

        </div>

    <?php elseif ($searched && empty($errors)): ?>

        <div class="no-order-found">
            <i class="fa-solid fa-box-open"></i>
            <p>No order found for the details provided.</p>
        </div>

    <?php endif; ?>

</section>

<footer>
    <p>© <?php echo date("Y"); ?> Pharmacy. All Rights Reserved.</p>
</footer>

</body>
</html>
