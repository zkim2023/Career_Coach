<?php
// AI Career Coach - Resume Analyzer Page

require_once __DIR__ . '/../includes/auth_check.php';

$pageTitle = "Analyze Resume - AI Career Coach";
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
    
    <!-- CSRF token for secure API requests -->
    <meta name="csrf-token"
      content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

    </head>

<body>

<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="analyze-page">

    <div class="container">

        <section class="analyze-section">

            <h1>AI Resume Analyzer</h1>

            <p>
                Upload or paste your resume and import or paste
                a job description to receive AI-powered feedback
                on your skills, experience, and job compatibility.
            </p>

            <p class="privacy-notice">
                Your resume and job description will be sent to Google Gemini for AI analysis and saved to your account. This application uses the free Gemini API tier, which may use submitted content to improve Google's products and services. Only submit fictional or anonymized resumes and job descriptions. Do not include personal, sensitive, or confidential information.
            </p>

            <!-- Resume Analysis Form -->
            <form id="analyzeForm" novalidate>

                <div class="analyze-inputs">

                    <!-- Resume Input -->
                    <div class="form-group">

                        <label for="cvText">
                            Your CV / Resume
                        </label>

                        <!-- Resume Input Options -->
                        <div class="input-method-tabs"
                             role="group"
                             aria-label="Resume input method">

                            <button type="button"
                                    id="pasteResumeTab"
                                    class="input-method-tab active"
                                    aria-pressed="true"
                                    aria-controls="resumeUploadPanel">
                                Paste Resume
                            </button>

                            <button type="button"
                                    id="uploadResumeTab"
                                    class="input-method-tab"
                                    aria-pressed="false"
                                    aria-controls="resumeUploadPanel">
                                Upload Resume
                            </button>

                        </div>

                        <!-- Resume Upload Panel -->
                        <div id="resumeUploadPanel"
                             class="input-method-panel"
                             hidden>

                            <div id="resumeDropZone"
                                 class="resume-drop-zone">

                                <span class="upload-icon"
                                      aria-hidden="true">
                                    &#128196;
                                </span>

                                <h3>Upload Your Resume</h3>

                                <p>
                                    Drag and drop your resume
                                    or choose a file below.
                                </p>

                                <input type="file"
                                       id="resumeFile"
                                       name="resumeFile"
                                       accept=".pdf,.docx,.txt"
                                       aria-label="Choose resume file"
                                       aria-describedby="resumeFileHelp">

                                <p id="resumeFileHelp"
                                   class="input-help">
                                    PDF, DOCX or TXT.
                                    Maximum file size: 5 MB.
                                </p>

                                <p id="resumeFileName"
                                   class="selected-file-name"
                                   aria-live="polite"></p>

                                <button type="button"
                                        id="uploadResumeButton"
                                        class="btn-primary">
                                    Extract Resume Text
                                </button>

                            </div>

                            <!-- Upload Status -->
                            <p id="resumeUploadStatus"
                               class="import-status"
                               role="status"
                               aria-live="polite"></p>

                            <p class="input-help">
                                Review and edit the extracted
                                resume text below before analyzing.
                            </p>

                        </div>

                        <!-- Resume Text Area -->
                        <textarea
                            id="cvText"
                            name="cvText"
                            rows="12"
                            placeholder="Paste your resume here..."
                            aria-describedby="cvCounter cvError"
                            required
                        ></textarea>

                        <p class="char-counter" id="cvCounter">
                            Characters:
                            <span id="cvCount">0</span>
                        </p>

                        <small class="error-message"
                               id="cvError"
                               aria-live="polite"></small>

                    </div>

                    <!-- Job Description Input -->
                    <div class="form-group">

                        <label for="jobText">
                            Job Description
                        </label>

                        <!-- Job Input Options -->
                        <div class="input-method-tabs"
                             role="group"
                             aria-label="Job description input method">

                            <button type="button"
                                    id="pasteJobTab"
                                    class="input-method-tab active"
                                    aria-pressed="true"
                                    aria-controls="jobLinkPanel">
                                Paste Description
                            </button>

                            <button type="button"
                                    id="importJobTab"
                                    class="input-method-tab"
                                    aria-pressed="false"
                                    aria-controls="jobLinkPanel">
                                Import Job Link
                            </button>

                        </div>

                        <!-- Job Link Import Panel -->
                        <div id="jobLinkPanel"
                             class="input-method-panel"
                             hidden>

                            <label for="jobUrl">
                                Job Posting URL
                            </label>

                            <div class="job-link-input">

                                <input type="url"
                                       id="jobUrl"
                                       name="jobUrl"
                                       placeholder="https://company.com/careers/job"
                                       autocomplete="off"
                                       maxlength="2048"
                                       aria-describedby="jobLinkHelp">

                                <button type="button"
                                        id="importJobButton"
                                        class="btn-primary">
                                    Import
                                </button>

                            </div>

                            <p id="jobLinkHelp"
                               class="input-help">
                                Enter a direct public HTTPS
                                job posting link.
                            </p>

                            <!-- Import Status -->
                            <p id="jobImportStatus"
                               class="import-status"
                               role="status"
                               aria-live="polite"></p>

                            <p class="input-help">
                                Some websites restrict automated
                                access. If importing fails, paste
                                the job description manually.
                            </p>

                            <p class="input-help">
                                Review and edit the imported
                                description below before analyzing.
                            </p>

                        </div>

                        <!-- Job Description Text Area -->
                        <textarea
                            id="jobText"
                            name="jobText"
                            rows="12"
                            placeholder="Paste the job description here..."
                            aria-describedby="jobCounter jobError"
                            required
                        ></textarea>

                        <p class="char-counter" id="jobCounter">
                            Characters:
                            <span id="jobCount">0</span>
                        </p>

                        <small class="error-message"
                               id="jobError"
                               aria-live="polite"></small>

                    </div>

                </div>

                <!-- Analyze Button -->
                <button type="submit"
                        class="btn-primary"
                        id="analyzeButton">
                    Analyze Resume
                </button>

            </form>

            <!-- Loading Spinner -->
            <div id="loadingSpinner"
                 class="loading-container"
                 role="status"
                 aria-live="polite"
                 hidden>

                <div class="spinner"
                     aria-hidden="true"></div>

                <p>Analyzing your resume with AI...</p>

            </div>

            <!-- Dismissible Alert -->
            <div id="analyzeAlert"
                 class="alert"
                 role="alert"
                 hidden>

                <span id="alertMessage"></span>

                <button type="button"
                        id="dismissAlert"
                        aria-label="Dismiss alert">
                    &times;
                </button>

            </div>

            <!-- Results Section -->
            <section id="resultsSection"
                     class="results-section"
                     aria-labelledby="resultsHeading"
                     hidden>

                <h2 id="resultsHeading">
                    Your Analysis Results
                </h2>

                <!-- Match Score -->
                <div class="result-card score-card">

                    <h3>Resume Match Score</h3>

                    <div class="score-summary">

                        <strong id="matchScore">
                            0%
                        </strong>

                        <span id="scoreCategory"
                              class="score-category">
                            Not Analyzed
                        </span>

                    </div>

                    <div class="progress-bar">

                        <div id="scoreProgress"
                             class="progress-fill"
                             role="progressbar"
                             aria-label="Resume match score"
                             aria-valuemin="0"
                             aria-valuemax="100"
                             aria-valuenow="0">
                        </div>

                    </div>

                    <p class="score-description">
                        Your overall match score considers
                        required skills, relevant experience,
                        education, and qualifications.
                    </p>

                </div>

                <!-- Skill Statistics -->
                <div class="result-card">

                    <h3>Skill Statistics</h3>

                    <div class="skill-statistics">

                        <!-- Matched Skill Statistics -->
                        <div class="skill-stat matched-stat">

                            <h4>Matched Skills</h4>

                            <strong id="matchedCount"
                                    class="stat-number">
                                0
                            </strong>

                            <p>
                                <span id="matchedPercent">
                                    0%
                                </span>

                                of identified skills
                            </p>

                        </div>

                        <!-- Missing Skill Statistics -->
                        <div class="skill-stat missing-stat">

                            <h4>Missing Skills</h4>

                            <strong id="missingCount"
                                    class="stat-number">
                                0
                            </strong>

                            <p>
                                <span id="missingPercent">
                                    0%
                                </span>

                                of identified skills
                            </p>

                        </div>

                    </div>

                </div>

                <!-- Matched and Missing Skills -->
                <div class="skills-container">

                    <!-- Matched Skills -->
                    <div class="result-card matched-skills">

                        <h3>Matched Skills</h3>

                        <p class="result-description">
                            Skills identified in your resume
                            that match the job requirements.
                        </p>

                        <ul id="matchedSkillsList"></ul>

                    </div>

                    <!-- Missing Skills -->
                    <div class="result-card missing-skills">

                        <h3>Missing Skills</h3>

                        <p class="result-description">
                            Skills required by the job that
                            are missing or insufficiently
                            demonstrated in your resume.
                        </p>

                        <ul id="missingSkillsList"></ul>

                    </div>

                </div>

                <!-- Job Description Keyword Highlighting -->
                <div class="result-card">

                    <h3>Job Description Keyword Analysis</h3>

                    <p class="result-description">
                        Review which identified skills appear
                        in the submitted job description.
                    </p>

                    <!-- Highlight Legend -->
                    <div class="keyword-legend">

                        <span class="legend-item">

                            <mark class="keyword-matched">
                                Matched Skill
                            </mark>

                        </span>

                        <span class="legend-item">

                            <mark class="keyword-missing">
                                Missing Skill
                            </mark>

                        </span>

                    </div>

                    <div id="highlightedJob"
                         class="highlighted-job"
                         aria-label="Highlighted job description">
                    </div>

                </div>

                <!-- Resume Improvement Suggestions -->
                <div class="result-card">

                    <h3>CV Improvement Suggestions</h3>

                    <p class="result-description">
                        Explore personalized recommendations
                        for improving your resume.
                    </p>

                    <div class="suggestion-controls">

                        <!-- Search Suggestions -->
                        <div class="form-group">

                            <label for="suggestionFilter">
                                Search Suggestions
                            </label>

                            <input
                                type="search"
                                id="suggestionFilter"
                                placeholder="Search suggestions..."
                            >

                        </div>

                        <!-- Sort Suggestions -->
                        <div class="form-group">

                            <label for="suggestionSort">
                                Sort Suggestions
                            </label>

                            <select id="suggestionSort">

                                <option value="original">
                                    Original Order
                                </option>

                                <option value="az">
                                    Alphabetical (A-Z)
                                </option>

                                <option value="za">
                                    Alphabetical (Z-A)
                                </option>

                            </select>

                        </div>

                    </div>

                    <ul id="suggestionsList"></ul>

                </div>

                <!-- Interview Questions -->
                <div class="result-card">

                    <h3>Practice Interview Questions</h3>

                    <p class="result-description">
                        Prepare for your interview using
                        AI-generated questions based on the
                        job requirements and your resume.
                    </p>

                    <ol id="interviewQuestionsList"></ol>

                </div>

                <!-- Analysis Result Actions -->
                <div class="result-card result-actions">

                    <h3>Save Your Results</h3>

                    <p class="result-description">
                        Copy or print your analysis for
                        future reference.
                    </p>

                    <div class="action-buttons">

                        <!-- Copy Results -->
                        <button type="button"
                                class="btn-primary"
                                id="copyResultsButton">
                            Copy Results
                        </button>

                        <!-- Print Results -->
                        <button type="button"
                                class="btn-secondary"
                                id="printResultsButton">
                            Print Results
                        </button>

                    </div>

                </div>

                <!-- AI Disclaimer -->
                <p class="ai-notice">
                    AI-generated feedback is a suggestion,
                    not a guarantee of employment or
                    interview success. Always review the
                    recommendations before making changes
                    to your resume.
                </p>

            </section>

        </section>

    </div>

</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<!-- Main JavaScript -->
<script src="assets/js/app.js?v=<?= filemtime(__DIR__ . '/assets/js/app.js') ?>" defer></script>

</body>
</html>
