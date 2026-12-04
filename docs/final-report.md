# AI Career Coach & CV Reviewer
## Final Project Report

**Student:** Zachary Kim  
**Institution:** Curry College  
**Course:** Web Programming II  
**Project Type:** Individual Project  
**Semester:** Fall 2026

## 1. Executive Summary

The AI Career Coach & CV Reviewer is a web-based application designed to help users evaluate their resumes against job descriptions using artificial intelligence. The application identifies relevant qualifications, calculates a match score, highlights missing skills, provides career recommendations, and generates potential interview questions.

The project combines frontend development, PHP backend programming, MySQL database management, user authentication, session management, API integration, and responsible AI practices into one integrated application.

## 2. Project Objectives

The primary objectives of this project were to:

- Develop a responsive and user-friendly web application.
- Implement secure user registration and authentication.
- Integrate an external generative AI API.
- Analyze resumes against job descriptions.
- Generate meaningful career improvement recommendations.
- Store and retrieve previous analysis results.
- Apply security and responsible AI practices.
- Provide documentation for installation and maintenance.

## 3. Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Webpage structure |
| CSS3 | Styling and responsive design |
| JavaScript | Client-side validation and interaction |
| PHP | Backend programming and application logic |
| MySQL | Database management |
| PDO | Prepared database queries |
| Google Gemini API | AI-powered resume analysis |
| Composer | PHP dependency management |
| OTPHP | Authenticator-based two-factor authentication |
| PHPWord | DOCX resume extraction |
| PDF Parser | PDF resume extraction |
| WAMP | Local development environment |
| Visual Studio Code | Source code development |
| Git and GitHub | Version control |
| Postman | API testing |
| phpMyAdmin | Database administration |

## 4. System Architecture

The application uses a layered architecture consisting of four major components.

### Presentation Layer

The presentation layer contains the homepage, registration page, login page, dashboard, resume analysis page, and analysis history page. HTML, CSS, and JavaScript provide the user interface and interactive functionality.

### Application Layer

PHP handles authentication, input validation, session management, file processing, job description importing, AI requests, scoring, and application logic.

### Data Layer

MySQL stores user accounts, analysis results, and API usage records. PDO prepared statements are used for database operations.

### External AI Service

The Google Gemini API processes resume and job description information and generates structured analysis data. PHP validates the returned information and calculates the final match score.

## 5. Project Development

### Task 1 — Frontend Development

The first task focused on designing and implementing the application's user interface.

Completed features included:

- Responsive homepage.
- Registration and login forms.
- Resume and job description input forms.
- Navigation menu.
- Character counters.
- Loading indicators.
- Sample analysis results.
- Mobile-friendly layouts.

### Task 2 — Backend and Authentication

The second task introduced PHP programming and MySQL database integration.

Completed features included:

- User registration.
- Email and password validation.
- Secure password hashing.
- User login and logout.
- PHP sessions and cookies.
- Protected application pages.
- Database connectivity.
- Storage of analysis results.

### Task 3 — Artificial Intelligence Integration

The third task replaced simulated analysis with Google Gemini API integration.

Completed features included:

- Server-side AI API communication.
- Resume and job description comparison.
- Match score calculation.
- Matched and missing skill identification.
- Career improvement recommendations.
- Interview question generation.
- Structured JSON responses.
- API error handling.
- Daily API usage limits.
- Authenticator-based two-factor authentication.

### Task 4 — Final Integration and Testing

The fourth task focused on integrating the application components, improving security, testing functionality, documenting the system, and preparing the final submission.

Major activities included:

- Integration of frontend, backend, database, and AI components.
- Analysis history implementation.
- Resume file upload functionality.
- Job description importing from supported websites.
- CSRF protection for analysis-related API requests.
- Security testing.
- Responsible AI evaluation.
- Database schema preparation.
- GitHub version control.
- Installation documentation.
- Separate installation testing.
- Final project documentation.

## 6. Database Design

The application uses three primary database tables.

### Users

Stores registered user information, including account identifiers, names, email addresses, hashed passwords, registration information, and two-factor authentication settings.

### Analyses

Stores resume text, job description text, match scores, AI-generated results, timestamps, and associated user identifiers.

### Usage Logs

Stores API usage information to support monitoring and daily usage restrictions.

Foreign key relationships associate analysis records and usage logs with registered users.

## 7. Artificial Intelligence Implementation

The application communicates with Google Gemini through a server-side PHP integration.

The analysis process consists of the following steps:

1. The user submits a resume and job description.
2. PHP validates the submitted information.
3. The application checks authentication and usage restrictions.
4. The resume and job description are sent to Google Gemini.
5. The AI generates structured analysis information.
6. PHP validates the AI response.
7. The application calculates the match score.
8. The results are displayed and saved to MySQL.

The scoring system uses three primary categories:

| Category | Weight |
|---|---:|
| Skills | 50% |
| Experience | 30% |
| Education | 20% |

The scoring system redistributes weights when applicable categories are absent.

This approach combines AI-generated interpretation with application-controlled scoring rather than relying entirely on an AI-generated percentage.

## 8. Additional Application Features

### Resume File Upload

Users can upload resumes in PDF, DOCX, and TXT formats. The application extracts text and places it into the resume input area.

File validation includes supported file types, file size restrictions, and checks before processing uploaded content.

### Job Description Import

Users can import job descriptions from supported public HTTPS webpages.

The application includes URL validation, restrictions on private network destinations, request timeouts, response size restrictions, and import rate limits.

Manual text entry remains available when a website cannot be imported.

### Analysis History

Registered users can retrieve their previous analysis results through the Analysis History page.

Database queries restrict displayed records to the authenticated user's account.

### Two-Factor Authentication

Users can optionally enable authenticator-based two-factor authentication. The application uses time-based one-time passwords to provide an additional authentication layer.

## 9. Security Implementation

Security measures implemented during development include:

- Password hashing and verification.
- PDO prepared statements.
- Session ID regeneration.
- Session inactivity expiration.
- HttpOnly and SameSite cookie settings.
- Authentication checks on protected pages.
- CSRF protection for analysis-related API requests.
- Server-side input validation.
- File upload restrictions.
- Job import URL and network validation.
- API usage restrictions.
- Encrypted two-factor authentication secrets.
- Server-side API key storage.
- Git exclusion of sensitive configuration files.
- Restricted access to private application directories.
- Safe client-side rendering of analysis results.
- Disabled public PHP error display.

These measures improve application security but do not constitute a comprehensive production security audit.

## 10. Responsible AI

Responsible AI was an important consideration throughout the project.

The application includes notices explaining that AI-generated recommendations may contain inaccuracies and should be reviewed by users.

Users are advised to submit fictional or anonymized resumes and avoid sensitive or confidential information because the application uses an external AI provider.

The AI instructions discourage fabricated qualifications, unsupported experience claims, and consideration of irrelevant personal characteristics.

A limited bias comparison was conducted using equivalent resumes with different names. Both test resumes received a match score of 86%.

A weak-resume test produced a match score of 9%, demonstrating that the application identified substantial qualification gaps.

These tests provide preliminary evidence of appropriate behavior but do not establish that the system is completely unbiased or free from AI-generated inaccuracies.

## 11. Testing and Evaluation

Testing was conducted throughout the development process.

| Test Area | Evaluation |
|---|---|
| Registration and authentication | Account creation and login functionality tested |
| Protected pages | Unauthorized access restrictions tested |
| AI analysis | Successful analysis responses observed |
| Match scoring | Different qualification levels evaluated |
| Database storage | Analysis records saved and retrieved |
| Analysis history | User-specific records verified |
| Resume uploads | PDF, DOCX, and TXT processing tested |
| Job description importing | Supported and restricted URLs tested |
| API usage limits | Usage restrictions evaluated |
| Two-factor authentication | Authenticator enrollment and verification tested |
| Responsible AI | Bias and qualification accuracy evaluated |
| Clean installation | Separate installation configured and registration page restored |
| Responsive design | Mobile layouts evaluated during development |

Detailed testing results, outstanding confirmations, and limitations are recorded in the accompanying final test results document.

## 12. Challenges and Solutions

Several challenges occurred during development.

### AI API Integration

API access and response-handling issues were addressed through provider configuration, structured JSON responses, validation, and error handling.

### Authentication and Two-Factor Authentication

Authentication challenges were addressed through session management, verification logic, and fresh authenticator enrollment when necessary.

### File Processing

Different resume formats required additional PHP libraries and file validation procedures.

### CSRF Protection

An issue involving outdated cached JavaScript was addressed by adding version information to the JavaScript file URL.

### Clean Installation

A missing two-factor authentication encryption key prevented the registration page from loading in the separate installation. Generating the required local encryption key resolved the issue.

The separate installation also required adjustments to the application folder paths and database configuration.

## 13. Project Limitations

The current application has the following limitations:

- AI responses may vary between identical requests.
- AI-generated recommendations require human review.
- Some websites restrict automated job description importing.
- Resume extraction quality depends on document formatting.
- Scanned PDFs may require additional text recognition functionality.
- The free AI API tier has usage and data-handling limitations.
- Two-factor authentication recovery codes are not currently implemented.
- Production deployment would require additional security, privacy, and infrastructure evaluation.
- The limited bias tests cannot establish comprehensive fairness.

## 14. Future Improvements

Potential future improvements include:

- AI-powered resume rewriting.
- Personalized career development plans.
- Additional resume templates.
- Improved accessibility.
- Expanded automated testing.
- Two-factor authentication recovery options.
- User-controlled analysis deletion.
- Improved AI scoring consistency.
- Production HTTPS deployment.
- Expanded privacy and data management controls.

## 15. Individual Contribution

This project was completed individually by Zachary Kim.

All project development responsibilities were handled by the student, including frontend implementation, backend programming, database design, AI integration, authentication, security improvements, testing, troubleshooting, version control, and documentation.

AI-assisted development guidance was used during implementation and troubleshooting.

A separate contribution log provides additional details about the work completed during each project task.

## 16. Project Deliverables

The final submission package is intended to include:

- Application source code.
- Database schema.
- README installation instructions.
- AI implementation documentation.
- Security and functional testing documentation.
- Screenshot evidence.
- Final project report.
- Individual contribution log.
- Presentation slides.
- GitHub repository reference.
- Final project ZIP archive.

GitHub repository:

https://github.com/zkim2023/Career_Coach

## 17. Conclusion

The AI Career Coach & CV Reviewer demonstrates the integration of web programming, database management, authentication, and generative artificial intelligence within a practical application.

The project provides users with resume evaluation, skill gap identification, career recommendations, interview preparation, and access to previous analysis results.

Through the four development tasks, the application progressed from a frontend prototype into an integrated AI-powered web application with database storage, security controls, and supporting documentation.

The project demonstrates practical knowledge of the technologies and development concepts covered in Web Programming II.