<?php
// Homepage for AI Career Coach & CV Reviewer
$pageTitle = "Home - AI Career Coach";

// Base URL for navigation links
$baseUrl = '/career-coach/public/';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?php echo $pageTitle; ?></title>

    <!-- Main CSS file -->
    <link rel="stylesheet"
          href="assets/css/style.css">
</head>

<body>

    <!-- Include the shared navigation -->
    <?php include __DIR__ . '/../includes/header.php'; ?>

    <main>

        <!-- Hero Section -->
        <section class="hero">

            <div class="container">

                <h1>Welcome to AI Career Coach</h1>

                <p>
                    Improve your resume, discover your
                    strengths, and prepare for your
                    future career with AI-powered feedback.
                </p>

                <a href="api/analyze.php"
                   class="btn-primary">
                    Get Started
                </a>

            </div>

        </section>

        <!-- How It Works Section -->
        <section class="how-it-works">

            <div class="container">

                <h2>How It Works</h2>

                <div class="steps-container">

                    <div class="step-card">
                        <h3>Step 1: Paste Your CV</h3>
                        <p>
                            Enter your resume information
                            into the CV text area.
                        </p>
                    </div>

                    <div class="step-card">
                        <h3>Step 2: Paste Job Description</h3>
                        <p>
                            Copy and paste the job
                            description you want to apply for.
                        </p>
                    </div>

                    <div class="step-card">
                        <h3>Step 3: Get Feedback</h3>
                        <p>
                            View your match score,
                            missing skills, resume
                            suggestions, and interview
                            questions.
                        </p>
                    </div>

                </div>

            </div>

        </section>

    </main>

    <!-- Include the shared footer -->
    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <!-- Main JavaScript file -->
    <script src="assets/js/app.js" defer></script>

</body>
</html>
