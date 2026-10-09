<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="admin-sidebar.css">
    <link rel="stylesheet" href="register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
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

    <!-- Main content area where the table will be displayed -->
    <div class="content">
        <h1>Medicine List</h1>
        <?php
        require_once "db.php";

        // Execute the query to fetch data
        $re = mysqli_query($conn, "SELECT * FROM medicines");

        // Check if the table has any data
        if (mysqli_num_rows($re) > 0) {
            // Begin the table and table headers
            echo '<table border="1" cellpadding="10">';
            echo '<tr>';
            echo '<th>Price</th>';
            echo '<th>Manufacturing Date</th>';
            echo '<th>Expiry Date</th>';
            echo '<th>Name</th>';
            echo '<th>Stock</th>';
            echo '<th>Status of stock</th>';
            echo '<th>Status</th>';
            echo '</tr>';

            // Fetch each row from the database and display in the table
            while ($array = mysqli_fetch_array($re)) {
                // Get the current date
                $current_date = date('Y-m-d');

                // Check if the medicine is expired
                $expiry_date = $array['expiry_date'];
                $is_expired = ($expiry_date && strtotime($current_date) >= strtotime($expiry_date)) ? true : false;

                echo '<tr>';
                echo '<td>' . htmlspecialchars($array['price']) . '</td>';
                echo '<td>' . htmlspecialchars($array['manufacturing_date']) . '</td>';
                echo '<td>' . htmlspecialchars($array['expiry_date']) . '</td>';
                echo '<td>' . htmlspecialchars($array['name']) . '</td>';
                echo '<td>' . htmlspecialchars($array['stock']) . '</td>';

                // Ensure stock never displays below 0
                echo '<td>' . max(0, $array['stock']) . '</td>';

                // Display stock status
                if ($array['stock'] <= 0) {
                    echo '<td style="color: red;">Out of Stock</td>'; // Red color for out of stock
                } else {
                    echo '<td>In Stock</td>';
                }

                // Display expiry status
                echo '<td>';
                if ($is_expired) {
                    echo '<span style="color: red;">Expired</span>'; // Red color for expired medicine
                } else {
                    echo '<span style="color: green;">Not Expired</span>';
                }
                echo '</td>';

                echo '</tr>';
            }

            // Close the table
            echo '</table>';
        } else {
            echo '<p>No medicines found.</p>';
        }

        // Close the database connection
        mysqli_close($conn);
        ?>
    </div>
</body>
</html>
