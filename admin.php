<?php
session_start();
require_once "db.php";
 
/*
|--------------------------------------------------------------------------
| DASHBOARD STATISTICS
|--------------------------------------------------------------------------
| Updated to use the single "pharmacy" database (schema.sql) instead of
| the old 5 separate databases (psignup, image, psignin, contact, feedback).
*/
 
// Registered users
$query_users = "SELECT COUNT(*) AS total FROM users";
$result_users = mysqli_query($conn, $query_users);
 
$total_users = 0;
 
if ($result_users) {
    $row = mysqli_fetch_assoc($result_users);
    $total_users = (int)$row['total'];
}
 
 
// Medicine records
$query_medicines = "SELECT COUNT(*) AS total FROM medicines";
$result_medicines = mysqli_query($conn, $query_medicines);
 
$total_medicines = 0;
 
if ($result_medicines) {
    $row = mysqli_fetch_assoc($result_medicines);
    $total_medicines = (int)$row['total'];
}
 
 
// Medicine stock
// The new medicines table has a real "stock" column, so this now
// sums actual stock quantity instead of just counting rows.
$query_stock = "SELECT SUM(stock) AS total FROM medicines";
$result_stock = mysqli_query($conn, $query_stock);
 
$total_stock = 0;
 
if ($result_stock) {
    $row = mysqli_fetch_assoc($result_stock);
    $total_stock = (int)$row['total'];
}
 
 
// Login records
$query_signin = "SELECT COUNT(*) AS total FROM login_logs";
$result_signin = mysqli_query($conn, $query_signin);
 
$total_signins = 0;
 
if ($result_signin) {
    $row = mysqli_fetch_assoc($result_signin);
    $total_signins = (int)$row['total'];
}
 
 
// Contact messages
$query_contact = "SELECT COUNT(*) AS total FROM contact_messages";
$result_contact = mysqli_query($conn, $query_contact);
 
$total_contacts = 0;
 
if ($result_contact) {
    $row = mysqli_fetch_assoc($result_contact);
    $total_contacts = (int)$row['total'];
}
 
 
// Reviews
$query_reviews = "SELECT COUNT(*) AS total FROM reviews";
$result_reviews = mysqli_query($conn, $query_reviews);
 
$total_reviews = 0;
 
if ($result_reviews) {
    $row = mysqli_fetch_assoc($result_reviews);
    $total_reviews = (int)$row['total'];
}
 
 
// Total registered users (login_logs is shown as its own
// "Login Records" card below, so it's no longer added in here —
// the old version summed both into this figure, which double-counted).
$total_all_users = $total_users;
 
 
/*
|--------------------------------------------------------------------------
| CLOSE DATABASE CONNECTION
|--------------------------------------------------------------------------
*/
 
mysqli_close($conn);
 
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - Pharmacy</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Dashboard CSS -->
    <link rel="stylesheet" href="admin-sidebar.css">
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<!-- =========================================================
     SIDEBAR
========================================================= -->

  <div class="sidebar">

    <div class="admin-section">

        <div class="profile-icon">
                A
            </div>

            <h2>Admin</h2>

            <ul>

                <li>
                    <a href="admin.php">
                        <i class="fas fa-home"></i>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="register.php" class="active">
                        <i class="fas fa-user"></i>
                        Registration
                    </a>
                </li>

                <li>
                    <a href="adminlogin.php">
                        <i class="fas fa-right-to-bracket"></i>
                        Login
                    </a>
                </li>

                <!-- <li>
                    <a href="#">
                        <i class="fas fa-pills"></i>
                        Medicine
                    </a>
                </li> -->

                <li class="submenu">
                <a href="add medicine.html">
                    <i class="fas fa-plus"></i>
                    Add / Delete Med
                </a>
            </li>

            <li class="submenu">
                <a href="adminmedstock.php">
                    <i class="fas fa-boxes-stacked"></i>
                    Medicine Stock
                </a>
            </li>

                <li>
                    <a href="usercontact.php">
                        <i class="fas fa-file-alt"></i>
                        User Contact
                    </a>
                </li>

                <li>
                    <a href="review.php">
                        <i class="fas fa-star"></i>
                        Review
                    </a>
                </li>

                <li>
                    <a href="sales_chart.html">
                        <i class="fas fa-chart-line"></i>
                        Report
                    </a>
                </li>

                <li>
                    <a href="admin_orders.php">
                        <i class="fas fa-shopping-cart"></i>
                        Order Status
                    </a>
                </li>

            </ul>

        </div>

        <!-- Logout -->

        <div class="logout">

            <a href="adminform1.php">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>

        </div>

    </div>
<!-- =========================================================
     MAIN CONTENT
========================================================= -->

<main class="main-content">


    <!-- HEADER -->

    <header class="top-header">

        <div>

            <h1>Dashboard</h1>

            <p>
                Welcome to Pharmacy Management System
            </p>

        </div>


        <div class="admin-badge">

            <i class="fa-solid fa-user-shield"></i>

            <span>Administrator</span>

        </div>

    </header>


    <!-- =====================================================
         STATISTICS CARDS
    ====================================================== -->

    <section class="dashboard-cards">


        <!-- USERS -->

        <div class="dashboard-card">

            <div class="card-icon users">
                <i class="fa-solid fa-users"></i>
            </div>

            <div class="card-content">

                <h3>Total Users</h3>

                <p>
                    <?php echo $total_all_users; ?>
                </p>

                <span>
                    Registered users
                </span>

            </div>

        </div>


        <!-- MEDICINES -->

        <div class="dashboard-card">

            <div class="card-icon medicines">
                <i class="fa-solid fa-pills"></i>
            </div>

            <div class="card-content">

                <h3>Total Medicines</h3>

                <p>
                    <?php echo $total_medicines; ?>
                </p>

                <span>
                    Medicines available
                </span>

            </div>

        </div>


        <!-- STOCK -->

        <div class="dashboard-card">

            <div class="card-icon stock">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>

            <div class="card-content">

                <h3>Medicine Stock</h3>

                <p>
                    <?php echo $total_stock; ?>
                </p>

                <span>
                    Stock records
                </span>

            </div>

        </div>


        <!-- CONTACT -->

        <div class="dashboard-card">

            <div class="card-icon contact">
                <i class="fa-solid fa-envelope"></i>
            </div>

            <div class="card-content">

                <h3>Contact Requests</h3>

                <p>
                    <?php echo $total_contacts; ?>
                </p>

                <span>
                    User messages
                </span>

            </div>

        </div>


        <!-- REVIEWS -->

        <div class="dashboard-card">

            <div class="card-icon reviews">
                <i class="fa-solid fa-star"></i>
            </div>

            <div class="card-content">

                <h3>Total Reviews</h3>

                <p>
                    <?php echo $total_reviews; ?>
                </p>

                <span>
                    Customer reviews
                </span>

            </div>

        </div>


        <!-- LOGIN RECORDS -->

        <div class="dashboard-card">

            <div class="card-icon login">
                <i class="fa-solid fa-right-to-bracket"></i>
            </div>

            <div class="card-content">

                <h3>Login Records</h3>

                <p>
                    <?php echo $total_signins; ?>
                </p>

                <span>
                    Sign-in records
                </span>

            </div>

        </div>

    </section>


    <!-- =====================================================
         QUICK ACTIONS
    ====================================================== -->

    <section class="section">

        <div class="section-header">

            <div>
                <h2>Quick Actions</h2>
                <p>Manage your pharmacy quickly</p>
            </div>

        </div>


        <div class="quick-actions">

            <a href="add medicine.html"
               class="quick-action">

                <i class="fa-solid fa-plus"></i>

                <div>
                    <h3>Add Medicine</h3>
                    <p>Add a new medicine</p>
                </div>

            </a>


            <a href="adminmedstock.php"
               class="quick-action">

                <i class="fa-solid fa-boxes-stacked"></i>

                <div>
                    <h3>Manage Stock</h3>
                    <p>Check medicine stock</p>
                </div>

            </a>


            <a href="admin_orders.php"
               class="quick-action">

                <i class="fa-solid fa-truck"></i>

                <div>
                    <h3>Manage Orders</h3>
                    <p>Update order status</p>
                </div>

            </a>


            <a href="usercontact.php"
               class="quick-action">

                <i class="fa-solid fa-envelope"></i>

                <div>
                    <h3>User Messages</h3>
                    <p>View customer messages</p>
                </div>

            </a>

        </div>

    </section>


    <!-- =====================================================
         PHARMACY IMAGE
    ====================================================== -->

    <section class="pharmacy-box">

        <div class="pharmacy-content">

            <div>

                <span class="section-label">
                    PHARMACY MANAGEMENT SYSTEM
                </span>

                <h2>
                    Manage Your Pharmacy
                    <br>
                    From One Dashboard
                </h2>

                <p>
                    Manage medicines, stock, users, orders,
                    customer messages and reviews from the
                    administration panel.
                </p>

            </div>


            <div class="pharmacy-image">

                <img src="images/dilivery.webp"
                     alt="Pharmacy Delivery">

            </div>

        </div>

    </section>


    <!-- FOOTER -->

    <footer>

        <p>
            © <?php echo date("Y"); ?>
            Pharmacy Management System
        </p>

    </footer>


</main>

</body>
</html>