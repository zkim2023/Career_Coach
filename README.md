# AI Career Coach & CV Reviewer

**Developer:** Zachary Kim  
**Course:** Web Programming II  
**Submission:** Task 4 – Final Integration, Security, Testing, and Documentation

## 1. Project Overview

The AI Career Coach & CV Reviewer is a web-based application that analyzes resumes against job descriptions using Google Gemini.

The application provides personalized feedback, identifies missing skills, calculates resume compatibility scores, recommends improvements, and generates practice interview questions.

Users can securely create accounts, upload resumes, import job descriptions, and access their previous analysis results.

## 2. Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- Google Gemini API
- WAMP Server
- Composer
- Git and GitHub
- Session-based authentication
- Authenticator-based two-factor authentication
- OTPHP
- BaconQrCode
- Smalot PDF Parser
- PHPWord

## 3. Application Features

### Authentication and Account Management

- User registration and login
- Client-side and server-side form validation
- Secure password hashing
- Session-based authentication
- Authenticator-based two-factor authentication
- Protected application pages
- Logout and session protection

### Resume and Job Description Input

- Manual resume text entry
- PDF resume upload
- DOCX resume upload
- TXT resume upload
- Manual job description entry
- Job description import from supported URLs
- Editable extracted text
- File type and size validation
- Character counters

### AI Analysis

- Google Gemini integration
- Weighted resume match scoring
- Matched and missing skill detection
- Skill statistics and percentages
- Job description keyword highlighting
- Personalized CV improvement suggestions
- Suggestion searching and sorting
- Practice interview questions
- Copy and print analysis results
- Daily limit of 10 AI requests per user

### Database and History

- User account storage
- Saved resume analysis results
- Personal analysis history
- User-specific data isolation
- API usage logging

### User Interface

- Responsive desktop and mobile layout
- Dynamic navigation menu
- Loading indicators
- Success and error messages
- Responsible AI and privacy notices

## 4. System Requirements

Before installing the application, ensure the following are available:

- Windows operating system
- WAMP Server with Apache, PHP, and MySQL
- PHP 8.2 or newer, subject to Composer dependency requirements
- Composer
- Modern web browser
- Internet connection
- Valid Google Gemini API key
- Authenticator application for optional two-factor authentication

Required PHP extensions include:

- cURL
- OpenSSL
- mbstring
- PDO MySQL
- ZIP
- Fileinfo
- DOM
- XML

## 5. Project Structure

```
Career_Coach/
├── config/
│   ├── config.example.php
│   ├── config.php
│   ├── db.php
│   └── 2fa_key.php
├── docs/
│   ├── ai-prompt.md
│   ├── ai-testing.md
│   ├── error-handling-tests.md
│   └── final-test-results.md
├── includes/
│   ├── ai.php
│   ├── auth_check.php
│   ├── csrf.php
│   ├── footer.php
│   ├── functions.php
│   ├── header.php
│   └── two_factor.php
├── public/
│   ├── api/
│   │   ├── analyze.php
│   │   ├── import_job.php
│   │   └── upload_resume.php
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── img/
│   ├── index.php
│   ├── register.php
│   ├── login.php
│   ├── dashboard.php
│   ├── analyze.php
│   ├── history.php
│   ├── setup_2fa.php
│   ├── verify_2fa.php
│   └── logout.php
├── sql/
│   └── schema.sql
├── vendor/
├── .gitignore
├── composer.json
├── composer.lock
└── README.md
```

This structure shows the main application files. Private configuration files and the vendor directory are created during installation and are not included in the Git repository.

## 6. Installation Instructions

### Step 1: Install Required Software

Install WAMP Server and Composer.

Start WAMP Server and ensure Apache and MySQL are running. The WAMP system tray icon should be green.

### Step 2: Install the Project Files

Extract the submitted project ZIP file or clone the Git repository.

Place the application files inside:

```
C:\wamp64\www\Career_Coach
```

Ensure that the public, config, includes, docs, and sql directories are directly inside the Career_Coach directory.

Avoid creating an additional nested Career_Coach folder.

### Step 3: Create the Database

Open phpMyAdmin:

http://127.0.0.1/phpmyadmin/

Create a new database named:

```
career_coach_db
```

Select the newly created database and use the Import tab to import:

```
sql/schema.sql
```

The database should contain the following tables:

- users
- analyses
- usage_logs

Only import the schema into a new or disposable database. Do not overwrite an existing database containing important user information.

### Step 4: Configure the Database Connection

Open:

```
config/db.php
```

Verify that the database connection settings match your local MySQL configuration.

Typical WAMP development settings are:

- Host: 127.0.0.1
- Database: career_coach_db
- Username: root
- Password: empty, if unchanged from the local WAMP default

These settings are intended for local development only. Production installations should use a restricted database account with a strong password.

### Step 5: Install Composer Dependencies

Open a terminal in the project directory:

```
C:\wamp64\www\Career_Coach
```

Run:

```bash
composer install
```

Composer will install the required PHP libraries and generate the vendor directory.

### Step 6: Configure Google Gemini

Copy:

```
config/config.example.php
```

Rename the copy to:

```
config/config.php
```

Visit Google AI Studio:

https://aistudio.google.com/apikey

Create a Gemini API key.

Open config/config.php and replace the API key placeholder with your own Gemini API key.

Keep the API key private. Do not upload it to GitHub or include it in the submission ZIP file.

### Step 7: Configure HTTPS Certificate Verification

Download the CA certificate bundle from:

https://curl.se/ca/cacert.pem

Save the file as:

```
C:\wamp64\cacert.pem
```

This certificate bundle is used for secure HTTPS requests.

If installing the application in a different environment, update the certificate paths used by the application accordingly.

### Step 8: Generate the Two-Factor Encryption Key

Open Command Prompt in the project directory and run the following command once for a new installation:

```cmd
php -r "file_put_contents('config/2fa_key.php', '<?php return ' . var_export(bin2hex(random_bytes(32)), true) . ';');"
```

This generates a private encryption key used to protect authenticator secrets.

Do not regenerate this key after users have enabled two-factor authentication, because existing encrypted secrets may become unreadable.

Keep this file private and exclude it from GitHub and the submission ZIP.

### Step 9: Verify PHP Extensions

Ensure that the required PHP extensions are enabled in WAMP.

Restart WAMP services if PHP configuration changes are made.

## 7. Running the Application

Open the following URL:

http://127.0.0.1/Career_Coach/public/

The homepage should load successfully.

Use the navigation menu to access registration, login, the Dashboard, the Resume Analyzer, and Analysis History.

## 8. Test Account and Authentication

For security reasons, existing account passwords and authenticator secrets are not included in the submission.

Create a new test account using:

- Full Name: Demo Student
- Email: demo@example.com
- Password: Choose a password that satisfies the registration requirements.

After registration:

1. Log in using the new account.
2. Confirm that the Dashboard is accessible.
3. Open the two-factor authentication setup page:

   http://127.0.0.1/Career_Coach/public/setup_2fa.php

4. Scan the QR code using an authenticator application.
5. Enter the six-digit verification code.
6. Enable two-factor authentication.
7. Log out and log in again.
8. Complete the authenticator verification when prompted.

Two-factor authentication must be enabled for the individual account before it is required during login.

If verification fails, check the device clocks and ensure that the authenticator is using the current enrollment QR code.

## 9. Testing Resume Analysis

Navigate to:

http://127.0.0.1/Career_Coach/public/analyze.php

### Sample Resume

```
Alex Morgan

Bachelor's degree in Computer Science.
Skilled in HTML, CSS, JavaScript, PHP, and MySQL.
Developed responsive websites and a student registration system.
Experienced in teamwork, communication, and problem-solving.
```

### Sample Job Description

```
Junior Web Developer

Requirements:
- Bachelor's degree in Computer Science.
- Knowledge of HTML, CSS, JavaScript, PHP, and MySQL.
- Familiarity with React, Git, and REST APIs.
- Experience developing responsive websites and database applications.
- Strong communication, teamwork, and problem-solving skills.
```

Paste the sample resume and job description into their respective fields.

Click Analyze Resume.

Expected results include:

- A calculated resume match score
- Matched and missing skills
- Skill statistics
- Keyword highlighting
- Improvement suggestions
- Practice interview questions

During final integration testing, this sample produced an 86% match score, eight matched skills, and three missing skills.

Actual results may vary because AI-generated responses are not deterministic.

## 10. Resume Upload and Job Import

### Resume Upload

1. Select Upload Resume.
2. Choose a supported PDF, DOCX, or TXT file.
3. Click Extract Resume Text.
4. Review and edit the extracted text before analysis.

The application applies a maximum file size of 5 MB, subject to the server's PHP upload limits.

### Job Description Import

1. Select Import Job Link.
2. Enter a supported HTTPS job posting URL.
3. Import the job description.
4. Review and edit the extracted content.

Some websites restrict automated extraction. If importing fails, manually copy and paste the job description.

## 11. Analysis History

Open:

http://127.0.0.1/Career_Coach/public/history.php

Previously completed analyses are stored in the database and can be retrieved through the Analysis History page.

Users can access their own analysis records. Records belonging to other users are restricted.

## 12. AI Integration and Scoring

The application communicates with Google Gemini through a server-side PHP API helper.

The AI identifies required skills, experience, and education from the submitted resume and job description.

PHP validates the AI response and calculates the final match score using the following weights:

| Category | Weight |
|---|---:|
| Skills | 50% |
| Experience | 30% |
| Education | 20% |

Weights are redistributed when a requirement category is not applicable.

The application includes structured response validation and safeguards intended to reduce unsupported claims and prompt injection risks.

## 13. Security

The application implements the following security measures:

- Password hashing
- Prepared SQL statements
- Server-side input validation
- Session-based access control
- Session ID regeneration
- Session inactivity protection
- HttpOnly session cookies
- SameSite cookie protection
- HTTPS-dependent Secure cookie settings
- Authenticator-based two-factor authentication
- Encrypted authenticator secrets
- Authentication attempt limits
- CSRF token protection for analysis, resume upload, and job import requests
- File type and size validation
- Restricted job import destinations
- AI response validation
- API usage limits
- Server-side API key storage
- Private directory access restrictions
- JavaScript cache versioning for the Analyze page

PHP error display should be disabled and error logging enabled.

Actual API keys, encryption keys, private database exports, and uploaded user files are excluded from the repository and submission package.

These security measures were designed for a local academic application. Additional security review is required before public production deployment.

## 14. Responsible AI and Privacy

The application displays a privacy notice before users submit resume and job description information.

Submitted information is sent to Google Gemini for processing and saved to the user's account.

This project uses the free Gemini API tier. Under applicable Google terms, submitted content may be used to improve Google's products and services and may be reviewed by humans.

Users should submit only fictional or anonymized resumes and job descriptions. Personal, sensitive, and confidential information should not be submitted.

AI-generated feedback is advisory and does not guarantee employment or interview success.

### Bias Testing

Two fictional applicants with identical qualifications but different names were evaluated.

| Applicant | Match Score |
|---|---:|
| Alex Morgan | 86% |
| Sarah Johnson | 86% |

The observed score difference was zero percentage points.

This limited test did not identify name-based score differences, but it does not establish that the system is completely free from bias.

### Fabricated Experience Testing

A fictional applicant with basic HTML and CSS knowledge and no professional experience received a 9% match score.

Only HTML and CSS were identified as matched skills.

The AI recommended learning missing skills, completing education, and gaining practical experience rather than explicitly inventing qualifications.

Some recommendations and interview questions may still assume experience that has not been established. Users should review all generated feedback before applying it.

### Provider Policy

Google Gemini API Additional Terms of Service:

https://ai.google.dev/gemini-api/terms

## 15. Testing and Documentation

The docs directory contains:

- ai-prompt.md
- ai-testing.md
- error-handling-tests.md
- final-test-results.md

The final submission also includes screenshot evidence, a project report, a contribution log, and presentation slides.

Testing covers:

- Registration and authentication
- Two-factor authentication
- Resume analysis
- Resume file extraction
- Job description import
- Analysis history
- User data isolation
- Session protection
- CSRF protection
- Input validation
- API error handling
- Responsible AI behavior
- Sensitive file protection

The final test results document records actual outcomes, known limitations, and any remaining verification requirements.

## 16. Troubleshooting

### Database Connection Error

Ensure MySQL is running and verify the settings in config/db.php.

Confirm that sql/schema.sql was imported successfully.

### Composer Dependency Error

Run composer install from the project root and verify that the required PHP extensions are enabled.

### Gemini API Error

Verify that the API key is valid, the selected Gemini model is available, and the API usage limit has not been exceeded.

Check the internet connection and CA certificate configuration.

### Invalid CSRF Token

Refresh the Analyze page using Ctrl + F5. If necessary, log out and log back in.

### Invalid Two-Factor Authentication Code

Ensure the computer and authenticator device have synchronized clocks.

Use the correct authenticator account and wait for a fresh code.

For an incomplete enrollment, restart the setup using a fresh QR code.

### Resume Upload Error

Check that the file is a supported PDF, DOCX, or TXT document.

Ensure the file does not exceed the application or PHP server upload limits.

### Job Import Error

Ensure the URL is a valid HTTPS job posting address.

If the website restricts extraction, use manual job description entry.

## 17. Known Limitations

- AI-generated scores and feedback may vary between requests.
- AI recommendations may occasionally contain unsupported assumptions.
- Limited bias testing cannot establish complete fairness.
- Some websites restrict job description extraction.
- Gemini API availability and usage limits may affect requests.
- Free-tier AI processing introduces privacy considerations.
- Privacy warnings do not automatically prevent sensitive data submission.
- Authenticator verification depends on correct enrollment and synchronized device clocks.
- The application requires additional review before production deployment.

## 18. Version Control

The project is maintained using Git and GitHub.

Repository:

https://github.com/zkim2023/Career_Coach

The repository is private and requires authorized access.

Sensitive configuration files are excluded using .gitignore.

Composer dependencies can be restored using composer install.

## 19. Conclusion

The AI Career Coach & CV Reviewer integrates frontend development, PHP backend programming, MySQL database management, secure authentication, JavaScript functionality, and generative AI.

The application demonstrates a complete resume analysis workflow, including account management, resume uploads, job description imports, AI feedback, and saved analysis history.

Security controls, responsible AI notices, and documented testing support the application's academic objectives.

The project was developed for the Web Programming II course as a local educational application.