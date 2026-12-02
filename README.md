# AI Career Coach & CV Reviewer

**Developer:** Zachary Kim  
**Course:** Web Programming II  
**Submission:** Task 3 – AI Integration, Testing, and Security

## 1. Project Overview

The AI Career Coach & CV Reviewer is a web-based application that analyzes resumes against job descriptions using Google Gemini. It provides personalized feedback to help users improve their resumes and prepare for job interviews.

## 2. Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- Google Gemini API
- WAMP Server
- Composer
- Git
- Session-based authentication
- Authenticator-based two-factor authentication

## 3. Application Features

- User registration and login
- Password hashing
- Session-based authentication
- Two-factor authentication
- AI-powered resume analysis
- Weighted resume match scoring
- Matched and missing skill detection
- CV improvement suggestions
- Practice interview questions
- Job description keyword highlighting
- Skill statistics and percentages
- Suggestion sorting and filtering
- Copy and print results
- Responsive mobile layout
- Database storage and API usage logging
- Daily limit of 10 AI requests per user

## 4. Installation Instructions

1. Install WAMP Server and Composer.
2. Create a folder named Career_Coach inside C:\wamp64\www.
3. Copy the contents of Source_Code into the Career_Coach folder.
4. Start WAMP Server.
5. Open phpMyAdmin and create a database named career_coach_db.
6. Import Database/career_coach_schema.sql into the database.
7. Verify the database connection settings in config/db.php.
8. Open a terminal in the Career_Coach folder and run composer install.
9. Copy config/config.example.php and rename the copy to config.php.
10. Obtain a Google Gemini API key and replace the placeholder in config.php.
11. Generate a private two-factor authentication encryption key.
12. Ensure the required PHP extensions, including cURL, OpenSSL, mbstring and PDO MySQL, are enabled.
13. Download the CA certificate bundle from https://curl.se/ca/cacert.pem and save it as C:\wamp64\cacert.pem.

## 5. Two-Factor Authentication Key Setup

Run the following command from the Career_Coach project directory:

```bash
php -r "file_put_contents('config/2fa_key.php', '<?php return ' . var_export(bin2hex(random_bytes(32)), true) . ';');"
```

Generate this key once during initial installation and keep it private.

## 6. Running the Application

Open the following address in a web browser:

http://127.0.0.1/Career_Coach/public/

Register a new account, log in, and navigate to the Analyze page.

Paste a resume and a job description, then click Analyze Resume to generate AI-powered feedback.

## 7. AI Integration

The application uses Google Gemini through a server-side PHP API helper.

The AI identifies required skills, experience, and education. PHP validates the AI response and calculates the final match score using the following weights:

- Skills: 50%
- Experience: 30%
- Education: 20%

Weights are redistributed when a requirement category is not applicable.

## 8. Security

The application implements password hashing, prepared SQL statements, session protection, two-factor authentication, server-side API key storage, input validation, JSON response validation, prompt injection safeguards, API usage limits, and private directory access restrictions.

Actual API keys and encryption keys are intentionally excluded from the submission.

## 9. Testing and Documentation

The Documentation folder contains:

- ai-prompt.md
- ai-testing.md
- error-handling-tests.md

The Screenshots folder contains evidence of AI analysis, client-side features, API responses, testing, security verification, and database structure.

## 10. Limitations

AI-generated feedback may vary between requests and should be reviewed by the user. Match scores and recommendations are advisory and do not guarantee employment.

The application requires an internet connection and a valid Google Gemini API key. API availability and provider usage limits may affect analysis requests.