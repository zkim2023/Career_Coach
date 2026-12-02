<?php
// AI Career Coach - Authentication Check

// Load session configuration
require_once __DIR__ . '/../config/config.php';

// Check if the user is authenticated
if (empty($_SESSION["user_id"])) {

    // Redirect unauthenticated users to login
    header("Location: /Career_Coach/public/login.php");
    exit;
}

// Logged-in user information
$currentUserId = $_SESSION["user_id"];
$currentUserName = $_SESSION["full_name"] ?? "Student";
?>
