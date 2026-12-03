<?php
// Shared header for AI Career Coach & CV Reviewer

// Correct base URL for the project
$baseUrl = '/Career_Coach/public/';

// Remove trailing slash and add exactly one
$baseUrl = rtrim($baseUrl, '/') . '/';

// Check whether the user is authenticated
$isLoggedIn = !empty($_SESSION['user_id']);
?>

<!-- Website Header -->
<header class="site-header">

    <!-- Navigation Bar -->
    <nav class="navbar" aria-label="Main navigation">

        <!-- Website Logo -->
        <a href="<?= htmlspecialchars($baseUrl) ?>index.php"
           class="logo">
            AI Career Coach
        </a>

        <!-- Mobile Menu Button -->
        <button
            class="menu-toggle"
            type="button"
            aria-label="Toggle navigation"
            aria-expanded="false"
            aria-controls="nav-links">
            ☰
        </button>

        <!-- Navigation Links -->
        <ul class="nav-links" id="nav-links">

            <!-- Home -->
            <li>
                <a href="<?= htmlspecialchars($baseUrl) ?>index.php">
                    Home
                </a>
            </li>

            <?php if ($isLoggedIn): ?>

                <!-- Dashboard -->
                <li>
                    <a href="<?= htmlspecialchars($baseUrl) ?>dashboard.php">
                        Dashboard
                    </a>
                </li>

                <!-- Analyze Resume -->
                <li>
                    <a href="<?= htmlspecialchars($baseUrl) ?>analyze.php">
                        Analyze
                    </a>
                </li>

                <!-- Analysis History -->
                <li>
                    <a href="<?= htmlspecialchars($baseUrl) ?>history.php">
                        Analysis History
                    </a>
                </li>

                <!-- Logout -->
                <li>
                    <a href="<?= htmlspecialchars($baseUrl) ?>logout.php">
                        Logout
                    </a>
                </li>

            <?php else: ?>

                <!-- Login -->
                <li>
                    <a href="<?= htmlspecialchars($baseUrl) ?>login.php">
                        Login
                    </a>
                </li>

                <!-- Register -->
                <li>
                    <a href="<?= htmlspecialchars($baseUrl) ?>register.php">
                        Register
                    </a>
                </li>

            <?php endif; ?>

        </ul>

    </nav>

</header>
