<?php
// Shared header for AI Career Coach & CV Reviewer

// Correct base URL for the project
$baseUrl = '/Career_Coach/public/';

// Remove trailing slash and add exactly one
$baseUrl = rtrim($baseUrl, '/') . '/';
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

            <!-- Analyze Resume -->
            <li>
                <a href="<?= htmlspecialchars($baseUrl) ?>analyze.php">
                    Analyze
                </a>
            </li>

        </ul>

    </nav>

</header>
