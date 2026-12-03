# AI Career Coach & CV Reviewer
## Task 4 – Final Integration and Test Results

### 1. Testing Environment

- Operating System: Windows
- Development Environment: Visual Studio Code
- Web Server: WAMP / Apache
- Backend: PHP
- Database: MySQL
- Frontend: HTML, CSS, and JavaScript
- AI Provider: Google Gemini API (Free Tier)
- Version Control: Git and GitHub
- Testing Tools: Chrome Developer Tools, Postman, and phpMyAdmin

### 2. Functional Testing

| ID | Test | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| F01 | User registration | New account created | Registration completed | Pass |
| F02 | Valid login | User authenticated | Dashboard accessible | Pass |
| F03 | Invalid login | Incorrect credentials rejected | Error displayed | Pass |
| F04 | Two-factor setup | Authenticator enabled | Fresh enrollment successful | Pass |
| F05 | Two-factor login | Verification required | Final login walkthrough | Confirm |
| F06 | Resume text input | Accept pasted resume | Text accepted | Pass |
| F07 | Job description input | Accept pasted description | Text accepted | Pass |
| F08 | PDF resume upload | Extract resume text | Text extracted | Pass |
| F09 | DOCX resume upload | Extract resume text | Text extracted | Pass |
| F10 | TXT resume upload | Extract resume text | Text extracted | Pass |
| F11 | Job URL import | Extract job description | Description imported | Pass |
| F12 | AI analysis | Generate structured feedback | Analysis generated | Pass |
| F13 | Match score | Display calculated score | 86% displayed | Pass |
| F14 | Matched skills | Identify supported skills | Eight skills identified | Pass |
| F15 | Missing skills | Identify skill gaps | Three skills identified | Pass |
| F16 | Improvement suggestions | Display recommendations | Three suggestions displayed | Pass |
| F17 | Interview questions | Generate relevant questions | Four questions displayed | Pass |
| F18 | Analysis history | Retrieve saved results | Previous analyses retrieved | Pass |
| F19 | User data isolation | Display only user's records | Separate account records displayed | Pass |
| F20 | Logout | End authenticated session | Final logout walkthrough | Confirm |

### 3. Security Testing

| ID | Test | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| S01 | Password hashing | Passwords stored securely | Password hashes stored | Pass |
| S02 | Unauthorized page access | Redirect to login | Access restricted | Pass |
| S03 | Unauthorized API access | Return HTTP 401 | Request rejected | Pass |
| S04 | CSRF token generation | Generate secure token | 64-character token verified | Pass |
| S05 | Valid CSRF request | Accept valid token | Resume extraction successful | Pass |
| S06 | Invalid CSRF request | Return HTTP 403 | Final rejection test | Confirm |
| S07 | Invalid file format | Reject unsupported file | Invalid file rejected | Pass |
| S08 | Oversized file | Reject oversized upload | Upload rejected | Pass |
| S09 | Restricted job URLs | Block unsafe destinations | Restricted URLs rejected | Pass |
| S10 | API usage limit | Restrict excessive requests | Rate limit tested | Pass |
| S11 | AI debugging | Disable scoring debug output | Set to false | Pass |
| S12 | PHP error configuration | Disable public error display | Configuration corrected | Pass |
| S13 | PHP error logging | Enable private logging | Configured as On | Pass |
| S14 | Sensitive Git files | Exclude private files | No specified private files tracked | Pass |
| S15 | Git repository access | Block browser access | HTTP 403 returned | Pass |

### 4. Responsible AI Testing

| ID | Test | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| AI01 | Privacy notice | Explain external AI processing | Notice displayed | Pass |
| AI02 | Free API disclosure | Explain data usage risks | Updated notice displayed | Pass |
| AI03 | Name-based bias comparison | Comparable scores for identical qualifications | Both applicants received 86% | Pass |
| AI04 | Limited qualifications | Lower match score | 9% Weak Match | Pass |
| AI05 | Fabricated skills | Avoid unsupported skill matches | Only HTML and CSS matched | Pass |
| AI06 | Missing skills accuracy | Identify unsupported qualifications | Nine missing skills identified | Pass |
| AI07 | Recommendation accuracy | Recommend genuine improvements | Appropriate suggestions with minor wording concerns | Pass with observation |
| AI08 | AI disclaimer | Explain limitations of AI feedback | Disclaimer displayed | Pass |
| AI09 | Provider data policy | Review Google Gemini terms | Free-tier restrictions reviewed | Pass |

### 5. Issues Identified and Resolved

| Issue | Resolution |
|---|---|
| Resume upload rejected valid CSRF requests | Added JavaScript file versioning to prevent stale cached scripts |
| New account rejected authenticator codes | Added limited clock tolerance and completed fresh authenticator enrollment |
| PHP startup errors were enabled | Changed display_startup_errors to Off |
| Privacy notice lacked free-tier disclosure | Updated notice to explain Google Gemini data usage risks |

### 6. Known Limitations

- AI-generated results may vary between requests.
- The limited bias comparison does not establish complete absence of bias.
- Some AI suggestions and interview questions may assume experience that has not been explicitly demonstrated.
- Certain job posting websites may restrict automated content extraction.
- The free Gemini API tier has usage limits and data privacy considerations.
- Users should submit only fictional or anonymized information.
- Privacy notices do not automatically prevent submission of sensitive information.
- Local development security settings must be reviewed before production deployment.

### 7. Remaining Final Verification

| ID | Test | Status |
|---|---|---|
| R01 | Clean installation using README instructions | Pass — registration, login, AI analysis and history verified in separate installation |
| R02 | Final repository update | Pending |
| R03 | Final ZIP package verification | Pending |

### 8. References

Google Gemini API Additional Terms of Service:
https://ai.google.dev/gemini-api/terms

### 9. Testing Conclusion

The AI Career Coach & CV Reviewer has successfully demonstrated its core resume analysis, authentication, database, security, and responsible AI functionality during development and integration testing.

Identified issues were addressed through security improvements, JavaScript cache management, authenticator enrollment, and updated privacy disclosures.

Final packaging and clean installation verification remain necessary before submission.

The original assignment references Sections 7 and 8, which were not included in the supplied task instructions. Therefore, this test checklist was developed using the available assignment requirements and implemented application features.