<?php

session_start();
require_once "db.php";

$medicine_id = isset($_GET['medicine_id']) ? (int) $_GET['medicine_id'] : (int) ($_POST['medicine_id'] ?? 0);

if ($medicine_id <= 0) {
    header("Location: medicine2.php");
    exit();
}

// ---- Load the medicine ----
$stmt = mysqli_prepare($conn, "SELECT id, name, category, price, stock, image FROM medicines WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $medicine_id);
mysqli_stmt_execute($stmt);
$medicine = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$medicine) {
    mysqli_close($conn);
    header("Location: medicine2.php?error=" . urlencode("Medicine not found"));
    exit();
}

$logged_in_user_id = $_SESSION['user_id'] ?? null;
$logged_in_name    = $_SESSION['user_name'] ?? '';

$errors = [];

// ---- Handle a new review ----
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name    = trim($_POST['name'] ?? $logged_in_name);
    $email   = trim($_POST['email'] ?? '');
    $rating  = (int) ($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    if ($name === '') {
        $errors[] = "Please enter your name.";
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if ($rating < 1 || $rating > 5) {
        $errors[] = "Please choose a star rating from 1 to 5.";
    }

    if ($comment === '') {
        $errors[] = "Please write a short review.";
    } elseif (mb_strlen($comment) > 1000) {
        $errors[] = "Review is too long (maximum 1000 characters).";
    }

    if (empty($errors)) {

        $insert = mysqli_prepare($conn,
            "INSERT INTO reviews (user_id, medicine_id, name, email, rating, comment, created_at)
             VALUES (?, ?, ?, ?, ?, ?, NOW())"
        );
        mysqli_stmt_bind_param($insert, "iissis",
            $logged_in_user_id, $medicine_id, $name, $email, $rating, $comment);

        if (mysqli_stmt_execute($insert)) {
            mysqli_stmt_close($insert);
            mysqli_close($conn);
            // redirect so refreshing the page doesn't resubmit the review
            header("Location: product_reviews.php?medicine_id=" . $medicine_id . "&submitted=1");
            exit();
        }

        mysqli_stmt_close($insert);
        $errors[] = "Something went wrong while saving your review. Please try again.";
    }
}

// ---- Rating summary ----
$stmt = mysqli_prepare($conn,
    "SELECT AVG(rating) AS avg_rating, COUNT(rating) AS review_count
     FROM reviews WHERE medicine_id = ? AND rating IS NOT NULL"
);
mysqli_stmt_bind_param($stmt, "i", $medicine_id);
mysqli_stmt_execute($stmt);
$summary = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

$avg_rating   = $summary['avg_rating'] !== null ? round((float) $summary['avg_rating'], 1) : 0;
$review_count = (int) $summary['review_count'];

// ---- Reviews list (email is never shown publicly) ----
$stmt = mysqli_prepare($conn,
    "SELECT name, rating, comment, created_at
     FROM reviews WHERE medicine_id = ? ORDER BY created_at DESC"
);
mysqli_stmt_bind_param($stmt, "i", $medicine_id);
mysqli_stmt_execute($stmt);
$reviews = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

mysqli_close($conn);

function render_stars($rating) {
    $out = '';
    $rounded = (int) round($rating);
    for ($i = 1; $i <= 5; $i++) {
        $out .= '<i class="' . ($i <= $rounded ? 'fa-solid' : 'fa-regular') . ' fa-star"></i>';
    }
    return $out;
}

$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $q) {
        $cart_count += $q;
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Reviews: <?php echo htmlspecialchars($medicine['name']); ?> | Pharmacy</title>

    <link rel="stylesheet" href="prd.css">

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
        <a href="contact.php">Contact</a>
        <a href="faq.html">FAQ</a>
        <a href="track_order.php">Track Order</a>
    </nav>

    <div class="header-icons">
        <a href="cart.php">
            <i class="fa-solid fa-cart-shopping"></i>
            <span class="cart-count"><?php echo (int) $cart_count; ?></span>
        </a>
    </div>

</header>

<section class="reviews-wrapper">

    <a href="medicine2.php" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Medicines
    </a>

    <!-- PRODUCT SUMMARY -->
    <div class="product-summary">

        <img src="<?php echo htmlspecialchars($medicine['image']); ?>"
             alt="<?php echo htmlspecialchars($medicine['name']); ?>">

        <div class="product-summary-info">

            <span class="category"><?php echo htmlspecialchars($medicine['category']); ?></span>

            <h1><?php echo htmlspecialchars($medicine['name']); ?></h1>

            <div class="avg-rating">
                <span class="stars"><?php echo render_stars($avg_rating); ?></span>
                <strong><?php echo $review_count > 0 ? number_format($avg_rating, 1) : '–'; ?></strong>
                <span class="count">
                    (<?php echo $review_count; ?> review<?php echo $review_count === 1 ? '' : 's'; ?>)
                </span>
            </div>

            <p class="price">₹<?php echo number_format($medicine['price'], 2); ?></p>

            <?php if ($medicine['stock'] > 0): ?>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="medicine_id" value="<?php echo (int) $medicine['id']; ?>">
                    <button type="submit" class="cart-btn">
                        <i class="fa-solid fa-cart-plus"></i> Add to Cart
                    </button>
                </form>
            <?php else: ?>
                <span class="out-stock">Out of Stock</span>
            <?php endif; ?>

        </div>

    </div>

    <?php if (isset($_GET['submitted'])): ?>
        <div class="notice success">Thank you! Your review has been posted.</div>
    <?php endif; ?>

    <div class="reviews-grid">

        <!-- REVIEW LIST -->
        <div class="reviews-list-card">

            <h2>Customer Reviews</h2>

            <?php if (empty($reviews)): ?>

                <p class="no-reviews">
                    <i class="fa-regular fa-comment-dots"></i><br>
                    No reviews yet. Be the first to review this medicine.
                </p>

            <?php else: ?>

                <?php foreach ($reviews as $review): ?>

                    <div class="review-item">

                        <div class="review-head">
                            <strong><?php echo htmlspecialchars($review['name']); ?></strong>
                            <span class="stars small"><?php echo render_stars($review['rating'] ?? 0); ?></span>
                            <span class="date"><?php echo date("d M Y", strtotime($review['created_at'])); ?></span>
                        </div>

                        <p><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <!-- REVIEW FORM -->
        <div class="review-form-card">

            <h2>Write a Review</h2>

            <?php if (!empty($errors)): ?>
                <div class="notice error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="prd review.php?medicine_id=<?php echo (int) $medicine_id; ?>" method="POST">

                <input type="hidden" name="medicine_id" value="<?php echo (int) $medicine_id; ?>">

                <label>Your Rating</label>
                <div class="star-input">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>"
                            <?php echo ((int) ($_POST['rating'] ?? 0) === $i) ? 'checked' : ''; ?>>
                        <label for="star<?php echo $i; ?>" title="<?php echo $i; ?> star<?php echo $i > 1 ? 's' : ''; ?>">★</label>
                    <?php endfor; ?>
                </div>

                <label for="name">Name</label>
                <input type="text" id="name" name="name" required
                       value="<?php echo htmlspecialchars($_POST['name'] ?? $logged_in_name); ?>">

                <label for="email">Email (optional, never shown publicly)</label>
                <input type="email" id="email" name="email"
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

                <label for="comment">Your Review</label>
                <textarea id="comment" name="comment" rows="4" maxlength="1000" required
                          placeholder="How did this medicine work for you?"><?php echo htmlspecialchars($_POST['comment'] ?? ''); ?></textarea>

                <button type="submit" class="submit-btn">
                    Submit Review <i class="fa-solid fa-arrow-right"></i>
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
