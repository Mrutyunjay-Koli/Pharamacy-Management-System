<?php

session_start();
require_once "db.php";

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/*
    Handle cart actions (increase / decrease / remove)
    Each action comes in as a POST so we don't risk
    changing the cart on a simple page refresh.
*/

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action'], $_POST['medicine_id'])) {

    $action = $_POST['action'];
    $medicine_id = intval($_POST['medicine_id']);

    if (isset($_SESSION['cart'][$medicine_id])) {

        if ($action === "increase") {

            $stock_query = "SELECT stock FROM medicines WHERE id = $medicine_id LIMIT 1";
            $stock_result = mysqli_query($conn, $stock_query);
            $stock_row = $stock_result ? mysqli_fetch_assoc($stock_result) : null;

            if ($stock_row && $_SESSION['cart'][$medicine_id] < $stock_row['stock']) {
                $_SESSION['cart'][$medicine_id]++;
            }

        } elseif ($action === "decrease") {

            $_SESSION['cart'][$medicine_id]--;

            if ($_SESSION['cart'][$medicine_id] <= 0) {
                unset($_SESSION['cart'][$medicine_id]);
            }

        } elseif ($action === "remove") {

            unset($_SESSION['cart'][$medicine_id]);

        }

    }

    header("Location: cart.php");
    exit();

}

$cart_items = [];
$grand_total = 0;

if (count($_SESSION['cart']) > 0) {

    $ids_safe = array_map('intval', array_keys($_SESSION['cart']));
    $ids_list = implode(',', $ids_safe);

    $query = "SELECT id, name, price, stock, image, category
              FROM medicines
              WHERE id IN ($ids_list)";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Error fetching cart items: " . mysqli_error($conn));
    }

    while ($medicine = mysqli_fetch_assoc($result)) {

        $qty = $_SESSION['cart'][$medicine['id']];

        if ($qty > $medicine['stock']) {
            $qty = $medicine['stock'];
            $_SESSION['cart'][$medicine['id']] = $qty;
        }

        $subtotal = $medicine['price'] * $qty;
        $grand_total += $subtotal;

        $cart_items[] = [
            'id'       => $medicine['id'],
            'name'     => $medicine['name'],
            'category' => $medicine['category'],
            'image'    => $medicine['image'],
            'price'    => $medicine['price'],
            'stock'    => $medicine['stock'],
            'qty'      => $qty,
            'subtotal' => $subtotal,
        ];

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

    <title>My Cart | Pharmacy</title>

    <link rel="stylesheet" href="cart.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<header class="header">

    <a href="home.html" class="logo">
        <img src="images/logo3.png" alt="Pharmacy Logo">
    </a>

    <nav class="navbar">
        <a href="home.html">Home</a>
        <a href="medicine2.php">Medicines</a>
        <a href="contact.html">Contact</a>
        <a href="faq.html">FAQ</a>
        <a href="track_order.php">Track Order</a>
    </nav>

</header>

<section class="cart-wrapper">

    <h1 class="cart-title">My Cart</h1>

    <?php if (count($cart_items) === 0): ?>

        <div class="empty-cart">

            <i class="fa-solid fa-cart-shopping"></i>

            <h3>Your cart is empty</h3>

            <p>Looks like you haven't added any medicines yet.</p>

            <a href="medicine2.php" class="shop-btn">
                Browse Medicines
            </a>

        </div>

    <?php else: ?>

        <div class="cart-grid">

            <!-- CART ITEMS -->
            <div class="cart-items-card">

                <?php foreach ($cart_items as $item): ?>

                    <div class="cart-row">

                        <img
                            src="<?php echo htmlspecialchars($item['image']); ?>"
                            alt="<?php echo htmlspecialchars($item['name']); ?>"
                        >

                        <div class="cart-row-info">

                            <span class="category">
                                <?php echo htmlspecialchars($item['category']); ?>
                            </span>

                            <h4>
                                <?php echo htmlspecialchars($item['name']); ?>
                            </h4>

                            <p class="unit-price">
                                ₹<?php echo number_format($item['price'], 2); ?> each
                            </p>

                            <?php if ($item['qty'] >= $item['stock']): ?>

                                <span class="stock-note">
                                    Max stock reached
                                </span>

                            <?php endif; ?>

                        </div>

                        <div class="qty-controls">

                            <form method="POST">
                                <input type="hidden" name="medicine_id" value="<?php echo $item['id']; ?>">
                                <input type="hidden" name="action" value="decrease">
                                <button type="submit" class="qty-btn">
                                    <i class="fa-solid fa-minus"></i>
                                </button>
                            </form>

                            <span class="qty-value">
                                <?php echo $item['qty']; ?>
                            </span>

                            <form method="POST">
                                <input type="hidden" name="medicine_id" value="<?php echo $item['id']; ?>">
                                <input type="hidden" name="action" value="increase">
                                <button
                                    type="submit"
                                    class="qty-btn"
                                    <?php echo ($item['qty'] >= $item['stock']) ? "disabled" : ""; ?>
                                >
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </form>

                        </div>

                        <div class="cart-row-subtotal">
                            ₹<?php echo number_format($item['subtotal'], 2); ?>
                        </div>

                        <form method="POST" class="remove-form">
                            <input type="hidden" name="medicine_id" value="<?php echo $item['id']; ?>">
                            <input type="hidden" name="action" value="remove">
                            <button type="submit" class="remove-btn" title="Remove item">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- ORDER TOTALS -->
            <div class="cart-summary-card">

                <h2>Order Summary</h2>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>₹<?php echo number_format($grand_total, 2); ?></span>
                </div>

                <div class="summary-row">
                    <span>Delivery</span>
                    <span>Free</span>
                </div>

                <div class="summary-row total-row">
                    <span>Total</span>
                    <span>₹<?php echo number_format($grand_total, 2); ?></span>
                </div>

                <a href="checkout.php" class="checkout-btn">
                    Proceed to Checkout
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

                <a href="medicine2.php" class="continue-link">
                    <i class="fa-solid fa-arrow-left"></i>
                    Continue Shopping
                </a>

            </div>

        </div>

    <?php endif; ?>

</section>

<footer>
    <p>© <?php echo date("Y"); ?> Pharmacy. All Rights Reserved.</p>
</footer>

</body>
</html>
