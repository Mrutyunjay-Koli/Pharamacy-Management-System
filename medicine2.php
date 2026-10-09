<?php
session_start();
require_once "db.php";

$query = "
    SELECT m.*,
           COALESCE(r.avg_rating, 0)   AS avg_rating,
           COALESCE(r.review_count, 0) AS review_count
    FROM medicines m
    LEFT JOIN (
        SELECT medicine_id,
               AVG(rating)   AS avg_rating,
               COUNT(rating) AS review_count
        FROM reviews
        WHERE rating IS NOT NULL
        GROUP BY medicine_id
    ) r ON r.medicine_id = m.id
    ORDER BY m.created_at DESC
";

$result = mysqli_query($conn, $query);   // <-- this line was missing

if (!$result) {
    die("Error fetching medicines: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Medicines | Pharmacy</title>

    <link rel="stylesheet" href="medicines.css">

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

        <a href="#" class="active">
            Medicines
        </a>

        <a href="contact.php">
            Contact
        </a>

        <a href="faq.html">
            FAQ
        </a>

        <a href="track_order.php">
            Track Order
        </a>

    </nav>

    <div class="header-icons">

        <button id="searchBtn">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>

        <a href="cart.php">
            <i class="fa-solid fa-cart-shopping"></i>

            <?php

            $cart_count = 0;

            if (isset($_SESSION['cart'])) {

                foreach ($_SESSION['cart'] as $quantity) {
                    $cart_count += $quantity;
                }

            }

            ?>

            <span class="cart-count">
                <?php echo $cart_count; ?>
            </span>

        </a>
        <a href="upload_prescription.php">
        <button id="uploadBtn">
            <i class="fa-solid fa-file-prescription"></i>
        </button>
        </a>
    </div>

</header>


<!-- SEARCH -->

<section class="search-section">

    <form method="GET" action="medicine2.php">

        <div class="search-box">

            <i class="fa-solid fa-magnifying-glass"></i>

            <input
                type="text"
                name="search"
                placeholder="Search medicines..."
            >

            <button type="submit">
                Search
            </button>

            <a href="medicine2.php" class="clear-search">
            <!-- <i class="fa-solid fa-xmark"></i> -->
                Clear
            </a>

        </div>

    </form>

</section>


<!-- HERO -->

<section class="medicine-hero">

    <div class="hero-content">

        <span>YOUR HEALTH, OUR PRIORITY</span>

        <h1>
            Medicines Delivered
            <br>
            To Your Door
        </h1>

        <p>
            Find medicines and healthcare products
            easily from our pharmacy.
        </p>

        <a href="#medicine-list" class="hero-btn">
            Shop Medicines
        </a>

    </div>

</section>


<!-- MEDICINES -->

<section class="medicine-section" id="medicine-list">

    <div class="section-heading">

        <span>OUR PRODUCTS</span>

        <h2>Available Medicines</h2>

        <p>
            Browse our available medicines and healthcare products.
        </p>

    </div>


    <div class="medicine-grid">

<?php

$search = "";

if (isset($_GET['search'])) {

    $search = trim($_GET['search']);

}

if ($search !== "") {

    $safe_search = mysqli_real_escape_string($conn, $search);

$query = "
    SELECT m.*,
           COALESCE(r.avg_rating, 0)   AS avg_rating,
           COALESCE(r.review_count, 0) AS review_count
    FROM medicines m
    LEFT JOIN (
        SELECT medicine_id,
               AVG(rating)   AS avg_rating,
               COUNT(rating) AS review_count
        FROM reviews
        WHERE rating IS NOT NULL
        GROUP BY medicine_id
    ) r ON r.medicine_id = m.id
    WHERE m.name LIKE '%$safe_search%'
       OR m.category LIKE '%$safe_search%'
    ORDER BY m.created_at DESC
";

    $result = mysqli_query($conn, $query);

}

if (mysqli_num_rows($result) > 0):

    while ($medicine = mysqli_fetch_assoc($result)):

?>

        <div class="medicine-card">

            <div class="medicine-image">

                <?php if ($medicine['is_new'] == 1): ?>

                    <span class="new-badge">
                        NEW
                    </span>

                <?php endif; ?>


                <img
                    src="<?php echo htmlspecialchars($medicine['image']); ?>"
                    alt="<?php echo htmlspecialchars($medicine['name']); ?>"
                >

            </div>


            <div class="medicine-details">

                <span class="category">
                    <?php echo htmlspecialchars($medicine['category']); ?>
                </span>

                <h3>
                    <?php echo htmlspecialchars($medicine['name']); ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($medicine['description']); ?>
                </p>


                <div class="rating">

    <?php $rounded = round($medicine['avg_rating']); ?>

    <?php for ($i = 1; $i <= 5; $i++): ?>
        <i class="<?php echo $i <= $rounded ? 'fa-solid' : 'fa-regular'; ?> fa-star"></i>
    <?php endfor; ?>

    <a href="prd review.php?medicine_id=<?php echo (int) $medicine['id']; ?>"
       style="font-size:0.85rem; color:#2e8b57; text-decoration:none; margin-left:6px;">
        (<?php echo (int) $medicine['review_count']; ?> reviews)
    </a>

</div>


                <div class="medicine-bottom">

                    <strong>
                        ₹<?php echo number_format($medicine['price'], 2); ?>
                    </strong>


                    <?php if ($medicine['stock'] > 0): ?>

                        <span class="stock">
                            <?php echo $medicine['stock']; ?> available
                        </span>

                    <?php else: ?>

                        <span class="out-stock">
                            Out of Stock
                        </span>

                    <?php endif; ?>

                </div>


                <div class="medicine-actions">

                    <?php if ($medicine['stock'] > 0): ?>

                        <form
                            action="add_to_cart.php"
                            method="POST"
                        >

                            <input
                                type="hidden"
                                name="medicine_id"
                                value="<?php echo $medicine['id']; ?>"
                            >

                            <button
                                type="submit"
                                class="cart-btn"
                            >

                                <i class="fa-solid fa-cart-plus"></i>

                                Add to Cart

                            </button>

                        </form>


                        <a
                            href="checkout.php"
                            class="order-btn"
                        >

                            Order Now

                        </a>

                    <?php else: ?>

                        <button
                            class="disabled-btn"
                            disabled
                        >

                            Out of Stock

                        </button>

                    <?php endif; ?>

                </div>

            </div>

        </div>

<?php

    endwhile;

else:

?>

        <div class="no-results">

            <i class="fa-solid fa-pills"></i>

            <h3>
                No medicines found
            </h3>

            <p>
                Try searching with another medicine name.
            </p>

        </div>

<?php endif; ?>

    </div>

</section>


<!-- PRESCRIPTION -->

<section class="prescription-section">

    <div class="prescription-content">

        <div class="prescription-icon">

            <i class="fa-solid fa-file-prescription"></i>

        </div>

        <div>

            <span>
                HAVE A PRESCRIPTION?
            </span>

            <h2>
                Upload Your Prescription
            </h2>

            <p>
                Upload your prescription and our pharmacy
                team will help you with your order.
            </p>

        </div>

        <a href="upload_prescription.php"
           class="prescription-btn">

            Upload Prescription

        </a>

    </div>

</section>


<footer>

    <p>
        © <?php echo date("Y"); ?> Pharmacy. All Rights Reserved.
    </p>

</footer>


</body>
</html>

<?php

mysqli_close($conn);

?>