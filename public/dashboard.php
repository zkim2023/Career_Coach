<?php
// AI Career Coach - User Dashboard

// Start the PHP session
require_once __DIR__ . '/../config/config.php';

// Check whether the user is logged in
if (!isset($_SESSION["user_id"])) {

    // Redirect guests to the login page
    header("Location: login.php");
    exit;
}

// Get the logged-in user's information
$userId = $_SESSION["user_id"];
$fullName = $_SESSION["full_name"] ?? "Student";
$email = $_SESSION["email"] ?? "";

$pageTitle = "Dashboard - AI Career Coach";
$baseUrl = '/Career_Coach/public/';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .dashboard-container {
            max-width: 1100px;
            margin: 50px auto;
            padding: 20px;
        }

        .dashboard-welcome {
            margin-bottom: 30px;
        }

        .dashboard-welcome h1 {
            color: #142d52;
            margin-bottom: 10px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .dashboard-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .dashboard-card h2 {
            color: #142d52;
            font-size: 22px;
            margin-bottom: 12px;
        }

        .dashboard-card p {
            margin-bottom: 20px;
        }

        .dashboard-card a {
            display: inline-block;
            background: #193d70;
            color: white;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
        }

        .dashboard-card a:hover {
            background: #10294d;
        }

        .dashboard-user {
            background: #e8f0fc;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .logout-link {
            display: inline-block;
            margin-top: 30px;
            color: #b42318;
            font-weight: bold;
        }
    </style>
</head>

<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="dashboard-container">

    <section class="dashboard-welcome">

        <h1>
            Welcome,
            <?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>!
        </h1>

        <p>
            You are successfully logged in to your
            AI Career Coach account.
        </p>

    </section>

    <section class="dashboard-user">

        <h2>Your Account Information</h2>

        <p>
            <strong>Name:</strong>
            <?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>
        </p>

    </section>

    <section class="dashboard-grid">

        <div class="dashboard-card">

            <h2>Resume Analysis</h2>

            <p>
                Analyze your resume and compare it
                against a job description.
            </p>

            <a href="analyze.php">
                Analyze Resume
            </a>

        </div>

        <div class="dashboard-card">

            <h2>Analysis History</h2>

            <p>
                View your previous resume analyses
                and saved results.
            </p>

            <a href="history.php">
                View History
            </a>

        </div>

        <div class="dashboard-card">

            <h2>Career Coaching</h2>

            <p>
                Prepare for interviews and improve
                your career readiness.
            </p>

            <a href="analyze.php">
                Get Started
            </a>

        </div>

    </section>

    <a href="logout.php" class="logout-link">
        Logout
    </a>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script src="assets/js/app.js"></script>

</body>
</html>
