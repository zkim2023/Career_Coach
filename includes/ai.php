<?php

require_once __DIR__ . '/../config/config.php';

// Send a request to the Google Gemini API
function callAI($system, $user)
{
    // Check whether the API key is configured
    if (!defined('GEMINI_API_KEY') || empty(GEMINI_API_KEY)) {
        throw new RuntimeException(
            'The AI API key is not configured.'
        );
    }

    // Check whether PHP cURL is enabled
    if (!function_exists('curl_init')) {
        throw new RuntimeException(
            'PHP cURL is not enabled.'
        );
    }

    // Gemini model and API endpoint
    $model = 'gemini-3.5-flash-lite';

    $url = 'https://generativelanguage.googleapis.com/v1beta/models/'
         . $model . ':generateContent';

    // Prepare the request
    $data = [
        'systemInstruction' => [
            'parts' => [
                ['text' => $system]
            ]
        ],
        'contents' => [
            [
                'role' => 'user',
                'parts' => [
                    ['text' => $user]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.2,
            'maxOutputTokens' => 4096,
            'responseMimeType' => 'application/json'
        ]
    ];

    // Initialize cURL
    $ch = curl_init($url);

    // Configure the API request
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'x-goog-api-key: ' . GEMINI_API_KEY
        ],
        CURLOPT_POSTFIELDS => json_encode(
            $data,
            JSON_THROW_ON_ERROR
        ),
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_CAINFO => 'C:/wamp64/cacert.pem'
    ]);

    // Execute the request
    $response = curl_exec($ch);

    // Get HTTP status and cURL error number
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_errno($ch);
    $curlErrorMessage = curl_error($ch);

    $curlErrorMessage = curl_error($ch);
    curl_close($ch);

    // Handle connection errors
    if ($response === false) {
        if ($curlError === CURLE_OPERATION_TIMEDOUT) {
            throw new RuntimeException(
                'The AI request timed out. Please try again.'
            );
        }

        throw new RuntimeException(
            'Unable to connect to the AI service. Please try again.'
        );
    }

    // Handle authentication errors
    if ($httpCode === 401 || $httpCode === 403) {
        throw new RuntimeException(
            'AI authentication failed. Check your API key and permissions.'
        );
    }

    // Handle rate limits
    if ($httpCode === 429) {
        throw new RuntimeException(
            'AI usage limit reached. Please try again later.'
        );
    }

    // Handle temporary service errors
    if ($httpCode >= 500) {
        throw new RuntimeException(
            'The AI service is temporarily unavailable.'
        );
    }

    // Handle other unsuccessful HTTP responses
    if ($httpCode < 200 || $httpCode >= 300) {
        throw new RuntimeException(
            'AI request failed. HTTP status: ' . $httpCode
        );
    }

    // Decode the API response
    $result = json_decode($response, true);

    if (!is_array($result)) {
        throw new RuntimeException(
            'The AI service returned an invalid response.'
        );
    }

    // Check whether the response completed successfully
    $candidate = $result['candidates'][0] ?? [];

    if (($candidate['finishReason'] ?? '') !== 'STOP') {
        throw new RuntimeException(
            'The AI response was incomplete or blocked.'
        );
    }

    // Extract generated text
    $text = '';

    foreach ($candidate['content']['parts'] ?? [] as $part) {
        if (!empty($part['thought'])) {
            continue;
        }

        $text .= $part['text'] ?? '';
    }

    // Check for an empty AI response
    if (trim($text) === '') {
        throw new RuntimeException(
            'The AI service returned an empty response.'
        );
    }

    // Return the generated JSON text
    return trim($text);
}