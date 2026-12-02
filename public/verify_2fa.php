<?php
// AI Career Coach - Two-Factor Authentication Verification

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/two_factor.php';

use OTPHP\TOTP;

$baseUrl = '/Career_Coach/public/';
$error = '';

// Prevent caching of the verification page
header('Cache-Control: no-store');

// Require successful password verification first
if (
    empty($_SESSION['pending_2fa_user_id']) ||
    empty($_SESSION['pending_2fa_started_at'])
) {
    header('Location: ' . $baseUrl . 'login.php');
    exit;
}

// Expire pending authentication after five minutes
if (time() - $_SESSION['pending_2fa_started_at'] >= 300) {
    unset(
        $_SESSION['pending_2fa_user_id'],
        $_SESSION['pending_2fa_started_at']
    );

    header('Location: ' . $baseUrl . 'login.php');
    exit;
}

$userId = (int) $_SESSION['pending_2fa_user_id'];

// Generate CSRF token
if (empty($_SESSION['verify_2fa_csrf'])) {
    $_SESSION['verify_2fa_csrf'] = bin2hex(random_bytes(32));
}

// Retrieve the user's account
$stmt = $pdo->prepare(
    "SELECT id, full_name, email, two_factor_secret,
            two_factor_enabled, two_factor_last_used
     FROM users
     WHERE id = ?"
);

$stmt->execute([$userId]);
$user = $stmt->fetch();

// Ensure two-factor authentication is enabled
if (
    !$user ||
    (int) $user['two_factor_enabled'] !== 1 ||
    empty($user['two_factor_secret'])
) {
    header('Location: ' . $baseUrl . 'logout.php');
    exit;
}

// Initialize verification attempts
if (!isset($_SESSION['verify_2fa_attempts'])) {
    $_SESSION['verify_2fa_attempts'] = 0;
}

// Process verification form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $csrfToken = $_POST['csrf_token'] ?? '';
    $code = $_POST['code'] ?? '';

    if (
        !is_string($csrfToken) ||
        !hash_equals($_SESSION['verify_2fa_csrf'], $csrfToken)
    ) {
        $error = 'Invalid request. Please try again.';
    } elseif ($_SESSION['verify_2fa_attempts'] >= 5) {

        $error = 'Too many failed attempts. Please log in again.';

    } else {

        $_SESSION['verify_2fa_attempts']++;

        if (
            !is_string($code) ||
            !preg_match('/^[0-9]{6}$/D', trim($code))
        ) {
            $error = 'Please enter a valid six-digit code.';
        } else {

            $code = trim($code);

            try {

                // Decrypt the stored authenticator secret
                $secret = decryptTwoFactorSecret(
                    $user['two_factor_secret']
                );

                // Create the TOTP authenticator
                $totp = TOTP::create($secret);

                $currentTime = time();
                $currentStep = intdiv($currentTime, 30);

                $matchedStep = null;

                // Allow one 30-second interval of clock difference
                foreach ([
                    $currentStep,
                    $currentStep - 1,
                    $currentStep + 1
                ] as $step) {

                    if (hash_equals(
                        $totp->at($step * 30),
                        $code
                    )) {
                        $matchedStep = $step;
                        break;
                    }
                }

                if ($matchedStep === null) {

                    $error = 'Invalid verification code. Please try again.';

                } else {

                    // Prevent previously used codes from being accepted
                    $update = $pdo->prepare(
                        "UPDATE users
                         SET two_factor_last_used = ?
                         WHERE id = ?
                         AND two_factor_enabled = 1
                         AND (
                             two_factor_last_used IS NULL
                             OR two_factor_last_used < ?
                         )"
                    );

                    $update->execute([
                        $matchedStep,
                        $userId,
                        $matchedStep
                    ]);

                    if ($update->rowCount() !== 1) {

                        $error = 'This code has already been used. '
                               . 'Please wait for a new code.';

                    } else {

                        // Regenerate the session ID
                        session_regenerate_id(true);

                        // Remove temporary authentication information
                        $_SESSION = [];

                        // Complete the authenticated session
                        $_SESSION['user_id'] = (int) $user['id'];
                        $_SESSION['full_name'] = $user['full_name'];
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['two_factor_verified'] = true;
                        $_SESSION['last_activity'] = time();
                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                        // Redirect to the dashboard
                        header(
                            'Location: ' . $baseUrl . 'dashboard.php'
                        );
                        exit;
                    }
                }

            } catch (Throwable $e) {

                error_log('2FA verification error: ' . $e->getMessage());

                $error = 'Unable to verify your code. Please try again.';
            }
        }
    }

    // End pending login after five unsuccessful attempts
    if ($_SESSION['verify_2fa_attempts'] >= 5) {

        unset(
            $_SESSION['pending_2fa_user_id'],
            $_SESSION['pending_2fa_started_at'],
            $_SESSION['verify_2fa_csrf'],
            $_SESSION['verify_2fa_attempts']
        );

        header('Location: ' . $baseUrl . 'login.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Verify Two-Factor Authentication - AI Career Coach</title>

    <link rel="stylesheet"
          href="<?= htmlspecialchars($baseUrl) ?>assets/css/style.css">

    <style>

        .verification-container {
            max-width: 500px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .verification-container h1 {
            color: #11284b;
            font-size: 28px;
            margin-bottom: 20px;
        }

        .verification-container label {
            display: block;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
        }

        .verification-code {
            width: 100%;
            padding: 15px;
            font-size: 28px;
            text-align: center;
            letter-spacing: 10px;
            border: 1px solid #b8c5d6;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .verify-button {
            width: 100%;
            margin-top: 20px;
            padding: 14px;
            background: #173969;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .verify-button:hover {
            background: #11284b;
        }

        .error-message {
            color: red;
            margin-top: 15px;
        }

        .verification-note {
            color: #555;
            font-size: 14px;
            margin-top: 15px;
        }

        .cancel-link {
            display: block;
            text-align: center;
            margin-top: 20px;
        }

    </style>

</head>

<body>

    <?php require __DIR__ . '/../includes/header.php'; ?>

    <main>

        <section class="verification-container">

            <h1>Two-Factor Authentication</h1>

            <p>
                Open your authenticator app and enter
                the six-digit verification code for
                your AI Career Coach account.
            </p>

            <form method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(
                        $_SESSION['verify_2fa_csrf']
                    ) ?>"
                >

                <label for="code">
                    Verification Code
                </label>

                <input
                    type="text"
                    id="code"
                    name="code"
                    class="verification-code"
                    placeholder="000000"
                    maxlength="6"
                    minlength="6"
                    pattern="[0-9]{6}"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    required
                    autofocus
                >

                <button type="submit" class="verify-button">
                    Verify and Login
                </button>

            </form>

            <?php if ($error !== ''): ?>

                <p class="error-message" role="alert">
                    <?= htmlspecialchars($error) ?>
                </p>

            <?php endif; ?>

            <p class="verification-note">
                Your authenticator code changes every 30 seconds.
            </p>

            <a href="<?= htmlspecialchars($baseUrl) ?>logout.php"
               class="cancel-link">
                Cancel and Return to Login
            </a>

        </section>

    </main>

    <?php require __DIR__ . '/../includes/footer.php'; ?>

    <script src="<?= htmlspecialchars($baseUrl) ?>assets/js/app.js">
    </script>

</body>

</html>