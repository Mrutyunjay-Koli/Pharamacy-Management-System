<?php

require_once "db.php";

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') {
        $errors[] = "Name is required.";
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid email is required.";
    }

    if ($phone === '') {
        $errors[] = "Phone number is required.";
    }

    if ($message === '') {
        $errors[] = "Message cannot be empty.";
    }

    if (empty($errors)) {

        $safe_name    = mysqli_real_escape_string($conn, $name);
        $safe_email   = mysqli_real_escape_string($conn, $email);
        $safe_phone   = mysqli_real_escape_string($conn, $phone);
        $safe_message = mysqli_real_escape_string($conn, $message);

        $insert_query = "
            INSERT INTO contact_messages (name, email, phone, message, is_read, created_at)
            VALUES ('$safe_name', '$safe_email', '$safe_phone', '$safe_message', 0, NOW())
        ";

        if (mysqli_query($conn, $insert_query)) {
            $success = true;
        } else {
            $errors[] = "Something went wrong. Please try again.";
        }

    }

}

mysqli_close($conn);

?>
<!DOCTYPE html>
<!-- Created By CodingLab - www.codinglabweb.com -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <title>Contact Us | Pharmacy</title>
    <link rel="stylesheet" href="contact.css">
    <!-- Fontawesome CDN Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
   </head>
<body>

  <header class="header">
    <img src="images/logo3.png" id="logo" alt="">

    <nav class="navbar">
        <a href="home.html">Home</a>
        <!-- <a href="login1.html">Login</a> -->
        <a href="medicine2.php">Medicines</a>
        <!-- <a href="#service">Services</a> -->
        <a href="contact.php">Contact</a>
        <a href="faq.html">FAQ</a>
        <a href="track_order.php">Track Order</a>
    </nav>
    <!-- <div class="icons"> -->
        <!-- <i class='bx bxs-contact' ></i> -->
        <!-- <a href="#">contact</a> -->
    <!-- </div> -->
</header>

<div class="container">

  <?php if ($success): ?>

    <div style="margin: 1rem auto; max-width: 700px; padding: 0.9rem 1.2rem; border-radius: 8px; font-weight: 600; text-align: center; background: #e3f9e9; color: #2e8b57;">
        Thanks! Your message has been sent — we'll get back to you soon.
    </div>

  <?php elseif (!empty($errors)): ?>

    <div style="margin: 1rem auto; max-width: 700px; padding: 0.9rem 1.2rem; border-radius: 8px; font-weight: 600; text-align: center; background: #fdeeee; color: #c0392b;">
        <?php echo htmlspecialchars(implode(" ", $errors)); ?>
    </div>

  <?php endif; ?>

  <div class="info-container">
    <div class="pharmacy-info">
      <h2>Pharmacy Information</h2>
      <ul>
        <li>
          <i class="fas fa-map-marker-alt" style="color: #3498db;"></i>
          <span>Location:</span>
          <p>Ashok Chowk , Solapur</p>
        </li>
        <li>
          <i class="fas fa-phone" style="color: #f1c40f;"></i>
          <span>Phone:</span>
          <p>8624084201</p>
        </li>
        <li>
          <i class="fas fa-fax" style="color: #e74c3c;"></i>
          <span>Fax:</span>
          <p>(123) 456-7891</p>
        </li>
        <li>
          <i class="fas fa-envelope" style="color: #2ecc71;"></i>
          <span>Email:</span>
          <p><a href="mailto:info@pharmacy.com" style="color: #2ecc71;">pharma@gmail.com</a></p>
        </li>
      </ul>
    </div>
    <div class="contact-form">
      <h2>Get in Touch</h2>
      <form action="contact.php" method="post">
        <div class="form-group">
          <label for="name">Name:</label>
          <input type="text" id="name" name="name" class="form-control" placeholder="Your Name"
                 value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
          <label for="email">Email:</label>
          <input type="email" id="email" name="email" class="form-control" placeholder="Your Email"
                 value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
          <label for="phone">Phone:</label>
          <input type="tel" id="phone" name="phone" class="form-control" placeholder="Your Phone Number"
                 value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
          <label for="message">Message:</label>
          <textarea id="message" name="message" class="form-control" placeholder="Your Message" required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
        </div>
       <button type="submit" class="btn btn-primary">Send Message</button>

      </form>
    </div>
  </div>
</div>

</body>
</html>
