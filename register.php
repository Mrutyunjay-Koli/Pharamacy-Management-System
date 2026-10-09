<?php
require_once "db.php";
 
// Fetch users
$query = "SELECT id, full_name, email FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $query);
 
// Check query
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
 
// Total users
$totalUsers = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registered Users - Admin Panel</title>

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

        <!-- Page Header -->

        <div class="page-header">

            <div>
                <h1>
                    <i class="fas fa-users"></i>
                    Registered Users
                </h1>

                <p>
                    Manage users registered on your pharmacy website.
                </p>
            </div>

            <div class="user-count">

                <i class="fas fa-users"></i>

                <div>
                    <span>Total Users</span>
                    <strong><?php echo $totalUsers; ?></strong>
                </div>

            </div>

        </div>


        <!-- Search -->

        <div class="search-box">

            <i class="fas fa-search"></i>

            <input
                type="text"
                id="searchInput"
                placeholder="Search users by name or email..."
                onkeyup="searchUsers()">

        </div>


        <!-- Users Table -->

        <div class="table-container">

            <table id="usersTable">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                    </tr>

                </thead>

                <tbody>

                    <?php

                    if ($totalUsers > 0) {

                        while ($user = mysqli_fetch_assoc($result)) {

                            echo "<tr>";

                            echo "<td>" .
                                htmlspecialchars($user[array_key_first($user)]) .
                                "</td>";

                            $values = array_values($user);

                            echo "<td>" .
                                htmlspecialchars($values[1] ?? '') .
                                "</td>";

                            echo "<td>" .
                                htmlspecialchars($values[2] ?? '') .
                                "</td>";

                            echo "</tr>";
                        }

                    } else {

                        echo '
                        <tr>
                            <td colspan="3" class="no-users">
                                <i class="fas fa-user-slash"></i>
                                <br>
                                No registered users found.
                            </td>
                        </tr>';

                    }

                    ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- ================= SEARCH SCRIPT ================= -->

    <script>

        function searchUsers() {

            let input =
                document.getElementById("searchInput")
                    .value
                    .toLowerCase();

            let table =
                document.getElementById("usersTable");

            let rows =
                table.getElementsByTagName("tr");

            for (let i = 1; i < rows.length; i++) {

                let text =
                    rows[i].textContent.toLowerCase();

                if (text.includes(input)) {

                    rows[i].style.display = "";

                } else {

                    rows[i].style.display = "none";

                }
            }
        }

    </script>

</body>

</html>

<?php
mysqli_close($conn);
?>