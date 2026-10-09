<?php
require_once "db.php";

// Fetch login users
$query = "
    SELECT login_logs.id, users.full_name
    FROM login_logs
    JOIN users ON login_logs.user_id = users.id
    ORDER BY login_logs.login_at DESC
";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Users | Pharmacy Admin</title>

    <link rel="stylesheet" href="admin-sidebar.css">
    <link rel="stylesheet" href="register.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>

    <!-- ================= SIDEBAR ================= -->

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


    <!-- ================= MAIN CONTENT ================= -->

    <div class="content">

        <div class="top-bar">

            <div>
                <h1>Login Users</h1>
                <p>Users registered in the pharmacy system</p>
            </div>

            <div class="page-icon">
                <i class="fas fa-users"></i>
            </div>

        </div>


        <!-- ================= USERS CARD ================= -->

        <div class="table-card">

            <div class="table-header">

                <div>
                    <h2>Login Records</h2>

                    <?php
                    $total = mysqli_num_rows($result);
                    ?>

                    <span>
                        <?php echo $total; ?> user(s) found
                    </span>
                </div>

            </div>


            <?php if ($total > 0) { ?>

                <div class="table-container">

                    <table>

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Account Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            while ($row = mysqli_fetch_assoc($result)) {

                                echo "<tr>";

                                echo "<td>" . htmlspecialchars($row['id']) . "</td>";

                                /*
                                 * Change 'username' below if your database
                                 * uses a different column name.
                                 */
                                echo "<td>"
                                    . htmlspecialchars($row['full_name'])
                                    . "</td>";

                                echo "<td>
                                        <span class='status active-status'>
                                            <i class='fas fa-circle'></i>
                                            Active
                                        </span>
                                      </td>";

                                echo "</tr>";
                            }

                            ?>

                        </tbody>

                    </table>

                </div>

            <?php } else { ?>

                <div class="no-data">

                    <i class="fas fa-user-slash"></i>

                    <h3>No Login Users Found</h3>

                    <p>
                        There are currently no login records in the database.
                    </p>

                </div>

            <?php } ?>

        </div>

    </div>

</body>

</html>

<?php
mysqli_close($conn);
?>