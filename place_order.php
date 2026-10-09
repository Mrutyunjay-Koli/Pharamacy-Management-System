<?php

session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: checkout.php");
    exit();
}

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    header("Location: medicine2.php?error=" . urlencode("Your cart is empty"));
    exit();
}

$full_name      = trim($_POST['full_name'] ?? '');
$phone          = trim($_POST['phone'] ?? '');
$address_line   = trim($_POST['address'] ?? '');
$city           = trim($_POST['city'] ?? '');
$pincode        = trim($_POST['pincode'] ?? '');
$payment_method = trim($_POST['payment_method'] ?? 'cod');

$error = "";

if ($full_name === '' || $phone === '' || $address_line === '' || $city === '' || $pincode === '') {
    $error = "Please fill in all shipping details.";
}

if (!in_array($payment_method, ['cod', 'online'], true)) {
    $payment_method = 'cod';
}

$order_id    = "ORD" . time();
$full_address = $address_line . ", " . $city . " - " . $pincode;
$placed_items = [];
$grand_total  = 0;

if ($error === "") {

    mysqli_begin_transaction($conn);

    try {

        foreach ($_SESSION['cart'] as $medicine_id => $quantity) {

            $medicine_id = (int) $medicine_id;
            $quantity    = (int) $quantity;

            if ($quantity <= 0) {
                continue;
            }

            // 1. Look up the medicine (lock the row so concurrent orders can't oversell)
            $select_stmt = mysqli_prepare($conn, "SELECT name, price, stock FROM medicines WHERE id = ? FOR UPDATE");
            mysqli_stmt_bind_param($select_stmt, "i", $medicine_id);
            mysqli_stmt_execute($select_stmt);
            $result = mysqli_stmt_get_result($select_stmt);
            $medicine = mysqli_fetch_assoc($result);
            mysqli_stmt_close($select_stmt);

            if (!$medicine) {
                throw new Exception("A medicine in your cart is no longer available.");
            }

            if ($medicine['stock'] < $quantity) {
                throw new Exception("Insufficient stock for " . $medicine['name'] . ". Available: " . $medicine['stock'] . ", requested: " . $quantity);
            }

            // 2. Deduct stock
            $update_stmt = mysqli_prepare($conn, "UPDATE medicines SET stock = stock - ? WHERE id = ? AND stock >= ?");
            mysqli_stmt_bind_param($update_stmt, "iii", $quantity, $medicine_id, $quantity);
            mysqli_stmt_execute($update_stmt);

            if (mysqli_stmt_affected_rows($update_stmt) === 0) {
                mysqli_stmt_close($update_stmt);
                throw new Exception("Could not update stock for " . $medicine['name'] . ".");
            }
            mysqli_stmt_close($update_stmt);

            // 3. Insert the order line (all lines of this checkout share one order_id)
            $line_total = $medicine['price'] * $quantity;

            $insert_stmt = mysqli_prepare($conn,
                "INSERT INTO orders (order_id, customer_name, phone, address, payment_method, medicine_name, quantity, total_price, status, order_date)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Processing', NOW())"
            );
            mysqli_stmt_bind_param(
                $insert_stmt, "ssssssid",
                $order_id, $full_name, $phone, $full_address, $payment_method,
                $medicine['name'], $quantity, $line_total
            );
            mysqli_stmt_execute($insert_stmt);
            mysqli_stmt_close($insert_stmt);

            $placed_items[] = [
                'name'     => $medicine['name'],
                'quantity' => $quantity,
                'subtotal' => $line_total,
            ];
            $grand_total += $line_total;
        }

        if (count($placed_items) === 0) {
            throw new Exception("Your cart has no valid items.");
        }

        mysqli_commit($conn);

        // Order is saved: empty the cart
        $_SESSION['cart'] = [];

    } catch (Exception $e) {

        mysqli_rollback($conn);
        $error = $e->getMessage();

    }
}

mysqli_close($conn);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?php echo $error === "" ? "Order Placed" : "Order Failed"; ?> | Pharmacy</title>

    <link rel="stylesheet" href="add_to_cart.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .order-id-box {
            background: #f0f7f3;
            border: 1px dashed #2e8b57;
            border-radius: 10px;
            padding: 0.8rem 1rem;
            margin: 1rem 0 1.4rem;
            font-size: 0.95rem;
            color: #333;
        }
        .order-id-box strong {
            font-size: 1.2rem;
            color: #2e8b57;
            letter-spacing: 0.5px;
        }
        .order-lines {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.4rem;
            font-size: 0.92rem;
            text-align: left;
        }
        .order-lines th, .order-lines td {
            padding: 0.5rem 0.4rem;
            border-bottom: 1px solid #eee;
        }
        .order-lines tfoot td {
            font-weight: 700;
            border-bottom: none;
        }
        .error-icon {
            font-size: 3.5rem;
            color: #d9534f;
            margin-bottom: 0.75rem;
        }
    </style>

</head>

<body>

<div class="cart-confirm-wrapper">

    <div class="cart-confirm-card">

        <?php if ($error === ""): ?>

            <div class="success-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <h2>Order Placed Successfully!</h2>

            <p class="success-sub">
                Thank you, <?php echo htmlspecialchars($full_name); ?>. Your order is now being processed.
            </p>

            <div class="order-id-box">
                Your Order ID<br>
                <strong><?php echo htmlspecialchars($order_id); ?></strong><br>
                <small>Keep this ID and your phone number to track the order.</small>
            </div>

            <table class="order-lines">
                <thead>
                    <tr>
                        <th>Medicine</th>
                        <th>Qty</th>
                        <th style="text-align:right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($placed_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo (int) $item['quantity']; ?></td>
                            <td style="text-align:right;">₹<?php echo number_format($item['subtotal'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2">Total (<?php echo $payment_method === 'cod' ? 'Cash on Delivery' : 'Online Payment'; ?>)</td>
                        <td style="text-align:right;">₹<?php echo number_format($grand_total, 2); ?></td>
                    </tr>
                </tfoot>
            </table>

            <div class="cart-confirm-actions">

                <a href="medicine2.php" class="btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Continue Shopping
                </a>

                <a href="track_order.php" class="btn-primary">
                    Track Order
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        <?php else: ?>

            <div class="error-icon">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>

            <h2>Order Could Not Be Placed</h2>

            <p class="success-sub">
                <?php echo htmlspecialchars($error); ?>
            </p>

            <div class="cart-confirm-actions">

                <a href="cart.php" class="btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Cart
                </a>

                <a href="checkout.php" class="btn-primary">
                    Try Again
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
