<?php

require_once __DIR__ . '/../../config/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

// Return a JSON error response
function importError(string $message, int $status = 400): void
{
    http_response_code($status);

    echo json_encode([
        'success' => false,
        'error' => $message
    ]);

    exit;
}

// Check whether an IPv4 address is publicly routable
function isPublicIP(string $ip): bool
{
    return filter_var(
        $ip,
        FILTER_VALIDATE_IP,
        FILTER_FLAG_IPV4 | FILTER_FLAG_GLOBAL_RANGE
    ) !== false;
}

// Convert HTML into readable plain text
function cleanJobText(string $html): string
{
    // Remove unwanted HTML elements
    $html = preg_replace(
        '~<(script|style|noscript|iframe)\b[^>]*>.*?</\1>~is',
        '',
        $html
    );

    // Preserve HTML paragraph and section breaks
    $html = preg_replace(
        '~</?(?:p|div|ul|ol|h[1-6]|section|tr)\b[^>]*>~i',
        "\n",
        $html
    );

    // Preserve explicit HTML line breaks
    $html = preg_replace(
        '~<br\b[^>]*>~i',
        "\n",
        $html
    );

    // Preserve list items as readable bullet points
    $html = preg_replace(
        '~<li\b[^>]*>~i',
        "\n- ",
        $html
    );

    $html = preg_replace(
        '~</li\s*>~i',
        "\n",
        $html
    );

    // Remove remaining HTML tags
    $text = strip_tags($html);

    // Decode HTML entities
    $text = html_entity_decode(
        $text,
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );

    // Convert literal escaped line breaks into real line breaks
    $text = str_replace(
        ['\r\n', '\n', '\r'],
        "\n",
        $text
    );

    // Convert literal escaped tabs into spaces
    $text = str_replace('\t', ' ', $text);

    // Normalize actual line endings
    $text = str_replace(
        ["\r\n", "\r"],
        "\n",
        $text
    );

    // Normalize Unicode line separators
    $text = str_replace(
        ["\u{2028}", "\u{2029}"],
        "\n",
        $text
    );

    // Normalize non-breaking spaces
    $text = str_replace(
        ["\u{00A0}", "\u{202F}"],
        ' ',
        $text
    );

    // Remove unwanted invisible characters
    $text = preg_replace(
        '/[\x{200B}\x{FEFF}]/u',
        '',
        $text
    );

    // Remove unwanted control characters
    $text = preg_replace(
        '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u',
        '',
        $text
    );

    // Collapse repeated horizontal whitespace
    $text = preg_replace(
        '/[ \t]+/u',
        ' ',
        $text
    );

    // Remove spaces surrounding line breaks
    $text = preg_replace(
        '/[ \t]*\n[ \t]*/u',
        "\n",
        $text
    );

    // Remove excessive blank lines
    // Preserve a maximum of one blank line between paragraphs
    $text = preg_replace(
        '/\n{3,}/u',
        "\n\n",
        $text
    );

    // Remove duplicate bullet markers
    $text = preg_replace(
        '/^-\s*[-•]\s*/mu',
        '- ',
        $text
    );

    // Remove leading and trailing whitespace
    return trim($text);
}

// Search structured JSON for a JobPosting
function findJobPosting($data): ?array
{
    if (!is_array($data)) {
        return null;
    }

    $types = (array) ($data['@type'] ?? []);

    if (
        in_array('JobPosting', $types, true) ||
        in_array('https://schema.org/JobPosting', $types, true)
    ) {
        if (
            isset($data['description']) &&
            is_string($data['description'])
        ) {
            return $data;
        }
    }

    foreach ($data as $value) {

        if (is_array($value)) {

            $result = findJobPosting($value);

            if ($result !== null) {
                return $result;
            }
        }
    }

    return null;
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    importError('Only POST requests are allowed.', 405);
}

// Require authentication
if (empty($_SESSION['user_id'])) {
    importError(
        'Please log in before importing a job description.',
        401
    );
}

// Require JSON requests
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';

if (
    strtolower(trim(explode(';', $contentType)[0]))
    !== 'application/json'
) {
    importError('A JSON request is required.', 415);
}

// Limit request size
$rawInput = file_get_contents(
    'php://input',
    false,
    null,
    0,
    8193
);

if ($rawInput === false || strlen($rawInput) > 8192) {
    importError('Invalid request size.', 413);
}

$input = json_decode($rawInput, true);

if (
    !is_array($input) ||
    !isset($input['url']) ||
    !is_string($input['url'])
) {
    importError('Please enter a valid job posting URL.');
}

$url = trim($input['url']);

// Validate URL length and format
if (
    strlen($url) > 2048 ||
    !filter_var($url, FILTER_VALIDATE_URL) ||
    preg_match('/[\x00-\x20\x7F]/', $url) ||
    str_contains($url, '\\')
) {
    importError('Please enter a valid website URL.');
}

$parts = parse_url($url);

if ($parts === false) {
    importError('Invalid website URL.');
}

// Only allow HTTPS websites
if (strtolower($parts['scheme'] ?? '') !== 'https') {
    importError('Only HTTPS job posting links are supported.');
}

// Reject credentials and non-standard ports
if (
    isset($parts['user']) ||
    isset($parts['pass']) ||
    (isset($parts['port']) && $parts['port'] !== 443)
) {
    importError('This URL is not allowed.');
}

$host = strtolower($parts['host'] ?? '');

// Require a normal public domain name
if (
    !preg_match(
        '/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/D',
        $host
    )
) {
    importError('A public website domain is required.');
}

// Block local and internal hostnames
if (
    $host === 'localhost' ||
    preg_match(
        '/\.(localhost|local|internal|lan|home|test|invalid)$/i',
        $host
    )
) {
    importError('Private network URLs are not allowed.');
}

// Limit repeated imports per login session
$now = time();

$attempts = $_SESSION['job_import_attempts'] ?? [];

$attempts = array_values(array_filter(
    $attempts,
    fn($time) => $time > $now - 60
));

if (count($attempts) >= 5) {
    importError(
        'Too many import requests. Please try again in a minute.',
        429
    );
}

$attempts[] = $now;

$_SESSION['job_import_attempts'] = $attempts;

// Validate CSRF token before processing the request
require_once __DIR__ . '/../../includes/csrf.php';
requireCsrfToken();

// Release session lock before calling Gemini
session_write_close();

try {

    // Resolve the hostname before connecting
    $addresses = gethostbynamel($host);

    if (!$addresses) {
        importError('Unable to locate the website.', 422);
    }

    // Reject any non-public IPv4 address
    foreach ($addresses as $ip) {

        if (!isPublicIP($ip)) {
            importError('Private network URLs are not allowed.');
        }
    }

    $selectedIP = $addresses[0];

    // Reconstruct the validated HTTPS URL
    $safeUrl = 'https://' . $host;

    $safeUrl .= $parts['path'] ?? '/';

    if (isset($parts['query'])) {
        $safeUrl .= '?' . $parts['query'];
    }

    // Maximum downloaded response: 2 MB
    $maxBytes = 2 * 1024 * 1024;

    $html = '';
    $tooLarge = false;

    $ch = curl_init($safeUrl);

    curl_setopt_array($ch, [

        CURLOPT_RETURNTRANSFER => false,

        // Do not follow redirects automatically
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_MAXREDIRS => 0,

        // Restrict network protocol
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,

        // Pin the connection to the validated IP
        CURLOPT_RESOLVE => [
            $host . ':443:' . $selectedIP
        ],

        // Do not use an environment-configured proxy
        CURLOPT_PROXY => '',

        // Connection limits
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 15,

        // Verify HTTPS certificates
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_CAINFO => 'C:/wamp64/cacert.pem',

        CURLOPT_USERAGENT =>
            'CareerCoachJobImporter/1.0',

        CURLOPT_HTTPHEADER => [
            'Accept: text/html, application/xhtml+xml'
        ],

        // Stop downloading oversized pages
        CURLOPT_WRITEFUNCTION =>
            function ($handle, $chunk) use (
                &$html,
                &$tooLarge,
                $maxBytes
            ) {
                if (
                    strlen($html) + strlen($chunk)
                    > $maxBytes
                ) {
                    $tooLarge = true;
                    return 0;
                }

                $html .= $chunk;

                return strlen($chunk);
            }
    ]);

    $response = curl_exec($ch);

    $httpCode = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    $responseType = curl_getinfo(
        $ch,
        CURLINFO_CONTENT_TYPE
    );

    curl_close($ch);

    if ($tooLarge) {
        importError(
            'The website response is too large.',
            422
        );
    }

    if ($response === false) {
        importError(
            'Unable to connect to the job website. Please paste the description manually.',
            502
        );
    }

    if ($httpCode >= 300 && $httpCode < 400) {
        importError(
            'This link redirects to another page. Please use the final job posting URL.',
            422
        );
    }

    if ($httpCode === 401 || $httpCode === 403) {
        importError(
            'This website restricts automated access. Please paste the job description manually.',
            422
        );
    }

    if ($httpCode !== 200) {
        importError(
            'The job posting could not be retrieved.',
            422
        );
    }

    // Only accept HTML responses
    $mediaType = strtolower(trim(explode(
        ';',
        (string) $responseType
    )[0]));

    if (!in_array($mediaType, [
        'text/html',
        'application/xhtml+xml'
    ], true)) {
        importError(
            'The URL does not contain an HTML webpage.',
            415
        );
    }

    if (!mb_check_encoding($html, 'UTF-8')) {
        importError(
            'The website uses an unsupported text encoding.',
            422
        );
    }

    // Parse the downloaded HTML
    $dom = new DOMDocument();

    $previousSetting = libxml_use_internal_errors(true);

    $loaded = $dom->loadHTML(
        '<?xml encoding="UTF-8">' . $html,
        LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
    );

    libxml_clear_errors();

    libxml_use_internal_errors($previousSetting);

    if (!$loaded) {
        importError('Unable to read the job webpage.', 422);
    }

    $xpath = new DOMXPath($dom);

    $jobTitle = '';
    $jobText = '';
    $method = '';

    // Prefer structured JobPosting information
    $scripts = $xpath->query(
        '//script[@type="application/ld+json"]'
    );

    foreach ($scripts as $script) {

        $structuredData = json_decode(
            $script->textContent,
            true,
            64
        );

        $job = findJobPosting($structuredData);

        if ($job !== null) {

            $jobTitle = is_string($job['title'] ?? null)
                ? cleanJobText($job['title'])
                : '';

            $jobText = cleanJobText($job['description']);

            $method = 'structured_data';

            if ($jobText !== '') {
                break;
            }
        }
    }

    // Fallback: look for job description containers
    if ($jobText === '') {

        $selectors = [
            '//*[@id="job-description"]',
            '//*[@id="jobDescriptionText"]',
            '//*[@itemprop="description"]',
            '//*[contains(@class, "job-description")]',
            '//*[contains(@class, "jobDescription")]'
        ];

        foreach ($selectors as $selector) {

            $nodes = $xpath->query($selector);

            foreach ($nodes as $node) {

                $candidate = cleanJobText(
                    $dom->saveHTML($node)
                );

                if (mb_strlen($candidate, 'UTF-8') >= 100) {

                    $jobText = $candidate;
                    $method = 'html_extraction';

                    break 2;
                }
            }
        }
    }

    // Reject missing or incomplete descriptions
    if (mb_strlen($jobText, 'UTF-8') < 100) {
        importError(
            'No complete job description was found. Please paste it manually.',
            422
        );
    }

    // Add the job title above the description
    if ($jobTitle !== '') {
        $jobText = $jobTitle . "\n\n" . $jobText;
    }

    // Final whitespace cleanup
    $jobText = preg_replace(
        '/[ \t]*\n[ \t]*/u',
        "\n",
        $jobText
    );

    $jobText = preg_replace(
        '/\n{3,}/u',
        "\n\n",
        $jobText
    );

    $jobText = trim($jobText);

    // Match the existing analysis input limit
    if (strlen($jobText) > 100000) {
        importError(
            'The imported job description is too long.',
            422
        );
    }

    // Return the extracted description
    echo json_encode([
        'success' => true,
        'url' => $safeUrl,
        'title' => $jobTitle,
        'text' => $jobText,
        'extractionMethod' => $method,
        'characterCount' => mb_strlen($jobText, 'UTF-8')
    ], JSON_INVALID_UTF8_SUBSTITUTE);

} catch (Throwable $e) {

    error_log(
        'Job description import failed: ' .
        get_class($e)
    );

    importError(
        'Unable to import the job description. Please paste it manually.',
        500
    );
}
