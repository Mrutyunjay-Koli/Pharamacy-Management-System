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

    </div>

    <ul>

        <li>
            <a href="admin.php" class="active">
                <i class="fas fa-home"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="register.php">
                <i class="fas fa-user"></i>
                Registration
            </a>
        </li>

        <li>
            <a href="adminlogin.php">
                <i class="fas fa-user"></i>
                Login
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fas fa-pills"></i>
                Medicine
            </a>
        </li>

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
     <div class="logout">

            <a href="adminform1.php">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>

        </div>

</div>

    <!-- Main content area where the table will be displayed -->
    <div class="content">
        <h1>Users Try To Contact</h1>
        <?php
        require_once "db.php";

        // Execute the query to fetch data
        $re = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC");

        // Check if the table has any data
        if (mysqli_num_rows($re) > 0) {
            // Begin the table and table headers
            echo '<table border="1" cellpadding="10">';
            echo '<tr>';
            echo '<th>name</th>';
            echo '<th>email</th>';
            echo '<th>phone_no</th>';
            echo '<th>message</th>';

            echo '</tr>';

            // Fetch each row from the database and display in the table
            while ($array = mysqli_fetch_assoc($re)) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($array['name']) . '</td>';
                echo '<td>' . htmlspecialchars($array['email']) . '</td>';
                echo '<td>' . htmlspecialchars($array['phone']) . '</td>';
                echo '<td>' . htmlspecialchars($array['message']) . '</td>';

                echo '</tr>';
            }

            // Close the table
            echo '</table>';
        } else {
            echo '<p>No users found.</p>';
        }

        // Close the database connection
        mysqli_close($conn);
        ?>
    </div>
</body>
</html>
