<?php
// AI Career Coach - Analysis History

require_once __DIR__ . '/../config/config.php';

// Protect the page from unauthorized access
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';

$userId = (int) $_SESSION['user_id'];

$pageTitle = "Analysis History - AI Career Coach";
$baseUrl = '/Career_Coach/public/';

$analyses = [];
$databaseError = false;

// Retrieve analyses belonging to the logged-in user
try {
    $stmt = $pdo->prepare("
        SELECT id, cv_text, job_text, match_score,
               result_json, created_at
        FROM analyses
        WHERE user_id = :user_id
        ORDER BY created_at DESC, id DESC
    ");

    $stmt->execute([
        'user_id' => $userId
    ]);

    $analyses = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log("History error: " . $e->getMessage());
    $databaseError = true;
}

// Safely display text
function historyEscape($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Determine the match category
function historyCategory(int $score): string
{
    if ($score >= 80) {
        return 'Strong Match';
    }

    if ($score >= 50) {
        return 'Moderate Match';
    }

    return 'Weak Match';
}

// Determine the score styling
function historyScoreClass(int $score): string
{
    if ($score >= 80) {
        return 'strong';
    }

    if ($score >= 50) {
        return 'moderate';
    }

    return 'weak';
}

// Display a saved list of results
function historyList($items): void
{
    if (!is_array($items) || empty($items)) {
        echo '<p>No saved items available.</p>';
        return;
    }

    echo '<ul>';

    foreach ($items as $item) {
        if (is_string($item)) {
            echo '<li>' . historyEscape($item) . '</li>';
        }
    }

    echo '</ul>';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= historyEscape($pageTitle) ?></title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .history-container {
            max-width: 1100px;
            margin: 50px auto;
            padding: 20px;
            box-sizing: border-box;
        }

        .history-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .history-heading h1 {
            color: #142d52;
            margin-bottom: 10px;
        }

        .history-heading p {
            color: #526174;
        }

        .history-button {
            display: inline-block;
            background: #193d70;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
        }

        .history-button:hover {
            background: #10294d;
            color: white;
        }

        .history-summary {
            background: #e8f0fc;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .history-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow-wrap: anywhere;
        }

        .history-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .history-card h2 {
            color: #142d52;
            font-size: 22px;
            margin-bottom: 8px;
        }

        .history-date {
            color: #64748b;
            font-size: 14px;
        }

        .history-score {
            font-size: 30px;
            font-weight: bold;
        }

        .history-score.strong {
            color: #2563eb;
        }

        .history-score.moderate {
            color: #b45309;
        }

        .history-score.weak {
            color: #b42318;
        }

        .history-category {
            font-size: 14px;
            font-weight: bold;
        }

        .history-progress {
            width: 100%;
            height: 12px;
            background: #e2e8f0;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .history-progress-fill {
            height: 100%;
            border-radius: 20px;
        }

        .history-progress-fill.strong {
            background: #2563eb;
        }

        .history-progress-fill.moderate {
            background: #b45309;
        }

        .history-progress-fill.weak {
            background: #b42318;
        }

        .history-details {
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }

        .history-details summary {
            color: #193d70;
            font-weight: bold;
            cursor: pointer;
        }

        .history-result-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .history-result-box {
            padding: 20px;
            border-radius: 8px;
            background: #f1f5f9;
        }

        .history-result-box h3 {
            margin-bottom: 12px;
            color: #142d52;
        }

        .history-result-box.matched {
            background: #e7f5ed;
        }

        .history-result-box.missing {
            background: #fef0ef;
        }

        .history-result-box.matched h3 {
            color: #157347;
        }

        .history-result-box.missing h3 {
            color: #b42318;
        }

        .history-result-box ul {
            padding-left: 20px;
        }

        .history-result-box li {
            margin-bottom: 8px;
        }

        .history-full-width {
            grid-column: 1 / -1;
        }

        .history-saved-text {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            max-height: 350px;
            overflow-y: auto;
            line-height: 1.6;
            font-family: inherit;
            font-size: 14px;
        }

        .history-empty {
            background: white;
            padding: 40px 20px;
            border-radius: 12px;
            text-align: center;
        }

        .history-empty p {
            margin: 15px 0 25px;
        }

        .history-error {
            background: #fef0ef;
            color: #b42318;
            padding: 20px;
            border-radius: 8px;
        }

        .history-back {
            display: inline-block;
            margin-top: 20px;
            color: #193d70;
            font-weight: bold;
        }

        @media (max-width: 600px) {

            .history-container {
                margin: 20px auto;
                padding: 15px;
            }

            .history-card {
                padding: 18px;
            }

            .history-result-grid {
                grid-template-columns: 1fr;
            }

            .history-heading .history-button {
                width: 100%;
                text-align: center;
                box-sizing: border-box;
            }
        }
    </style>

</head>

<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="history-container">

    <section class="history-heading">

        <div>

            <h1>Analysis History</h1>

            <p>
                Review your previous resume analyses
                and saved AI-powered feedback.
            </p>

        </div>

        <a href="analyze.php" class="history-button">
            New Analysis
        </a>

    </section>

    <?php if ($databaseError): ?>

        <div class="history-error" role="alert">

            Unable to load your analysis history.
            Please try again later.

        </div>

    <?php elseif (empty($analyses)): ?>

        <section class="history-empty">

            <h2>No Saved Analyses</h2>

            <p>
                You have not completed any resume analyses yet.
                Start your first analysis to see your results here.
            </p>

            <a href="analyze.php" class="history-button">
                Analyze Resume
            </a>

        </section>

    <?php else: ?>

        <section class="history-summary">

            <strong>Total Saved Analyses:</strong>

            <?= count($analyses) ?>

        </section>

        <?php foreach ($analyses as $analysis): ?>

            <?php
            $score = max(
                0,
                min(100, (int) $analysis['match_score'])
            );

            $category = historyCategory($score);
            $scoreClass = historyScoreClass($score);

            $result = json_decode(
                $analysis['result_json'] ?? '',
                true
            );

            if (!is_array($result)) {
                $result = [];
            }

            $timestamp = strtotime($analysis['created_at']);

            $formattedDate = $timestamp !== false
                ? date('F j, Y - g:i A', $timestamp)
                : $analysis['created_at'];
            ?>

            <article class="history-card">

                <div class="history-card-header">

                    <div>

                        <h2>
                            Resume Analysis #<?= (int) $analysis['id'] ?>
                        </h2>

                        <p class="history-date">

                            <?= historyEscape($formattedDate) ?>

                        </p>

                    </div>

                    <div>

                        <div class="history-score <?= $scoreClass ?>">

                            <?= $score ?>%

                        </div>

                        <div class="history-category">

                            <?= historyEscape($category) ?>

                        </div>

                    </div>

                </div>

                <div class="history-progress"
                     role="progressbar"
                     aria-label="Resume match score"
                     aria-valuemin="0"
                     aria-valuemax="100"
                     aria-valuenow="<?= $score ?>">

                    <div
                        class="history-progress-fill <?= $scoreClass ?>"
                        style="width: <?= $score ?>%;">
                    </div>

                </div>

                <details class="history-details">

                    <summary>View Saved Results</summary>

                    <div class="history-result-grid">

                        <section class="history-result-box matched">

                            <h3>Matched Skills</h3>

                            <?php
                            historyList(
                                $result['matchedSkills'] ?? []
                            );
                            ?>

                        </section>

                        <section class="history-result-box missing">

                            <h3>Missing Skills</h3>

                            <?php
                            historyList(
                                $result['missingSkills'] ?? []
                            );
                            ?>

                        </section>

                        <section class="history-result-box history-full-width">

                            <h3>Resume Improvement Suggestions</h3>

                            <?php
                            historyList(
                                $result['suggestions'] ?? []
                            );
                            ?>

                        </section>

                        <section class="history-result-box history-full-width">

                            <h3>Practice Interview Questions</h3>

                            <?php
                            historyList(
                                $result['interviewQuestions'] ?? []
                            );
                            ?>

                        </section>

                        <section class="history-result-box history-full-width">

                            <h3>Submitted Resume</h3>

                            <div class="history-saved-text"><?= historyEscape($analysis['cv_text']) ?></div>

                        </section>

                        <section class="history-result-box history-full-width">

                            <h3>Submitted Job Description</h3>

                            <div class="history-saved-text"><?= historyEscape($analysis['job_text']) ?></div>

                        </section>

                    </div>

                </details>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

    <a href="dashboard.php" class="history-back">
        &larr; Back to Dashboard
    </a>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script src="assets/js/app.js"></script>

</body>

</html>
