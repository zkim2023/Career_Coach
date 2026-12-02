<?php
// AI Career Coach - Login Page with Two-Factor Authentication

// Start secure PHP session
require_once __DIR__ . '/../config/config.php';

// Connect to MySQL
require_once __DIR__ . '/../config/db.php';

$pageTitle = "Login - AI Career Coach";
$baseUrl = '/Career_Coach/public/';

$message = "";
$email = "";

// Prevent caching of the login page
header('Cache-Control: no-store');

// Redirect users who are already logged in
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

// Generate CSRF token if one does not exist
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $emailInput = $_POST["email"] ?? "";
    $email = is_string($emailInput) ? trim($emailInput) : "";
    $password = $_POST["password"] ?? "";
    $csrfToken = $_POST["csrf_token"] ?? "";

    // Check CSRF token
    if (
        !is_string($csrfToken) ||
        !hash_equals($_SESSION["csrf_token"], $csrfToken)
    ) {
        $message = "Invalid form submission. Please try again.";

    } elseif (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !is_string($password) ||
        $password === ""
    ) {
        $message = "Please enter a valid email and password.";

    } else {

        // Clear any previous pending 2FA login
        unset(
            $_SESSION["pending_2fa_user_id"],
            $_SESSION["pending_2fa_started_at"],
            $_SESSION["verify_2fa_attempts"],
            $_SESSION["verify_2fa_csrf"]
        );

        try {

            // Find registered user by email
            // Include two-factor authentication status
            $stmt = $pdo->prepare(
                "SELECT id, full_name, email, password_hash,
                        two_factor_enabled
                 FROM users
                 WHERE email = ?
                 LIMIT 1"
            );

            $stmt->execute([$email]);

            $user = $stmt->fetch();

            // Verify password against stored hash
            if (
                $user &&
                password_verify($password, $user["password_hash"])
            ) {

                // Prevent session fixation
                session_regenerate_id(true);

                // Clear previous session information
                $_SESSION = [];

                // Generate fresh CSRF token
                $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

                // Update session activity
                $_SESSION["last_activity"] = time();

                // Check whether 2FA is enabled
                if ((int) $user["two_factor_enabled"] === 1) {

                    // Store temporary authentication information
                    $_SESSION["pending_2fa_user_id"] =
                        (int) $user["id"];

                    $_SESSION["pending_2fa_started_at"] = time();

                    // Initialize verification attempts
                    $_SESSION["verify_2fa_attempts"] = 0;

                    // Generate CSRF token for verification
                    $_SESSION["verify_2fa_csrf"] =
                        bin2hex(random_bytes(32));

                    // Redirect to two-factor verification
                    // Do not create an authenticated session yet
                    header("Location: verify_2fa.php");
                    exit;
                }

                // Complete normal login for users without 2FA
                $_SESSION["user_id"] = (int) $user["id"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["last_activity"] = time();

                // Two-factor authentication was not required
                $_SESSION["two_factor_verified"] = false;

                // Redirect to dashboard
                header("Location: dashboard.php");
                exit;

            } else {

                $message = "Invalid email or password.";
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $message = "Login failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($pageTitle); ?>
    </title>

    <!-- Main CSS -->
    <link rel="stylesheet"
          href="<?= htmlspecialchars($baseUrl) ?>assets/css/style.css">

</head>

<body>

    <!-- Shared Navigation -->
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main class="auth-page">

        <div class="container">

            <section class="auth-card">

                <h1>Login to Your Account</h1>

                <p>
                    Welcome back! Log in to access
                    your AI Career Coach dashboard.
                </p>

                <!-- Login Form -->
                <form
                    id="loginForm"
                    method="POST"
                    action="login.php"
                    novalidate
                >

                    <!-- CSRF Token -->
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?php echo htmlspecialchars(
                            $_SESSION['csrf_token'],
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"
                    >

                    <!-- Email Address -->
                    <div class="form-group">

                        <label for="loginEmail">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="loginEmail"
                            name="email"
                            placeholder="Enter your email"
                            value="<?php echo htmlspecialchars(
                                $email,
                                ENT_QUOTES,
                                'UTF-8'
                            ); ?>"
                            autocomplete="email"
                            required
                        >

                        <small
                            class="error-message"
                            id="loginEmailError">
                        </small>

                    </div>

                    <!-- Password -->
                    <div class="form-group">

                        <label for="loginPassword">
                            Password
                        </label>

                        <input
                            type="password"
                            id="loginPassword"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <small
                            class="error-message"
                            id="loginPasswordError">
                        </small>

                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn-primary">
                        Login
                    </button>

                </form>

                <!-- Registration Link -->
                <p class="auth-link">
                    Don't have an account?
                    <a href="register.php">Register here</a>
                </p>

                <!-- Login Message -->
                <div
                    id="loginMessage"
                    role="alert"
                    aria-live="polite"
                    style="color: red;"
                >
                    <?php echo htmlspecialchars(
                        $message,
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>
                </div>

            </section>

        </div>

    </main>

    <!-- Shared Footer -->
    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <!-- Main JavaScript -->
    <script src="<?= htmlspecialchars($baseUrl) ?>assets/js/app.js">
    </script>

    <!-- JavaScript Login Validation -->
    <script>

        document.getElementById("loginForm")
            .addEventListener("submit", function(event) {

            const email = document
                .getElementById("loginEmail")
                .value.trim();

            const password = document
                .getElementById("loginPassword")
                .value;

            // Clear previous errors
            document.getElementById("loginEmailError")
                .textContent = "";

            document.getElementById("loginPasswordError")
                .textContent = "";

            let valid = true;

            // Validate email
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(email)) {

                document.getElementById("loginEmailError")
                    .textContent =
                    "Please enter a valid email address.";

                valid = false;
            }

            // Validate password
            if (password === "") {

                document.getElementById("loginPasswordError")
                    .textContent =
                    "Password is required.";

                valid = false;
            }

            // Only stop submission if validation fails
            if (!valid) {
                event.preventDefault();
            }

        });

    </script>

</body>

</html>