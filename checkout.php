<?php

session_start();
require_once "db.php";

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {

    header("Location: medicine2.php?error=Your cart is empty");
    exit();

}

$cart = $_SESSION['cart'];
$ids_safe = array_map('intval', array_keys($cart));
$ids_list = implode(',', $ids_safe);

$query = "SELECT id, name, price, stock, image, category
          FROM medicines
          WHERE id IN ($ids_list)";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error fetching cart items: " . mysqli_error($conn));
}

$cart_items = [];
$grand_total = 0;

while ($medicine = mysqli_fetch_assoc($result)) {

    $qty = $cart[$medicine['id']];

    // Safety: never let quantity exceed current stock
    if ($qty > $medicine['stock']) {
        $qty = $medicine['stock'];
    }

    $subtotal = $medicine['price'] * $qty;
    $grand_total += $subtotal;

    $cart_items[] = [
        'id'       => $medicine['id'],
        'name'     => $medicine['name'],
        'category' => $medicine['category'],
        'image'    => $medicine['image'],
        'price'    => $medicine['price'],
        'qty'      => $qty,
        'subtotal' => $subtotal,
    ];

}

mysqli_close($conn);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Checkout | Pharmacy</title>

    <link rel="stylesheet" href="checkout.css">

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

<section class="checkout-wrapper">

    <h1 class="checkout-title">Checkout</h1>

    <div class="checkout-grid">

        <!-- ORDER SUMMARY -->
        <div class="order-summary">

            <h2>Order Summary</h2>

            <div class="cart-items-list">

                <?php foreach ($cart_items as $item): ?>

                    <div class="cart-item-row">

                        <img
                            src="<?php echo htmlspecialchars($item['image']); ?>"
                            alt="<?php echo htmlspecialchars($item['name']); ?>"
                        >

                        <div class="cart-item-info">

                            <span class="category">
                                <?php echo htmlspecialchars($item['category']); ?>
                            </span>

                            <h4>
                                <?php echo htmlspecialchars($item['name']); ?>
                            </h4>

                            <p class="unit-price">
                                ₹<?php echo number_format($item['price'], 2); ?> x <?php echo $item['qty']; ?>
                            </p>

                        </div>

                        <div class="cart-item-subtotal">
                            ₹<?php echo number_format($item['subtotal'], 2); ?>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="summary-totals">

                <div class="row">
                    <span>Subtotal</span>
                    <span>₹<?php echo number_format($grand_total, 2); ?></span>
                </div>

                <div class="row">
                    <span>Delivery</span>
                    <span>Free</span>
                </div>

                <div class="row total-row">
                    <span>Total</span>
                    <span>₹<?php echo number_format($grand_total, 2); ?></span>
                </div>

            </div>

        </div>

        <!-- SHIPPING / PAYMENT FORM -->
        <div class="checkout-form-card">

            <h2>Shipping Details</h2>

            <form action="place_order.php" method="POST">

                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" required>

                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" required>

                <label for="address">Address</label>
                <textarea id="address" name="address" rows="3" required></textarea>

                <div class="form-row">

                    <div>
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" required>
                    </div>

                    <div>
                        <label for="pincode">Pincode</label>
                        <input type="text" id="pincode" name="pincode" required>
                    </div>

                </div>

                <label class="section-label">Payment Method</label>

                <div class="payment-options">

                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="cod" checked>
                        Cash on Delivery
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="online">
                        Pay Online
                    </label>

                </div>

                <input type="hidden" name="grand_total" value="<?php echo $grand_total; ?>">

                <button type="submit" class="place-order-btn">
                    Place Order
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </form>

        </div>

    </div>

</section>

<footer>
    <p>© <?php echo date("Y"); ?> Pharmacy. All Rights Reserved.</p>
</footer>

</body>
</html>
