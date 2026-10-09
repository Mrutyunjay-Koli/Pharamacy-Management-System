<?php

session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $form_type = $_POST['form_type'] ?? '';

    // =====================================================
    // SIGN UP
    // =====================================================
    if ($form_type === 'signup') {

        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($username === '' || $email === '' || $password === '') {

            header("Location: login.php?error=" . urlencode("All fields are required."));
            exit();

        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            header("Location: login.php?error=" . urlencode("Please enter a valid email address."));
            exit();

        }

        $safe_username = mysqli_real_escape_string($conn, $username);
        $safe_email    = mysqli_real_escape_string($conn, $email);

        $check_query = "SELECT id FROM users WHERE email = '$safe_email' OR full_name = '$safe_username' LIMIT 1";
        $check_result = mysqli_query($conn, $check_query);

        if ($check_result && mysqli_num_rows($check_result) > 0) {

            header("Location: login.php?error=" . urlencode("Username or email is already registered."));
            exit();

        }

        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $safe_hash = mysqli_real_escape_string($conn, $password_hash);

        $insert_query = "
            INSERT INTO users (full_name, email, password_hash, role)
            VALUES ('$safe_username', '$safe_email', '$safe_hash', 'customer')
        ";

        if (mysqli_query($conn, $insert_query)) {

            mysqli_close($conn);
            header("Location: login.php?success=" . urlencode("Account created! Please log in."));
            exit();

        } else {

            mysqli_close($conn);
            header("Location: login.php?error=" . urlencode("Something went wrong. Please try again."));
            exit();

        }

    }

    // =====================================================
    // SIGN IN
    // =====================================================
    if ($form_type === 'signin') {

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($username === '' || $password === '') {

            header("Location: login.php?error=" . urlencode("Please enter both username and password."));
            exit();

        }

        $safe_username = mysqli_real_escape_string($conn, $username);

        $query = "SELECT id, full_name, password_hash FROM users WHERE full_name = '$safe_username' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) === 1) {

            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['password_hash'])) {

                $_SESSION['user_id']        = $user['id'];
                $_SESSION['user_name']      = $user['full_name'];
                $_SESSION['user_logged_in'] = true;

                // Record the login event (this is what the admin
                // dashboard's "Login Records" stat counts).
                $safe_user_id = (int) $user['id'];
                mysqli_query($conn, "INSERT INTO login_logs (user_id) VALUES ($safe_user_id)");

                mysqli_close($conn);
                header("Location: home.html");
                exit();

            }

        }

        header("Location: login.php?error=" . urlencode("Invalid username or password."));
        exit();

    }

}

mysqli_close($conn);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy</title>
    <link rel="stylesheet" type="text/css" href="login.css">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

    <div class="container" id="container">

        <!-- Sign-Up Form -->
        <div class="form sign-up-container">
            <form action="login.php" method="post">
                <input type="hidden" name="form_type" value="signup">

                <h1>Create An Account</h1>

                <!-- Social Icons -->
                <div class="social-container">
                    <a href="#" class="social"><i class="fa fa-facebook-official"></i></a>
                    <a href="#" class="social"><i class="fa fa-google-plus"></i></a>
                    <a href="#" class="social"><i class="fa fa-linkedin"></i></a>
                </div>

                <span>Or Use Your Email For Registration</span>

                <!-- Input Fields -->
                <div class="input-field">
                    <i class="fa fa-user"></i>
                    <input type="text" placeholder="Username" name="username" required>
                </div>
                <div class="input-field">
                    <i class="fa fa-envelope"></i>
                    <input type="email" placeholder="Email" name="email" required>
                </div>
                <div class="input-field">
                    <i class="fa fa-lock"></i>
                    <input type="password" placeholder="Password" name="password" required>
                </div>

                <button type="submit">Sign Up</button>
            </form>
        </div>

        <!-- Sign-In Form -->
        <div class="form sign-in-container">
            <form action="login.php" method="post">
                <input type="hidden" name="form_type" value="signin">

                <h1>Login</h1>

                <!-- Social Icons -->
                <div class="social-container">
                    <a href="#" class="social"><i class="fa fa-facebook-official"></i></a>
                    <a href="#" class="social"><i class="fa fa-google-plus"></i></a>
                    <a href="#" class="social"><i class="fa fa-linkedin"></i></a>
                </div>

                <span>Or Use Your Account</span>

                <!-- Input Fields -->
                <div class="input-field">
                    <i class="fa fa-user"></i>
                    <input type="text" placeholder="Username" name="username" required>
                </div>
                <div class="input-field">
                    <i class="fa fa-lock"></i>
                    <input type="password" placeholder="Password" name="password" required>
                </div>

                <button type="submit">Login</button>
            </form>
        </div>

        <!-- Overlay Section -->
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Welcome Back</h1>
                    <p>To keep connected with us, please log in with your personal information.</p>
                    <img src="best.jpg" alt="Pharmacy">
                    <button class="btn" id="signIn">Login</button>
                </div>

                <div class="overlay-panel overlay-right">
                    <h1>Hello User</h1>
                    <p>Enter your personal details and start your journey with us.</p>
                    <img src="best.jpg" alt="Pharmacy">
                    <button class="btn" id="signUp">Sign Up</button>
                </div>
            </div>
        </div>

    </div>

    <!-- JavaScript for Form Toggle -->
    <script>
        document.getElementById('signUp').addEventListener('click', () => {
            document.getElementById('container').classList.add("right-panel-active");
        });

        document.getElementById('signIn').addEventListener('click', () => {
            document.getElementById('container').classList.remove("right-panel-active");
        });



         // Function to get query parameters
         function getQueryParam(param) {
            let searchParams = new URLSearchParams(window.location.search);
            return searchParams.get(param);
        }

        // Show alert if 'error' or 'success' parameter exists in URL
        let errorMessage = getQueryParam('error');
        let successMessage = getQueryParam('success');

        if (errorMessage) {
            alert("❌ " + errorMessage); // Show error popup
        }

        if (successMessage) {
            alert("✅ " + successMessage); // Show success popup
        }

    </script>

</body>
</html>
