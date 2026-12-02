<?php
// AI Career Coach - Logout

// Load session configuration
require_once __DIR__ . '/../config/config.php';

// Clear all session variables
$_SESSION = [];

// Delete the session cookie
if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(session_name(), "", [
        "expires" => time() - 3600,
        "path" => $params["path"],
        "domain" => $params["domain"],
        "secure" => $params["secure"],
        "httponly" => $params["httponly"],
        "samesite" => $params["samesite"]
    ]);
}

// Destroy the PHP session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit;
?>
