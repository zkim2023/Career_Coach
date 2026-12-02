<?php
// AI Career Coach - Reusable Database Functions

// Load database connection
require_once __DIR__ . '/../config/db.php';

/**
 * Save a resume analysis to MySQL.
 */
function saveAnalysis(
    int $userId,
    string $cvText,
    string $jobText,
    int $matchScore,
    array $result
): int {
    global $pdo;

    // Convert analysis results to JSON
    $resultJson = json_encode(
        $result,
        JSON_THROW_ON_ERROR
    );

    // Prepare SQL insert statement
    $stmt = $pdo->prepare(
        "INSERT INTO analyses
         (user_id, cv_text, job_text, match_score, result_json)
         VALUES (?, ?, ?, ?, ?)"
    );

    // Save the analysis
    $stmt->execute([
        $userId,
        $cvText,
        $jobText,
        $matchScore,
        $resultJson
    ]);

    // Return the saved analysis ID
    return (int) $pdo->lastInsertId();
}

/**
 * Record API usage in MySQL.
 */
function logUsage(
    int $userId,
    string $endpoint,
    string $status
): void {
    global $pdo;

    // Prepare SQL statement
    $stmt = $pdo->prepare(
        "INSERT INTO usage_logs
         (user_id, endpoint, status)
         VALUES (?, ?, ?)"
    );

    // Save usage record
    $stmt->execute([
        $userId,
        $endpoint,
        $status
    ]);
}

/**
 * Count today's AI analysis attempts.
 */
function countTodayCalls(int $userId): int
{
    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM usage_logs
         WHERE user_id = ?
         AND endpoint = '/api/analyze.php'
         AND status = 'attempt'
         AND created_at >= CURRENT_DATE()
         AND created_at < CURRENT_DATE() + INTERVAL 1 DAY"
    );

    $stmt->execute([$userId]);

    return (int) $stmt->fetchColumn();
}

/**
 * Safely reserve an AI request within the daily limit.
 */
function reserveAICall(
    int $userId,
    int $dailyLimit
): bool {
    global $pdo;

    // Create a unique lock name for each user
    $lockName = 'career_coach_ai_' . $userId;

    // Acquire a MySQL named lock
    $stmt = $pdo->prepare(
        "SELECT GET_LOCK(?, 5)"
    );

    $stmt->execute([$lockName]);

    $lockAcquired = (int) $stmt->fetchColumn();

    // Check whether the lock was acquired
    if ($lockAcquired !== 1) {
        throw new RuntimeException(
            'Unable to reserve AI usage. Please try again.'
        );
    }

    try {

        // Check the daily usage limit
        if (countTodayCalls($userId) >= $dailyLimit) {
            return false;
        }

        // Reserve the request before releasing the lock
        logUsage(
            $userId,
            '/api/analyze.php',
            'attempt'
        );

        return true;

    } finally {

        // Always release the lock
        $stmt = $pdo->prepare(
            "SELECT RELEASE_LOCK(?)"
        );

        $stmt->execute([$lockName]);
    }
}