<?php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use Smalot\PdfParser\Parser;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Element\TextRun;
use PhpOffice\PhpWord\Element\TextBreak;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

// Return a JSON error response
function uploadError(string $message, int $status = 400): void
{
    http_response_code($status);

    echo json_encode([
        'success' => false,
        'error' => $message
    ]);

    exit;
}

// Extract text from Word document elements
// Preserve paragraph breaks and inline text formatting
function extractWordText($element): string
{
    $parts = [];

    // Preserve explicit line breaks
    if ($element instanceof TextBreak) {
        return "\n";
    }

    // Preserve text within the same paragraph
    if ($element instanceof TextRun) {

        foreach ($element->getElements() as $child) {
            $parts[] = extractWordText($child);
        }

        return implode('', $parts);
    }

    // Extract table rows
    if (method_exists($element, 'getRows')) {

        foreach ($element->getRows() as $row) {
            $parts[] = extractWordText($row);
        }

        return implode("\n", $parts);
    }

    // Extract table cells
    if (method_exists($element, 'getCells')) {

        foreach ($element->getCells() as $cell) {
            $parts[] = extractWordText($cell);
        }

        return implode(' | ', $parts);
    }

    // Extract sections and other containers
    if (method_exists($element, 'getElements')) {

        foreach ($element->getElements() as $child) {
            $parts[] = extractWordText($child);
        }

        return implode("\n", $parts);
    }

    // Extract individual text elements
    if (method_exists($element, 'getText')) {

        $text = $element->getText();

        if (is_string($text)) {
            return $text;
        }
    }

    return '';
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    uploadError('Only POST requests are allowed.', 405);
}

// Require authentication
if (empty($_SESSION['user_id'])) {
    uploadError('Please log in before uploading a resume.', 401);
}

// Validate CSRF token before processing the request
require_once __DIR__ . '/../../includes/csrf.php';
requireCsrfToken();

// Release session lock before calling Gemini
session_write_close();

// Check that a file was uploaded
if (!isset($_FILES['resume'])) {
    uploadError('Please select a resume file.');
}

$file = $_FILES['resume'];

// Validate the upload
if ($file['error'] !== UPLOAD_ERR_OK) {
    uploadError('The file could not be uploaded.');
}

if (!is_uploaded_file($file['tmp_name'])) {
    uploadError('Invalid file upload.');
}

// Maximum file size: 5 MB
$maxSize = 5 * 1024 * 1024;

if ($file['size'] <= 0 || $file['size'] > $maxSize) {
    uploadError('Resume files must be between 1 byte and 5 MB.');
}

// Determine the file extension
$extension = strtolower(
    pathinfo($file['name'], PATHINFO_EXTENSION)
);

// Allowed file types
$allowedTypes = [
    'pdf' => [
        'application/pdf'
    ],
    'docx' => [
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/zip'
    ],
    'txt' => [
        'text/plain'
    ]
];

if (!isset($allowedTypes[$extension])) {
    uploadError('Only PDF, DOCX and TXT files are supported.', 415);
}

// Validate the actual MIME type
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($file['tmp_name']);

if (!in_array($mimeType, $allowedTypes[$extension], true)) {
    uploadError(
        'The file contents do not match the selected file type.',
        415
    );
}

try {
    $text = '';

    switch ($extension) {

        // Extract text from a PDF
        case 'pdf':

            $parser = new Parser();
            $pdf = $parser->parseFile($file['tmp_name']);
            $text = $pdf->getText();

            break;

        // Extract text from a Word document
        case 'docx':

            // Validate the DOCX archive before parsing
            $zip = new ZipArchive();

            if ($zip->open($file['tmp_name']) !== true) {
                uploadError('Invalid Word document.');
            }

            $totalSize = 0;

            $validDocument =
                $zip->locateName('word/document.xml') !== false &&
                $zip->locateName('[Content_Types].xml') !== false;

            for ($n = 0; $n < $zip->numFiles; $n++) {

                $entry = $zip->statIndex($n);

                if ($entry === false) {
                    $zip->close();
                    uploadError('Invalid Word document.');
                }

                $totalSize += $entry['size'];

                if ($totalSize > 20 * 1024 * 1024) {
                    $zip->close();
                    uploadError('The Word document is too complex.');
                }
            }

            $zip->close();

            if (!$validDocument) {
                uploadError('Invalid Word document.');
            }

            // Load the Word document
            $document = IOFactory::load(
                $file['tmp_name'],
                'Word2007'
            );

            $sections = [];

            // Extract each section with paragraph breaks
            foreach ($document->getSections() as $section) {

                $sectionText = extractWordText($section);

                if (trim($sectionText) !== '') {
                    $sections[] = $sectionText;
                }
            }

            // Separate document sections
            $text = implode("\n\n", $sections);

            break;

        // Read a plain text file
        case 'txt':

            $text = file_get_contents($file['tmp_name']);

            if ($text === false) {
                uploadError('Unable to read the text file.');
            }

            break;
    }

    // Ensure the extracted text is valid UTF-8
    if (!mb_check_encoding($text, 'UTF-8')) {
        uploadError('The resume contains unsupported text encoding.');
    }

    // Decode encoded characters from Word documents
    if ($extension === 'docx') {

        $text = html_entity_decode(
            $text,
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );
    }

    // Remove unwanted invisible formatting characters
    $text = preg_replace(
        '/[\x{200B}\x{FEFF}]/u',
        '',
        $text
    );

    // Normalize non-breaking spaces
    $text = str_replace("\u{00A0}", ' ', $text);

    // Normalize line endings
    $text = str_replace(["\r\n", "\r"], "\n", $text);

    // Remove unwanted control characters
    $text = preg_replace(
        '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u',
        '',
        $text
    );

    // Clean up repeated horizontal whitespace
    $text = preg_replace('/[ \t]+/u', ' ', $text);

    // Remove unnecessary spaces around line breaks
    if ($extension === 'docx') {

        $text = preg_replace(
            '/[ \t]*\n[ \t]*/u',
            "\n",
            $text
        );
    }

    // Preserve paragraphs while removing excessive blank lines
    $text = preg_replace('/\n{3,}/u', "\n\n", $text);

    // Remove leading and trailing whitespace
    $text = trim($text);

    // Reject documents without readable text
    if ($text === '') {

        uploadError(
            'No readable text was found. Please upload a text-based document or paste your resume manually.',
            422
        );
    }

    // Match the existing AI analysis input limit
    if (strlen($text) > 100000) {
        uploadError('The extracted resume text is too long.', 422);
    }

    // Return extracted resume text
    echo json_encode([
        'success' => true,
        'filename' => basename($file['name']),
        'fileType' => strtoupper($extension),
        'text' => $text,
        'characterCount' => mb_strlen($text, 'UTF-8')
    ], JSON_INVALID_UTF8_SUBSTITUTE);

} catch (Throwable $e) {

    // Keep technical errors on the server
    error_log(
        'Resume extraction failed: ' . $e->getMessage()
    );

    uploadError(
        'Unable to extract resume text. Please try another file or paste your resume manually.',
        422
    );
}
