/* =========================================
   AI CAREER COACH & CV REVIEWER
   FILE: app.js
   TASK 4 - FINAL SECURITY UPDATE
========================================= */

document.addEventListener("DOMContentLoaded", function () {

    /* =====================================
       SECTION 1: MOBILE NAVIGATION MENU
    ===================================== */

    const menuToggle = document.querySelector(".menu-toggle");
    const navLinks = document.getElementById("nav-links");

    if (menuToggle && navLinks) {
        menuToggle.addEventListener("click", function () {
            const isOpen = navLinks.classList.toggle("active");

            menuToggle.setAttribute(
                "aria-expanded",
                String(isOpen)
            );
        });
    }

    /* =====================================
       SECTION 2: CSRF PROTECTION
    ===================================== */

    function getCsrfToken() {

        const meta = document.querySelector(
            'meta[name="csrf-token"]'
        );

        if (!meta || !meta.content.trim()) {
            throw new Error(
                "Security token is missing. Refresh the page and try again."
            );
        }

        return meta.content;
    }

    /* =====================================
       SECTION 3: CHARACTER COUNTERS
    ===================================== */

    const cvText = document.getElementById("cvText");
    const jobText = document.getElementById("jobText");

    const cvCount = document.getElementById("cvCount");
    const jobCount = document.getElementById("jobCount");

    function updateCounter(textarea, counter) {

        if (!textarea || !counter) {
            return;
        }

        counter.textContent = textarea.value.length;
    }

    if (cvText && cvCount) {

        cvText.addEventListener("input", function () {
            updateCounter(cvText, cvCount);
        });

        updateCounter(cvText, cvCount);
    }

    if (jobText && jobCount) {

        jobText.addEventListener("input", function () {
            updateCounter(jobText, jobCount);
        });

        updateCounter(jobText, jobCount);
    }

    /* =====================================
       SECTION 4: ANALYZER ELEMENTS
    ===================================== */

    const analyzeForm = document.getElementById("analyzeForm");

    const cvError = document.getElementById("cvError");
    const jobError = document.getElementById("jobError");

    const analyzeButton = document.getElementById("analyzeButton");

    const loadingSpinner = document.getElementById("loadingSpinner");
    const resultsSection = document.getElementById("resultsSection");

    const analyzeAlert = document.getElementById("analyzeAlert");
    const alertMessage = document.getElementById("alertMessage");
    const dismissAlert = document.getElementById("dismissAlert");

    const scoreCategory = document.getElementById("scoreCategory");

    const matchedCount = document.getElementById("matchedCount");
    const missingCount = document.getElementById("missingCount");

    const matchedPercent = document.getElementById("matchedPercent");
    const missingPercent = document.getElementById("missingPercent");

    const highlightedJob = document.getElementById("highlightedJob");

    const suggestionSort = document.getElementById("suggestionSort");
    const suggestionFilter = document.getElementById("suggestionFilter");

    const copyResultsButton = document.getElementById("copyResultsButton");
    const printResultsButton = document.getElementById("printResultsButton");

    // Store the latest successful analysis
    let latestAnalysis = null;

    // Prevent overlapping requests
    let isAnalyzing = false;
    let isUploadingResume = false;
    let isImportingJob = false;

    /* =====================================
       SECTION 5: ALERT MESSAGES
    ===================================== */

    function showAlert(message, type = "success") {

        if (!analyzeAlert || !alertMessage) {
            return;
        }

        alertMessage.textContent = message;

        analyzeAlert.classList.remove(
            "alert-success",
            "alert-error",
            "alert-danger"
        );

        if (type === "error") {
            analyzeAlert.classList.add("alert-error");
        } else {
            analyzeAlert.classList.add("alert-success");
        }

        analyzeAlert.hidden = false;
    }

    if (dismissAlert && analyzeAlert) {

        dismissAlert.addEventListener("click", function () {
            analyzeAlert.hidden = true;
        });
    }

    /* =====================================
       SECTION 6: RENDER LISTS
    ===================================== */

    function renderList(elementId, items) {

        const list = document.getElementById(elementId);

        if (!list) {
            return;
        }

        list.textContent = "";

        if (!Array.isArray(items)) {
            return;
        }

        if (items.length === 0) {

            const listItem = document.createElement("li");

            listItem.textContent = "No items to display.";

            list.appendChild(listItem);

            return;
        }

        items.forEach(function (item) {

            const listItem = document.createElement("li");

            // Safely display AI-generated text
            listItem.textContent = item;

            list.appendChild(listItem);
        });
    }

    /* =====================================
       SECTION 7: MATCH SCORE CATEGORIES
    ===================================== */

    function getScoreCategory(score) {

        if (score >= 85) {
            return {
                label: "Excellent Match",
                color: "#15803d"
            };
        }

        if (score >= 70) {
            return {
                label: "Strong Match",
                color: "#2563eb"
            };
        }

        if (score >= 40) {
            return {
                label: "Moderate Match",
                color: "#b45309"
            };
        }

        return {
            label: "Weak Match",
            color: "#dc2626"
        };
    }

    function renderScore(score) {

        const matchScore = document.getElementById("matchScore");
        const scoreProgress = document.getElementById("scoreProgress");

        const category = getScoreCategory(score);

        if (matchScore) {

            matchScore.textContent = score + "%";
            matchScore.style.color = category.color;
        }

        if (scoreProgress) {

            scoreProgress.style.width = score + "%";
            scoreProgress.style.background = category.color;

            scoreProgress.setAttribute(
                "aria-valuenow",
                String(score)
            );
        }

        if (scoreCategory) {

            scoreCategory.textContent = category.label;
            scoreCategory.style.color = category.color;
        }
    }

    /* =====================================
       SECTION 8: SKILL STATISTICS
    ===================================== */

    function renderSkillStatistics(matched, missing) {

        const totalSkills = matched.length + missing.length;

        let matchedPercentage = 0;
        let missingPercentage = 0;

        if (totalSkills > 0) {

            matchedPercentage = Math.round(
                (matched.length / totalSkills) * 100
            );

            missingPercentage = 100 - matchedPercentage;
        }

        if (matchedCount) {
            matchedCount.textContent = matched.length;
        }

        if (missingCount) {
            missingCount.textContent = missing.length;
        }

        if (matchedPercent) {

            matchedPercent.textContent = totalSkills > 0
                ? matchedPercentage + "%"
                : "N/A";
        }

        if (missingPercent) {

            missingPercent.textContent = totalSkills > 0
                ? missingPercentage + "%"
                : "N/A";
        }
    }

    /* =====================================
       SECTION 9: KEYWORD HIGHLIGHTING
    ===================================== */

    function escapeRegExp(value) {

        return value.replace(
            /[.*+?^${}()|[\]\\]/g,
            "\\$&"
        );
    }

    function highlightJobDescription(text, matched, missing) {

        if (!highlightedJob) {
            return;
        }

        highlightedJob.textContent = "";

        const matchedSet = new Set(
            matched.map(skill => skill.trim().toLowerCase())
        );

        const missingSet = new Set(
            missing.map(skill => skill.trim().toLowerCase())
        );

        const keywords = Array.from(
            new Set([...matchedSet, ...missingSet])
        ).filter(Boolean);

        // Match longer phrases first
        keywords.sort(function (a, b) {
            return b.length - a.length;
        });

        if (keywords.length === 0) {

            highlightedJob.textContent = text;

            return;
        }

        const pattern = new RegExp(
            "(?<![\\p{L}\\p{N}_])(?:" +
            keywords.map(escapeRegExp).join("|") +
            ")(?![\\p{L}\\p{N}_])",
            "giu"
        );

        let lastIndex = 0;

        for (const match of text.matchAll(pattern)) {

            const keyword = match[0];
            const index = match.index;

            highlightedJob.appendChild(
                document.createTextNode(
                    text.slice(lastIndex, index)
                )
            );

            const mark = document.createElement("mark");

            mark.textContent = keyword;

            if (matchedSet.has(keyword.toLowerCase())) {

                mark.className = "keyword-matched";

            } else {

                mark.className = "keyword-missing";
            }

            highlightedJob.appendChild(mark);

            lastIndex = index + keyword.length;
        }

        highlightedJob.appendChild(
            document.createTextNode(
                text.slice(lastIndex)
            )
        );
    }

    /* =====================================
       SECTION 10: FILTER AND SORT SUGGESTIONS
    ===================================== */

    function updateSuggestions() {

        if (!latestAnalysis) {
            return;
        }

        let suggestions = [...latestAnalysis.suggestions];

        if (suggestionFilter) {

            const search = suggestionFilter.value
                .trim()
                .toLowerCase();

            suggestions = suggestions.filter(function (item) {
                return item.toLowerCase().includes(search);
            });
        }

        if (suggestionSort) {

            if (suggestionSort.value === "az") {

                suggestions.sort(function (a, b) {
                    return a.localeCompare(b);
                });

            } else if (suggestionSort.value === "za") {

                suggestions.sort(function (a, b) {
                    return b.localeCompare(a);
                });
            }
        }

        renderList("suggestionsList", suggestions);
    }

    if (suggestionFilter) {

        suggestionFilter.addEventListener(
            "input",
            updateSuggestions
        );
    }

    if (suggestionSort) {

        suggestionSort.addEventListener(
            "change",
            updateSuggestions
        );
    }

    /* =====================================
       SECTION 11: RENDER ANALYSIS RESULTS
    ===================================== */

    function renderResults(data, submittedJob) {

        const score = Math.max(
            0,
            Math.min(100, Number(data.matchScore) || 0)
        );

        const matched = data.matchedSkills || [];
        const missing = data.missingSkills || [];

        latestAnalysis = {
            matchScore: score,
            matchedSkills: matched,
            missingSkills: missing,
            suggestions: data.suggestions || [],
            interviewQuestions: data.interviewQuestions || []
        };

        if (suggestionFilter) {
            suggestionFilter.value = "";
        }

        if (suggestionSort) {
            suggestionSort.value = "original";
        }

        renderScore(score);

        renderList("matchedSkillsList", matched);
        renderList("missingSkillsList", missing);

        renderSkillStatistics(matched, missing);

        updateSuggestions();

        renderList(
            "interviewQuestionsList",
            latestAnalysis.interviewQuestions
        );

        highlightJobDescription(
            submittedJob,
            matched,
            missing
        );

        if (resultsSection) {
            resultsSection.hidden = false;
        }
    }

    /* =====================================
       SECTION 12: COPY ANALYSIS RESULTS
    ===================================== */

    function formatAnalysisResults() {

        if (!latestAnalysis) {
            return "";
        }

        const data = latestAnalysis;

        const category = getScoreCategory(data.matchScore);

        return [
            "AI CAREER COACH - RESUME ANALYSIS",
            "",
            "Match Score: " + data.matchScore + "%",
            "Match Category: " + category.label,
            "",
            "MATCHED SKILLS",
            ...data.matchedSkills.map(skill => "- " + skill),
            "",
            "MISSING SKILLS",
            ...data.missingSkills.map(skill => "- " + skill),
            "",
            "CV IMPROVEMENT SUGGESTIONS",
            ...data.suggestions.map(item => "- " + item),
            "",
            "PRACTICE INTERVIEW QUESTIONS",
            ...data.interviewQuestions.map(
                (question, index) =>
                    (index + 1) + ". " + question
            ),
            "",
            "AI-generated feedback is a suggestion, not a guarantee."

        ].join("\n");
    }

    if (copyResultsButton) {

        copyResultsButton.addEventListener(
            "click",
            async function () {

                if (!latestAnalysis) {

                    showAlert(
                        "Please complete an analysis first.",
                        "error"
                    );

                    return;
                }

                try {

                    await navigator.clipboard.writeText(
                        formatAnalysisResults()
                    );

                    showAlert(
                        "Analysis results copied successfully!",
                        "success"
                    );

                } catch (error) {

                    showAlert(
                        "Unable to copy the analysis results.",
                        "error"
                    );
                }
            }
        );
    }

    /* =====================================
       SECTION 13: PRINT ANALYSIS RESULTS
    ===================================== */

    if (printResultsButton) {

        printResultsButton.addEventListener(
            "click",
            function () {

                if (!latestAnalysis) {

                    showAlert(
                        "Please complete an analysis first.",
                        "error"
                    );

                    return;
                }

                window.print();
            }
        );
    }

    /* =====================================
       SECTION 14: FORM VALIDATION
    ===================================== */

    function validateAnalyzer() {

        let isValid = true;

        if (cvError) {
            cvError.textContent = "";
        }

        if (jobError) {
            jobError.textContent = "";
        }

        if (cvText) {
            cvText.removeAttribute("aria-invalid");
        }

        if (jobText) {
            jobText.removeAttribute("aria-invalid");
        }

        if (!cvText || cvText.value.trim() === "") {

            if (cvError) {

                cvError.textContent =
                    "Please paste or upload your resume.";
            }

            if (cvText) {

                cvText.setAttribute(
                    "aria-invalid",
                    "true"
                );
            }

            isValid = false;
        }

        if (!jobText || jobText.value.trim() === "") {

            if (jobError) {

                jobError.textContent =
                    "Please paste or import a job description.";
            }

            if (jobText) {

                jobText.setAttribute(
                    "aria-invalid",
                    "true"
                );
            }

            isValid = false;
        }

        // Match the PHP backend's byte limits
        const encoder = new TextEncoder();

        if (
            cvText &&
            encoder.encode(cvText.value.trim()).length > 100000
        ) {

            if (cvError) {
                cvError.textContent = "Your CV is too long.";
            }

            cvText.setAttribute("aria-invalid", "true");

            isValid = false;
        }

        if (
            jobText &&
            encoder.encode(jobText.value.trim()).length > 100000
        ) {

            if (jobError) {

                jobError.textContent =
                    "Your job description is too long.";
            }

            jobText.setAttribute("aria-invalid", "true");

            isValid = false;
        }

        return isValid;
    }

    /* =====================================
       SECTION 15: CONNECT TO PHP API
    ===================================== */

    async function analyzeResume(cv, job) {

        const response = await fetch("api/analyze.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": getCsrfToken()
            },

            credentials: "same-origin",

            body: JSON.stringify({
                cv: cv,
                job: job
            })
        });

        let data;

        try {

            data = await response.json();

        } catch (error) {

            throw new Error(
                "The server returned an invalid response. Please try again."
            );
        }

        if (!response.ok) {

            throw new Error(
                data?.error || "Unable to analyze your resume."
            );
        }

        if (
            !data ||
            !Number.isInteger(data.matchScore) ||
            data.matchScore < 0 ||
            data.matchScore > 100
        ) {

            throw new Error(
                "The server returned an invalid analysis."
            );
        }

        const requiredArrays = [
            "matchedSkills",
            "missingSkills",
            "suggestions",
            "interviewQuestions"
        ];

        for (const key of requiredArrays) {

            if (
                !Array.isArray(data[key]) ||
                !data[key].every(item => typeof item === "string")
            ) {

                throw new Error(
                    "The server returned incomplete analysis results."
                );
            }
        }

        return data;
    }

    /* =====================================
       SECTION 16: ANALYZE BUTTON AND SPINNER
    ===================================== */

    if (analyzeForm) {

        analyzeForm.addEventListener(
            "submit",
            async function (event) {

                event.preventDefault();

                if (
                    isAnalyzing ||
                    isUploadingResume ||
                    isImportingJob
                ) {
                    return;
                }

                if (analyzeAlert) {
                    analyzeAlert.hidden = true;
                }

                if (resultsSection) {
                    resultsSection.hidden = true;
                }

                latestAnalysis = null;

                if (!validateAnalyzer()) {
                    return;
                }

                isAnalyzing = true;

                const submittedCV = cvText.value.trim();
                const submittedJob = jobText.value.trim();

                if (loadingSpinner) {
                    loadingSpinner.hidden = false;
                }

                if (analyzeButton) {

                    analyzeButton.disabled = true;
                    analyzeButton.textContent = "Analyzing...";
                }

                updateInputButtons();

                try {

                    const data = await analyzeResume(
                        submittedCV,
                        submittedJob
                    );

                    renderResults(data, submittedJob);

                    showAlert(
                        "Your AI-powered resume analysis is complete!",
                        "success"
                    );

                } catch (error) {

                    showAlert(
                        error.message || "Something went wrong.",
                        "error"
                    );

                } finally {

                    isAnalyzing = false;

                    if (loadingSpinner) {
                        loadingSpinner.hidden = true;
                    }

                    if (analyzeButton) {

                        analyzeButton.textContent = "Analyze Resume";
                    }

                    updateInputButtons();
                }
            }
        );
    }

    /* =====================================
       SECTION 17: RESUME UPLOAD ELEMENTS
    ===================================== */

    const pasteResumeTab =
        document.getElementById("pasteResumeTab");

    const uploadResumeTab =
        document.getElementById("uploadResumeTab");

    const resumeUploadPanel =
        document.getElementById("resumeUploadPanel");

    const resumeDropZone =
        document.getElementById("resumeDropZone");

    const resumeFile =
        document.getElementById("resumeFile");

    const resumeFileName =
        document.getElementById("resumeFileName");

    const uploadResumeButton =
        document.getElementById("uploadResumeButton");

    const resumeUploadStatus =
        document.getElementById("resumeUploadStatus");

    let selectedResumeFile = null;

    /* =====================================
       SECTION 18: JOB LINK IMPORT ELEMENTS
    ===================================== */

    const pasteJobTab =
        document.getElementById("pasteJobTab");

    const importJobTab =
        document.getElementById("importJobTab");

    const jobLinkPanel =
        document.getElementById("jobLinkPanel");

    const jobUrl =
        document.getElementById("jobUrl");

    const importJobButton =
        document.getElementById("importJobButton");

    const jobImportStatus =
        document.getElementById("jobImportStatus");

    /* =====================================
       SECTION 19: INPUT BUTTON STATES
    ===================================== */

    function updateInputButtons() {

        const busy =
            isAnalyzing ||
            isUploadingResume ||
            isImportingJob;

        const controls = [
            analyzeButton,
            pasteResumeTab,
            uploadResumeTab,
            pasteJobTab,
            importJobTab,
            uploadResumeButton,
            importJobButton,
            resumeFile,
            jobUrl
        ];

        controls.forEach(function (control) {

            if (control) {
                control.disabled = busy;
            }
        });
    }

    /* =====================================
       SECTION 20: INPUT STATUS MESSAGES
    ===================================== */

    function showInputStatus(element, message, type) {

        if (!element) {
            return;
        }

        element.textContent = message;

        element.classList.remove(
            "status-success",
            "status-error",
            "status-loading"
        );

        if (type) {
            element.classList.add("status-" + type);
        }
    }

    /* =====================================
       SECTION 21: RESUME INPUT SWITCHING
    ===================================== */

    function setResumeMode(mode) {

        if (
            !pasteResumeTab ||
            !uploadResumeTab ||
            !resumeUploadPanel
        ) {
            return;
        }

        const uploadMode = mode === "upload";

        pasteResumeTab.classList.toggle(
            "active",
            !uploadMode
        );

        uploadResumeTab.classList.toggle(
            "active",
            uploadMode
        );

        pasteResumeTab.setAttribute(
            "aria-pressed",
            String(!uploadMode)
        );

        uploadResumeTab.setAttribute(
            "aria-pressed",
            String(uploadMode)
        );

        resumeUploadPanel.hidden = !uploadMode;

        if (cvText) {

            cvText.placeholder = uploadMode
                ? "Extracted resume text will appear here..."
                : "Paste your resume here...";
        }
    }

    if (pasteResumeTab) {

        pasteResumeTab.addEventListener(
            "click",
            function () {
                setResumeMode("paste");
            }
        );
    }

    if (uploadResumeTab) {

        uploadResumeTab.addEventListener(
            "click",
            function () {
                setResumeMode("upload");
            }
        );
    }

    /* =====================================
       SECTION 22: JOB INPUT SWITCHING
    ===================================== */

    function setJobMode(mode) {

        if (
            !pasteJobTab ||
            !importJobTab ||
            !jobLinkPanel
        ) {
            return;
        }

        const importMode = mode === "import";

        pasteJobTab.classList.toggle(
            "active",
            !importMode
        );

        importJobTab.classList.toggle(
            "active",
            importMode
        );

        pasteJobTab.setAttribute(
            "aria-pressed",
            String(!importMode)
        );

        importJobTab.setAttribute(
            "aria-pressed",
            String(importMode)
        );

        jobLinkPanel.hidden = !importMode;

        if (jobText) {

            jobText.placeholder = importMode
                ? "Imported job description will appear here..."
                : "Paste the job description here...";
        }
    }

    if (pasteJobTab) {

        pasteJobTab.addEventListener(
            "click",
            function () {
                setJobMode("paste");
            }
        );
    }

    if (importJobTab) {

        importJobTab.addEventListener(
            "click",
            function () {
                setJobMode("import");
            }
        );
    }

    /* =====================================
       SECTION 23: RESUME FILE VALIDATION
    ===================================== */

    function validateResumeFile(file) {

        if (!file) {
            return "Please select a resume file.";
        }

        const allowedExtensions = [
            "pdf",
            "docx",
            "txt"
        ];

        const extension = file.name
            .split(".")
            .pop()
            .toLowerCase();

        if (!allowedExtensions.includes(extension)) {

            return "Only PDF, DOCX and TXT files are supported.";
        }

        const maxSize = 5 * 1024 * 1024;

        if (file.size <= 0) {

            return "The selected file is empty.";
        }

        if (file.size > maxSize) {

            return "The resume file must not exceed 5 MB.";
        }

        return "";
    }

    function selectResumeFile(file) {

        const error = validateResumeFile(file);

        if (error) {

            selectedResumeFile = null;

            if (resumeFile) {
                resumeFile.value = "";
            }

            if (resumeFileName) {
                resumeFileName.textContent = "";
            }

            showInputStatus(
                resumeUploadStatus,
                error,
                "error"
            );

            return;
        }

        selectedResumeFile = file;

        if (resumeFileName) {

            const fileSize = (
                file.size / 1024
            ).toFixed(1);

            resumeFileName.textContent =
                file.name + " (" + fileSize + " KB)";
        }

        showInputStatus(
            resumeUploadStatus,
            "File selected. Click Extract Resume Text to continue.",
            "success"
        );
    }

    if (resumeFile) {

        resumeFile.addEventListener(
            "change",
            function () {

                const file = resumeFile.files[0];

                if (file) {

                    selectResumeFile(file);

                } else {

                    selectedResumeFile = null;

                    if (resumeFileName) {
                        resumeFileName.textContent = "";
                    }

                    showInputStatus(
                        resumeUploadStatus,
                        "",
                        ""
                    );
                }
            }
        );
    }

    /* =====================================
       SECTION 24: DRAG AND DROP RESUME
    ===================================== */

    if (resumeDropZone) {

        resumeDropZone.addEventListener(
            "dragover",
            function (event) {

                event.preventDefault();

                if (
                    isAnalyzing ||
                    isUploadingResume ||
                    isImportingJob
                ) {
                    return;
                }

                resumeDropZone.classList.add("drag-over");
            }
        );

        resumeDropZone.addEventListener(
            "dragleave",
            function (event) {

                if (!resumeDropZone.contains(event.relatedTarget)) {

                    resumeDropZone.classList.remove("drag-over");
                }
            }
        );

        resumeDropZone.addEventListener(
            "drop",
            function (event) {

                event.preventDefault();

                resumeDropZone.classList.remove("drag-over");

                if (
                    isAnalyzing ||
                    isUploadingResume ||
                    isImportingJob
                ) {
                    return;
                }

                const files = event.dataTransfer.files;

                if (files.length !== 1) {

                    selectedResumeFile = null;

                    if (resumeFile) {
                        resumeFile.value = "";
                    }

                    if (resumeFileName) {
                        resumeFileName.textContent = "";
                    }

                    showInputStatus(
                        resumeUploadStatus,
                        "Please upload one resume at a time.",
                        "error"
                    );

                    return;
                }

                if (resumeFile) {
                    resumeFile.value = "";
                }

                selectResumeFile(files[0]);
            }
        );
    }

    /* =====================================
       SECTION 25: UPLOAD RESUME API
    ===================================== */

    async function extractResumeText() {

        if (
            isAnalyzing ||
            isUploadingResume ||
            isImportingJob ||
            !cvText
        ) {
            return;
        }

        const validationError =
            validateResumeFile(selectedResumeFile);

        if (validationError) {

            showInputStatus(
                resumeUploadStatus,
                validationError,
                "error"
            );

            return;
        }

        // Prevent accidental replacement of existing text
        if (cvText.value.trim() !== "") {

            const replace = window.confirm(
                "Replace the existing resume text with the uploaded resume?"
            );

            if (!replace) {
                return;
            }
        }

        isUploadingResume = true;

        updateInputButtons();

        const originalText = cvText.value;
        const previousReadOnly = cvText.readOnly;

        cvText.readOnly = true;

        if (uploadResumeButton) {

            uploadResumeButton.textContent = "Extracting...";
        }

        showInputStatus(
            resumeUploadStatus,
            "Extracting text from your resume...",
            "loading"
        );

        try {

            const formData = new FormData();

            formData.append(
                "resume",
                selectedResumeFile
            );

            const response = await fetch(
                "api/upload_resume.php",
                {
                    method: "POST",

                    // CSRF protection for file uploads
                    headers: {
                        "X-CSRF-Token": getCsrfToken()
                    },

                    credentials: "same-origin",

                    body: formData
                }
            );

            let data;

            try {

                data = await response.json();

            } catch (error) {

                throw new Error(
                    "The server returned an invalid upload response."
                );
            }

            if (!response.ok || data?.success !== true) {

                throw new Error(
                    data?.error || "Unable to extract resume text."
                );
            }

            if (
                typeof data.text !== "string" ||
                data.text.trim() === ""
            ) {

                throw new Error(
                    "No readable resume text was found."
                );
            }

            if (
                new TextEncoder().encode(data.text).length > 100000
            ) {

                throw new Error(
                    "The extracted resume text is too long."
                );
            }

            // Do not overwrite unexpected changes
            if (cvText.value !== originalText) {

                throw new Error(
                    "The resume text changed during extraction. Please try again."
                );
            }

            // Insert extracted text safely
            cvText.value = data.text;

            updateCounter(cvText, cvCount);

            cvText.dispatchEvent(
                new Event("input", { bubbles: true })
            );

            if (cvError) {
                cvError.textContent = "";
            }

            cvText.removeAttribute("aria-invalid");

            // Hide outdated analysis results
            latestAnalysis = null;

            if (resultsSection) {
                resultsSection.hidden = true;
            }

            if (analyzeAlert) {
                analyzeAlert.hidden = true;
            }

            showInputStatus(
                resumeUploadStatus,
                "Resume extracted successfully! Review the text below.",
                "success"
            );

        } catch (error) {

            showInputStatus(
                resumeUploadStatus,
                error.message ||
                "Resume upload failed. Please paste your resume manually.",
                "error"
            );

        } finally {

            isUploadingResume = false;

            cvText.readOnly = previousReadOnly;

            if (uploadResumeButton) {

                uploadResumeButton.textContent =
                    "Extract Resume Text";
            }

            updateInputButtons();
        }
    }

    if (uploadResumeButton) {

        uploadResumeButton.addEventListener(
            "click",
            extractResumeText
        );
    }

    /* =====================================
       SECTION 26: JOB URL VALIDATION
    ===================================== */

    function validateJobUrl(value) {

        if (!value) {

            return "Please enter a job posting URL.";
        }

        if (value.length > 2048) {

            return "The job posting URL is too long.";
        }

        try {

            const parsedUrl = new URL(value);

            if (parsedUrl.protocol !== "https:") {

                return "Please enter a valid HTTPS job posting URL.";
            }

            if (
                parsedUrl.username ||
                parsedUrl.password ||
                (parsedUrl.port && parsedUrl.port !== "443")
            ) {

                return "This job posting URL is not allowed.";
            }

        } catch (error) {

            return "Please enter a valid website URL.";
        }

        return "";
    }

    /* =====================================
       SECTION 27: IMPORT JOB DESCRIPTION API
    ===================================== */

    async function importJobDescription() {

        if (
            isAnalyzing ||
            isUploadingResume ||
            isImportingJob ||
            !jobUrl ||
            !jobText
        ) {
            return;
        }

        const url = jobUrl.value.trim();

        const validationError = validateJobUrl(url);

        if (validationError) {

            showInputStatus(
                jobImportStatus,
                validationError,
                "error"
            );

            return;
        }

        // Prevent accidental replacement of existing text
        if (jobText.value.trim() !== "") {

            const replace = window.confirm(
                "Replace the existing job description with the imported description?"
            );

            if (!replace) {
                return;
            }
        }

        isImportingJob = true;

        updateInputButtons();

        const originalText = jobText.value;
        const previousReadOnly = jobText.readOnly;

        jobText.readOnly = true;

        if (importJobButton) {

            importJobButton.textContent = "Importing...";
        }

        showInputStatus(
            jobImportStatus,
            "Retrieving the job description...",
            "loading"
        );

        try {

            const response = await fetch(
                "api/import_job.php",
                {
                    method: "POST",

                    // CSRF protection for job imports
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-Token": getCsrfToken()
                    },

                    credentials: "same-origin",

                    body: JSON.stringify({
                        url: url
                    })
                }
            );

            let data;

            try {

                data = await response.json();

            } catch (error) {

                throw new Error(
                    "The server returned an invalid import response."
                );
            }

            if (!response.ok || data?.success !== true) {

                throw new Error(
                    data?.error || "Unable to import the job description."
                );
            }

            if (
                typeof data.text !== "string" ||
                data.text.trim() === ""
            ) {

                throw new Error(
                    "No readable job description was found."
                );
            }

            if (
                new TextEncoder().encode(data.text).length > 100000
            ) {

                throw new Error(
                    "The imported job description is too long."
                );
            }

            // Do not overwrite unexpected changes
            if (jobText.value !== originalText) {

                throw new Error(
                    "The job description changed during import. Please try again."
                );
            }

            // Insert imported text safely
            jobText.value = data.text;

            updateCounter(jobText, jobCount);

            jobText.dispatchEvent(
                new Event("input", { bubbles: true })
            );

            if (jobError) {
                jobError.textContent = "";
            }

            jobText.removeAttribute("aria-invalid");

            // Hide outdated analysis results
            latestAnalysis = null;

            if (resultsSection) {
                resultsSection.hidden = true;
            }

            if (analyzeAlert) {
                analyzeAlert.hidden = true;
            }

            const title =
                typeof data.title === "string"
                    ? data.title.trim()
                    : "";

            const successMessage = title
                ? "Successfully imported: " + title +
                  ". Review the description below."
                : "Job description imported successfully! Review the text below.";

            showInputStatus(
                jobImportStatus,
                successMessage,
                "success"
            );

        } catch (error) {

            showInputStatus(
                jobImportStatus,
                error.message ||
                "Unable to import this job posting. Please paste the description manually.",
                "error"
            );

        } finally {

            isImportingJob = false;

            jobText.readOnly = previousReadOnly;

            if (importJobButton) {

                importJobButton.textContent = "Import";
            }

            updateInputButtons();
        }
    }

    if (importJobButton) {

        importJobButton.addEventListener(
            "click",
            importJobDescription
        );
    }

    // Allow Enter to import the URL
    if (jobUrl) {

        jobUrl.addEventListener(
            "keydown",
            function (event) {

                if (event.key === "Enter") {

                    event.preventDefault();

                    importJobDescription();
                }
            }
        );
    }

    /* =====================================
       SECTION 28: INITIALIZE INPUT MODES
    ===================================== */

    setResumeMode("paste");

    setJobMode("paste");

    updateInputButtons();

});
