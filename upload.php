<?php

session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: add%20medicine.html");
    exit();
}

$name        = trim($_POST['f5'] ?? '');
$category    = trim($_POST['f7'] ?? '');
$description = trim($_POST['f8'] ?? '');
$price       = trim($_POST['f2'] ?? '');
$stock       = trim($_POST['f6'] ?? '');
$mfg_date    = trim($_POST['f3'] ?? '');
$expiry_date = trim($_POST['f4'] ?? '');

$errors = [];

if ($name === '') {
    $errors[] = "Medicine name is required.";
}

if ($price === '' || !is_numeric($price)) {
    $errors[] = "Price must be a valid number.";
}

if ($stock === '' || !ctype_digit($stock)) {
    $errors[] = "Stock must be a valid whole number.";
}

$image_path = null;

if (isset($_FILES['f1']) && $_FILES['f1']['error'] === UPLOAD_ERR_OK) {

    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
    $file = $_FILES['f1'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {

        $errors[] = "Medicine image must be JPG, PNG, or WEBP.";

    } else {

        $upload_dir = __DIR__ . "/images/medicines/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $unique_name = uniqid("med_", true) . "." . $ext;
        $destination = $upload_dir . $unique_name;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $image_path = "images/medicines/" . $unique_name;
        } else {
            $errors[] = "Could not save the uploaded image.";
        }

    }

} else {

    $errors[] = "Please upload an image for the medicine.";

}

if (!empty($errors)) {
    $message = implode(" ", $errors);
    header("Location: add%20medicine.html?error=" . urlencode($message));
    exit();
}

$safe_name        = mysqli_real_escape_string($conn, $name);
$safe_category    = mysqli_real_escape_string($conn, $category);
$safe_description = mysqli_real_escape_string($conn, $description);
$safe_price       = (float) $price;
$safe_stock       = (int) $stock;
$safe_image       = mysqli_real_escape_string($conn, $image_path);
$safe_mfg_date    = $mfg_date !== '' ? "'" . mysqli_real_escape_string($conn, $mfg_date) . "'" : "NULL";
$safe_expiry_date = $expiry_date !== '' ? "'" . mysqli_real_escape_string($conn, $expiry_date) . "'" : "NULL";

$insert_query = "
    INSERT INTO medicines
        (name, category, description, price, stock, image, manufacturing_date, expiry_date, is_new, created_at)
    VALUES
        ('$safe_name', '$safe_category', '$safe_description', $safe_price, $safe_stock, '$safe_image', $safe_mfg_date, $safe_expiry_date, 1, NOW())
";

if (mysqli_query($conn, $insert_query)) {
    header("Location: add%20medicine.html?added=1");
} else {
    header("Location: add%20medicine.html?error=" . urlencode("Database error: " . mysqli_error($conn)));
}

mysqli_close($conn);
exit();

?>
