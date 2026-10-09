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
        <h1>Feedback</h1>
        <?php
        require_once "db.php";

        // LEFT JOIN keeps older general-feedback rows (no medicine_id) visible too
        $re = mysqli_query($conn,
            "SELECT r.name, r.email, r.rating, r.comment, r.created_at, m.name AS medicine_name
             FROM reviews r
             LEFT JOIN medicines m ON m.id = r.medicine_id
             ORDER BY r.created_at DESC"
        );

        if ($re && mysqli_num_rows($re) > 0) {
            echo '<table border="1" cellpadding="10">';
            echo '<tr>';
            echo '<th>product</th>';
            echo '<th>rating</th>';
            echo '<th>name</th>';
            echo '<th>email</th>';
            echo '<th>feedback</th>';
            echo '<th>date</th>';
            echo '</tr>';

            while ($array = mysqli_fetch_assoc($re)) {
                $stars = '';
                if ($array['rating'] !== null) {
                    $stars = str_repeat('★', (int) $array['rating']) . str_repeat('☆', 5 - (int) $array['rating']);
                }

                echo '<tr>';
                echo '<td>' . ($array['medicine_name'] !== null
                        ? htmlspecialchars($array['medicine_name'])
                        : '<em>General</em>') . '</td>';
                echo '<td style="color:#f5a623; white-space:nowrap;">' . $stars . '</td>';
                echo '<td>' . htmlspecialchars($array['name']) . '</td>';
                echo '<td>' . htmlspecialchars($array['email'] ?? '') . '</td>';
                echo '<td>' . htmlspecialchars($array['comment'] ?? '') . '</td>';
                echo '<td>' . date("d M Y", strtotime($array['created_at'])) . '</td>';
                echo '</tr>';
            }

            echo '</table>';
        } else {
            echo '<p>No reviews yet.</p>';
        }

        mysqli_close($conn);
        ?>
    </div>
</body>
</html>
