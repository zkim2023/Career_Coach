# AI Career Coach & CV Reviewer
## Task 3 - Error Handling Tests

## 1. Purpose

The purpose of these tests is to verify that the AI
Career Coach application handles invalid requests,
API failures, usage limits, and unauthorized access
without breaking the application.

## 2. AI Connection Error Handling

File: includes/ai.php

The application handles the following errors:

- Connection failures
- Request timeouts
- API authentication failures
- API rate limits
- Temporary service failures
- Unsuccessful HTTP responses

Connection timeout: 10 seconds
Request timeout: 30 seconds

Friendly error messages are provided instead of
displaying raw technical errors.

Result: Implementation verified through code inspection.

## 3. Invalid JSON Response Handling

File: public/api/analyze.php

The application validates AI-generated JSON before
processing or displaying the results.

If the generated response is invalid:

1. The invalid response is rejected.
2. The application retries the AI request once.
3. If both attempts fail, HTTP 502 is returned.
4. A friendly error message is displayed.

Expected error message:

The AI returned an invalid analysis.
Please try again.

Result: Passed in an earlier simulated invalid JSON
test. Current implementation verified through
code inspection.

## 4. Daily AI Usage Limit

Files:
- public/api/analyze.php
- includes/functions.php

Each authenticated user is limited to 10 AI request
attempts per day.

The application checks and reserves usage before
calling the AI provider.

If the daily limit is reached:

HTTP Status: 429 Too Many Requests

Error message:

Daily AI usage limit reached.
Please try again tomorrow.

Result: Passed using a temporary reduced testing
limit. The production limit was restored to 10.

## 5. Invalid JSON Request Handling

File: public/api/analyze.php

Invalid submitted JSON is rejected.

HTTP Status: 400 Bad Request

Error message:

Invalid JSON request.

Result: Implementation verified through code inspection.

## 6. Empty Input Validation

Files:
- public/api/analyze.php
- public/assets/js/app.js

Both the CV and job description are required.

The frontend displays validation messages and red
borders when the required fields are empty.

The backend is configured to reject empty input.

HTTP Status: 400 Bad Request

Backend error message:

CV and job description are required.

Result:
- Frontend runtime test: Passed.
- Backend implementation: Verified through code inspection.

## 7. Unauthorized Page Access

File: public/analyze.php

Unauthenticated users cannot access the protected
resume analysis page.

Testing procedure:

1. Open an Incognito browser window.
2. Navigate to the resume analysis page.
3. Verify that the application redirects to login.php.

Expected result: Redirect to the login page.

Actual result: Successfully redirected to the login page.

Result: Passed.

## 8. Unauthorized API Access

File: public/api/analyze.php

The analysis API requires an authenticated user session.

A POST request was submitted through Chrome Developer
Tools without logging in.

Expected HTTP Status: 401 Unauthorized

Actual HTTP Status: 401 Unauthorized

Response:

{
    "error": "Please log in to analyze your resume."
}

The unauthorized request was successfully rejected.

Result: Passed.

## 9. Testing Summary

| Test | Result |
| --- | --- |
| Connection error handling | Code verified |
| Request timeout handling | Code verified |
| API authentication errors | Code verified |
| API rate limit handling | Code verified |
| Temporary service errors | Code verified |
| Invalid AI-generated JSON | Passed - simulated test |
| Invalid JSON retry | Passed - simulated test |
| Daily usage limit | Passed |
| Invalid submitted JSON | Code verified |
| Empty frontend input | Passed |
| Empty backend input | Code verified |
| Unauthorized page access | Passed |
| Unauthorized API access | Passed |

## 10. Limitations

Code inspection confirms that error handling logic
exists but does not independently prove that every
possible runtime failure is handled correctly.

AI provider failures may vary depending on network
conditions and provider availability.

## 11. Conclusion

The application implements error handling, JSON
validation, authentication protection, request
timeouts, and daily usage limits.

The completed runtime tests demonstrate that the
application rejects unauthorized requests and
handles the tested invalid input and usage limit
conditions appropriately.

The application provides friendly error messages
to improve reliability and the user experience.