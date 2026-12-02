<?php

// Two-factor authentication encryption key
define('TWO_FACTOR_ENCRYPTION_KEY', require __DIR__ . '/2fa_key.php');

// AI Career Coach - Application Configuration

// Session cookie security settings
if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/Career_Coach/public/',
        'secure' => !empty($_SERVER['HTTPS']) &&
                    $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Log users out after 30 minutes of inactivity
$timeout = 1800;

if (isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity']) > $timeout) {

   // Clear all session data
    $_SESSION = [];

    // Destroy the expired session
    session_destroy();

    // Start a fresh session
    session_start();

    // Generate a new session ID for security
    session_regenerate_id(true);
}

$_SESSION['last_activity'] = time();

// Generate a CSRF token for secure forms
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Google Gemini API configuration
define('AI_PROVIDER', 'gemini');
define('GEMINI_API_KEY', 'YOUR_GEMINI_API_KEY_HERE');
?>
