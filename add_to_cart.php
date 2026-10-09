<?php

session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: medicine2.php");
    exit();
}

$medicine_id = intval($_POST['medicine_id']);

$query = "SELECT id, name, price, stock, image, category
          FROM medicines
          WHERE id = $medicine_id
          LIMIT 1";

$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {

    header("Location: medicine2.php?error=Medicine not found");
    exit();

}

$medicine = mysqli_fetch_assoc($result);

if ($medicine['stock'] <= 0) {

    header("Location: medicine2.php?error=Medicine is out of stock");
    exit();

}


/*
    Cart structure:

    $_SESSION['cart'][medicine_id] = quantity
*/

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$medicine_id])) {

    if ($_SESSION['cart'][$medicine_id] < $medicine['stock']) {

        $_SESSION['cart'][$medicine_id]++;

    }

} else {

    $_SESSION['cart'][$medicine_id] = 1;

}

$added_quantity = $_SESSION['cart'][$medicine_id];

mysqli_close($conn);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Added to Cart | Pharmacy</title>

    <link rel="stylesheet" href="add_to_cart.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="cart-confirm-wrapper">

    <div class="cart-confirm-card">

        <div class="success-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>

        <h2>Added to Cart!</h2>

        <p class="success-sub">
            The item below has been added to your cart.
        </p>

        <div class="added-product">

            <img
                src="<?php echo htmlspecialchars($medicine['image']); ?>"
                alt="<?php echo htmlspecialchars($medicine['name']); ?>"
            >

            <div class="added-product-info">

                <span class="category">
                    <?php echo htmlspecialchars($medicine['category']); ?>
                </span>

                <h3>
                    <?php echo htmlspecialchars($medicine['name']); ?>
                </h3>

                <p class="price">
                    ₹<?php echo number_format($medicine['price'], 2); ?>
                </p>

                <p class="qty-in-cart">
                    Quantity in cart: <strong><?php echo $added_quantity; ?></strong>
                </p>

            </div>

        </div>

        <div class="cart-confirm-actions">

            <a href="medicine2.php" class="btn-secondary">
                <i class="fa-solid fa-arrow-left"></i>
                Continue Shopping
            </a>

            <a href="checkout.php" class="btn-primary">
                Proceed to Checkout
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>

    </div>

</div>

</body>
</html>
