<?php
// AI Career Coach - Registration

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

$pageTitle = "Register - AI Career Coach";
$baseUrl = '/Career_Coach/public/';

$message = "";
$messageColor = "red";
$fullName = "";
$email = "";

// Handle registration submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullName = trim($_POST["fullName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";
    $csrfToken = $_POST["csrf_token"] ?? "";

    // Validate CSRF token
    if (!is_string($csrfToken) ||
        !hash_equals($_SESSION["csrf_token"], $csrfToken)) {

        $message = "Invalid form submission. Please try again.";

    } elseif ($fullName === "" || mb_strlen($fullName) > 100) {

        $message = "Please enter a valid full name (maximum 100 characters).";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
              strlen($email) > 100) {

        $message = "Please enter a valid email address.";

    } elseif (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[^A-Za-z0-9]/', $password)
    ) {

        $message = "Password does not meet the requirements.";

    } elseif ($password !== $confirmPassword) {

        $message = "Passwords do not match.";

    } else {

        try {
            // Check whether the email already exists
            $stmt = $pdo->prepare(
                "SELECT id FROM users WHERE email = ?"
            );

            $stmt->execute([$email]);

            if ($stmt->fetch()) {

                $message = "This email is already registered.";

            } else {

                // Hash password before saving
                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert user using prepared statement
                $stmt = $pdo->prepare(
                    "INSERT INTO users
                     (full_name, email, password_hash)
                     VALUES (?, ?, ?)"
                );

                $stmt->execute([
                    $fullName,
                    $email,
                    $passwordHash
                ]);

                $message = "Registration successful! You can now log in.";
                $messageColor = "green";

                $fullName = "";
                $email = "";
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

            if ($e->getCode() === "23000") {
                $message = "This email is already registered.";
            } else {
                $message = "Registration failed. Please try again.";
            }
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

    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="auth-page">
    <div class="container">

        <section class="auth-card">

            <h1>Create Your Account</h1>

            <p>
                Register to start improving your resume
                and preparing for your career.
            </p>

            <form id="registerForm" method="POST" action="register.php" novalidate>

                <!-- CSRF Protection -->
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>"
                >

                <!-- Full Name -->
                <div class="form-group">

                    <label for="fullName">Full Name</label>

                    <input
                        type="text"
                        id="fullName"
                        name="fullName"
                        value="<?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>"
                        autocomplete="name"
                        maxlength="100"
                        required
                    >

                    <small class="error-message" id="nameError"></small>

                </div>

                <!-- Email -->
                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                        autocomplete="email"
                        maxlength="100"
                        required
                    >

                    <small class="error-message" id="emailError"></small>

                </div>

                <!-- Password -->
                <div class="form-group">

                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >

                    <small class="error-message" id="passwordError"></small>

                    <p id="passwordRequirements">
                        Password must contain:
                    </p>

                    <ul>
                        <li>At least 8 characters</li>
                        <li>One uppercase letter (A-Z)</li>
                        <li>One lowercase letter (a-z)</li>
                        <li>One number (0-9)</li>
                        <li>One special character (!@#$% etc.)</li>
                    </ul>

                </div>

                <!-- Confirm Password -->
                <div class="form-group">

                    <label for="confirmPassword">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="confirmPassword"
                        name="confirmPassword"
                        autocomplete="new-password"
                        required
                    >

                    <small class="error-message" id="confirmError"></small>

                </div>

                <button type="submit" class="btn-primary">
                    Register
                </button>

            </form>

            <p class="auth-link">
                Already have an account?
                <a href="login.php">Login here</a>
            </p>

            <div
                id="registerMessage"
                role="status"
                aria-live="polite"
                style="color: <?php echo $messageColor; ?>;"
            >
                <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            </div>

        </section>

    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script src="assets/js/app.js"></script>

<script>
// JavaScript Registration Validation

document.getElementById("registerForm")
    .addEventListener("submit", function(event) {

    const name = document.getElementById("fullName").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const confirmPassword =
        document.getElementById("confirmPassword").value;

    // Clear previous errors
    document.querySelectorAll(".error-message")
        .forEach(function(error) {
            error.textContent = "";
        });

    let valid = true;

    // Full name validation
    if (name === "") {
        document.getElementById("nameError").textContent =
            "Full name is required.";
        valid = false;
    }

    // Email validation
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        document.getElementById("emailError").textContent =
            "Please enter a valid email address.";
        valid = false;
    }

    // Password validation
    const hasUppercase = /[A-Z]/.test(password);
    const hasLowercase = /[a-z]/.test(password);
    const hasNumber = /[0-9]/.test(password);
    const hasSpecial = /[^A-Za-z0-9]/.test(password);
    const hasMinimumLength = password.length >= 8;

    if (
        !hasUppercase ||
        !hasLowercase ||
        !hasNumber ||
        !hasSpecial ||
        !hasMinimumLength
    ) {
        document.getElementById("passwordError").textContent =
            "Password must meet all the requirements listed below.";

        valid = false;
    }

    // Confirm password
    if (confirmPassword === "") {

        document.getElementById("confirmError").textContent =
            "Please confirm your password.";

        valid = false;

    } else if (confirmPassword !== password) {

        document.getElementById("confirmError").textContent =
            "Passwords do not match.";

        valid = false;
    }

    // Prevent submission only if validation fails
    if (!valid) {
        event.preventDefault();
    }

});
</script>

</body>
</html>
