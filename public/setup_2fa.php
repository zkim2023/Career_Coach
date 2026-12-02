<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/two_factor.php';
require_once __DIR__ . '/../vendor/autoload.php';

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

header('Cache-Control: no-store');

$baseUrl = '/Career_Coach/public/';
$pageTitle = 'Setup Two-Factor Authentication';

$userId = (int) $_SESSION['user_id'];
$error = '';
$success = '';

// Retrieve the current user
$stmt = $pdo->prepare(
    "SELECT id, email, two_factor_enabled
     FROM users WHERE id = ?"
);

$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: login.php');
    exit;
}

$enabled = (bool) $user['two_factor_enabled'];

// Generate a CSRF token
if (empty($_SESSION['setup_2fa_csrf'])) {
    $_SESSION['setup_2fa_csrf'] = bin2hex(random_bytes(32));
}

// Generate a temporary authenticator secret
if (!$enabled && empty($_SESSION['pending_2fa_secret'])) {
    $_SESSION['pending_2fa_secret'] = generateTwoFactorSecret();
}

// Process the verification form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$enabled) {

    $csrf = $_POST['csrf_token'] ?? '';
    $code = $_POST['code'] ?? '';

    if (is_string($code)) {
        $code = trim($code);
    }

    if (
        !is_string($csrf) ||
        !hash_equals($_SESSION['setup_2fa_csrf'], $csrf)
    ) {

        $error = 'Invalid request. Please try again.';

    } elseif (
        !is_string($code) ||
        !preg_match('/^[0-9]{6}$/', $code)
    ) {

        $error = 'Please enter a valid six-digit code.';

    } elseif (
        ($_SESSION['setup_2fa_attempts'] ?? 0) >= 5 &&
        time() < ($_SESSION['setup_2fa_retry_at'] ?? 0)
    ) {

        $error = 'Too many attempts. Please wait five minutes.';

    } else {

        // Reset attempts after the waiting period expires
        if (
            isset($_SESSION['setup_2fa_retry_at']) &&
            time() >= $_SESSION['setup_2fa_retry_at']
        ) {
            $_SESSION['setup_2fa_attempts'] = 0;
            unset($_SESSION['setup_2fa_retry_at']);
        }

        $secret = $_SESSION['pending_2fa_secret'];

        // Verify the authenticator code
        if (verifyTwoFactorCode($secret, $code)) {

            // Encrypt the authenticator secret
            $encryptedSecret = encryptTwoFactorSecret($secret);

            // Enable two-factor authentication
            $stmt = $pdo->prepare(
                "UPDATE users
                 SET two_factor_secret = ?,
                     two_factor_enabled = 1,
                     two_factor_last_used = NULL
                 WHERE id = ?
                 AND two_factor_enabled = 0"
            );

            $stmt->execute([$encryptedSecret, $userId]);

            if ($stmt->rowCount() === 1) {

                // Remove temporary session information
                unset(
                    $_SESSION['pending_2fa_secret'],
                    $_SESSION['setup_2fa_attempts'],
                    $_SESSION['setup_2fa_retry_at'],
                    $_SESSION['setup_2fa_csrf']
                );

                // Regenerate the session ID
                session_regenerate_id(true);

                $enabled = true;

                $success = 'Two-factor authentication enabled successfully!';

            } else {

                $error = 'Account settings changed. Please reload the page.';
            }

        } else {

            // Increase the number of failed attempts
            $_SESSION['setup_2fa_attempts'] =
                ($_SESSION['setup_2fa_attempts'] ?? 0) + 1;

            // Block verification after five failed attempts
            if ($_SESSION['setup_2fa_attempts'] >= 5) {

                $_SESSION['setup_2fa_retry_at'] = time() + 300;

                $error = 'Too many attempts. Please wait five minutes.';

            } else {

                $error = 'Invalid verification code. Please try again.';
            }
        }
    }
}

// Generate the QR code locally
$qrImage = '';

if (!$enabled) {

    $secret = $_SESSION['pending_2fa_secret'];

    $uri = getTwoFactorUri($secret, $user['email']);

    $renderer = new ImageRenderer(
        new RendererStyle(250),
        new SvgImageBackEnd()
    );

    $writer = new Writer($renderer);

    $qrCode = $writer->writeString($uri);

    $qrImage = 'data:image/svg+xml;base64,' .
               base64_encode($qrCode);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Setup Two-Factor Authentication - AI Career Coach
    </title>

    <!-- Connect the website stylesheet -->
    <link rel="stylesheet"
          href="<?= htmlspecialchars($baseUrl) ?>assets/css/style.css">

    <!-- Connect the website JavaScript -->
    <script
        src="<?= htmlspecialchars($baseUrl) ?>assets/js/app.js"
        defer>
    </script>

</head>

<body>

<?php

// Include the website header
require_once __DIR__ . '/../includes/header.php';

?>

<main class="container">

    <h1>Set Up Two-Factor Authentication</h1>

    <p>
        Protect your AI Career Coach account with
        an authenticator application.
    </p>

    <?php if ($error !== ''): ?>

        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>

    <?php endif; ?>

    <?php if ($success !== ''): ?>

        <p style="color: green;">
            <?= htmlspecialchars($success) ?>
        </p>

    <?php endif; ?>

    <?php if ($enabled): ?>

        <p style="color: green;">
            Two-factor authentication is enabled on your account.
        </p>

        <a href="dashboard.php">
            Return to Dashboard
        </a>

    <?php else: ?>

        <div style="
            background: white;
            padding: 30px;
            border-radius: 12px;
            max-width: 600px;
            margin: 30px auto;
            text-align: center;
        ">

            <h2>Step 1: Open Your Authenticator App</h2>

            <p>
                Use Google Authenticator or
                Microsoft Authenticator.
            </p>

            <h2>Step 2: Scan the QR Code</h2>

            <img
                src="<?= htmlspecialchars($qrImage) ?>"
                alt="Authenticator QR Code"
                width="250"
                height="250"
            >

            <h2>Step 3: Enter Verification Code</h2>

            <form method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(
                        $_SESSION['setup_2fa_csrf']
                    ) ?>"
                >

                <label for="code">
                    Six-Digit Verification Code
                </label>

                <input
                    type="text"
                    id="code"
                    name="code"
                    maxlength="6"
                    minlength="6"
                    pattern="[0-9]{6}"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    placeholder="000000"
                    required
                    style="
                        text-align: center;
                        font-size: 24px;
                        letter-spacing: 5px;
                        margin: 15px 0;
                    "
                >

                <button type="submit" class="btn">
                    Enable Two-Factor Authentication
                </button>

            </form>

            <p>
                <a href="dashboard.php">
                    Return to Dashboard
                </a>
            </p>

        </div>

    <?php endif; ?>

</main>

<?php

// Include the website footer
require_once __DIR__ . '/../includes/footer.php';

?>

</body>

</html>