<?php

session_start();
require_once "db.php";

$errors = [];
$success = false;

/*
    Assumption: a `prescriptions` table exists with columns:
    id, full_name, phone, email, address, notes, file_path, status, created_at
    Adjust the INSERT below if your schema differs.
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST['full_name'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $address   = trim($_POST['address'] ?? '');
    $notes     = trim($_POST['notes'] ?? '');

    if ($full_name === '') {
        $errors[] = "Full name is required.";
    }

    if ($phone === '') {
        $errors[] = "Phone number is required.";
    }

    if ($address === '') {
        $errors[] = "Delivery address is required.";
    }

    $uploaded_file_path = null;

    if (!isset($_FILES['prescription_file']) || $_FILES['prescription_file']['error'] === UPLOAD_ERR_NO_FILE) {

        $errors[] = "Please upload your prescription file.";

    } elseif ($_FILES['prescription_file']['error'] !== UPLOAD_ERR_OK) {

        $errors[] = "There was a problem uploading your file. Please try again.";

    } else {

        $file = $_FILES['prescription_file'];

        $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
        $max_size = 5 * 1024 * 1024; // 5 MB

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext)) {

            $errors[] = "Only JPG, PNG, or PDF files are allowed.";

        } elseif ($file['size'] > $max_size) {

            $errors[] = "File size must be under 5MB.";

        } else {

            $upload_dir = __DIR__ . "/uploads/prescriptions/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $unique_name = uniqid("presc_", true) . "." . $ext;
            $destination = $upload_dir . $unique_name;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $uploaded_file_path = "uploads/prescriptions/" . $unique_name;
            } else {
                $errors[] = "Could not save the uploaded file. Please try again.";
            }

        }

    }

    if (empty($errors)) {

        $safe_name    = mysqli_real_escape_string($conn, $full_name);
        $safe_phone   = mysqli_real_escape_string($conn, $phone);
        $safe_email   = mysqli_real_escape_string($conn, $email);
        $safe_address = mysqli_real_escape_string($conn, $address);
        $safe_notes   = mysqli_real_escape_string($conn, $notes);
        $safe_file    = mysqli_real_escape_string($conn, $uploaded_file_path);

        $insert_query = "
            INSERT INTO prescriptions
                (full_name, phone, email, address, notes, file_path, status, created_at)
            VALUES
                ('$safe_name', '$safe_phone', '$safe_email', '$safe_address', '$safe_notes', '$safe_file', 'pending', NOW())
        ";

        if (mysqli_query($conn, $insert_query)) {
            $success = true;
        } else {
            $errors[] = "Something went wrong while submitting your prescription. Please try again.";
        }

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

    <title>Upload Prescription | Pharmacy</title>

    <link rel="stylesheet" href="upload_prescription.css">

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

    <div class="header-icons">

        <a href="cart.php">
            <i class="fa-solid fa-cart-shopping"></i>
        </a>

    </div>

</header>

<section class="prescription-upload-wrapper">

    <?php if ($success): ?>

        <div class="upload-confirm-card">

            <div class="success-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <h2>Prescription Submitted!</h2>

            <p>
                Thank you. Our pharmacy team will review your
                prescription and get in touch with you shortly
                to confirm your order.
            </p>

            <div class="upload-confirm-actions">

                <a href="medicine2.php" class="btn-secondary">
                    <i class="fa-solid fa-arrow-left"></i>
                    Continue Shopping
                </a>

                <a href="track_order.php" class="btn-primary">
                    Track Order
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>

    <?php else: ?>

        <div class="upload-form-card">

            <div class="upload-form-heading">

                <div class="prescription-icon">
                    <i class="fa-solid fa-file-prescription"></i>
                </div>

                <h1>Upload Your Prescription</h1>

                <p>
                    Upload a clear photo or PDF of your prescription
                    along with your delivery details, and our pharmacy
                    team will take care of the rest.
                </p>

            </div>

            <?php if (!empty($errors)): ?>

                <div class="error-box">

                    <ul>

                        <?php foreach ($errors as $error): ?>

                            <li><?php echo htmlspecialchars($error); ?></li>

                        <?php endforeach; ?>

                    </ul>

                </div>

            <?php endif; ?>

            <form
                action="upload_prescription.php"
                method="POST"
                enctype="multipart/form-data"
            >

                <label for="full_name">Full Name</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>"
                    required
                >

                <div class="form-row">

                    <div>
                        <label for="phone">Phone Number</label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                            required
                        >
                    </div>

                    <div>
                        <label for="email">Email (optional)</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        >
                    </div>

                </div>

                <label for="address">Delivery Address</label>
                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    required
                ><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>

                <label for="notes">Additional Notes (optional)</label>
                <textarea
                    id="notes"
                    name="notes"
                    rows="2"
                    placeholder="Any special instructions for the pharmacist..."
                ><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>

                <label for="prescription_file">Prescription File</label>

                <div class="file-upload-box">

                    <input
                        type="file"
                        id="prescription_file"
                        name="prescription_file"
                        accept=".jpg,.jpeg,.png,.pdf"
                        required
                    >

                    <span class="file-hint">
                        JPG, PNG or PDF, max 5MB
                    </span>

                </div>

                <button type="submit" class="submit-btn">
                    Submit Prescription
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </form>

        </div>

    <?php endif; ?>

</section>

<footer>
    <p>© <?php echo date("Y"); ?> Pharmacy. All Rights Reserved.</p>
</footer>

</body>
</html>
