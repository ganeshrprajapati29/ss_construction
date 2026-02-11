# Data Flow Diagram (DFD) - SS Construction Website

This document describes the Data Flow Diagram for the SS Construction website, a PHP-based web application for showcasing fabrication and construction services.

## Context Diagram (Level 0)

```
+-------------------+     +-------------------+     +-------------------+
|                   |     |                   |     |                   |
|       User        | --> |  SS Construction  | --> |   Email Server    |
|                   |     |     Website       |     |                   |
+-------------------+     +-------------------+     +-------------------+
                              |
                              |
                              v
                       +-------------------+
                       |                   |
                       |   Web Server      |
                       |   (Apache/XAMPP)  |
                       |                   |
                       +-------------------+
```

### External Entities:
- **User**: Website visitors who browse pages and submit forms
- **Email Server**: External service that receives form submission emails

### Main Process:
- **SS Construction Website**: The web application that processes requests and form data

### Data Stores:
- **Web Server**: Hosts the PHP files and static assets

## Level 1 DFD

```
+-------------------+     +-------------------+     +-------------------+
|                   |     |                   |     |                   |
|       User        | --> |   Routing &       | --> |   Page Content    |
|                   |     |   Navigation      |     |                   |
+-------------------+     +-------------------+     +-------------------+
                              |
                              |
                              v
                       +-------------------+
                       |                   |
                       |  Form Processing  |
                       |                   |
                       +-------------------+
                              |
                              |
                              v
                       +-------------------+
                       |                   |
                       |   Email Server    |
                       |                   |
                       +-------------------+
```

### Processes:

1. **Routing & Navigation**
   - Input: URL requests from User
   - Process: Determine which page to display based on URL path
   - Output: Appropriate page content

2. **Form Processing**
   - Input: Form data from User (contact, enquiry, quote forms)
   - Process: Validate and sanitize form data, send email
   - Output: Email to company, success/error response to User

### Data Flows:

- **URL Request**: User requests specific pages
- **Page Content**: HTML/PHP content served to User
- **Form Data**: User input from contact/enquiry forms
- **Email Notification**: Processed form data sent to company email
- **Response**: Success/error messages back to User

## Level 2 DFD - Form Processing Subsystem

```
+-------------------+     +-------------------+     +-------------------+
|                   |     |                   |     |                   |
|    Form Data      | --> |   Validation &    | --> |  Sanitized Data   |
|                   |     |   Sanitization    |     |                   |
+-------------------+     +-------------------+     +-------------------+
                              |
                              |
                              v
                       +-------------------+
                       |                   |
                       |   Email           |
                       |   Composition     |
                       |                   |
                       +-------------------+
                              |
                              |
                              v
                       +-------------------+
                       |                   |
                       |   Email Sending   |
                       |                   |
                       +-------------------+
                              |
                              |
                              v
                       +-------------------+
                       |                   |
                       |   Response        |
                       |   Generation      |
                       |                   |
                       +-------------------+
```

### Detailed Processes:

1. **Validation & Sanitization**
   - Input: Raw form data
   - Process: Check required fields, clean input data
   - Output: Validated and sanitized data

2. **Email Composition**
   - Input: Sanitized data
   - Process: Format data into HTML email template
   - Output: Formatted email content

3. **Email Sending**
   - Input: Email content and headers
   - Process: Use PHP mail() function to send email
   - Output: Success/failure status

4. **Response Generation**
   - Input: Email sending status
   - Process: Create appropriate response message
   - Output: Redirect with success/error parameters

## Data Dictionary

### Data Elements:

- **URL Request**: String containing requested path (e.g., "/contact", "/services")
- **Page Content**: HTML/PHP content for rendering web pages
- **Form Data**: Array of user input fields (name, email, phone, message, etc.)
- **Sanitized Data**: Cleaned and validated form data
- **Email Content**: HTML-formatted email with form data
- **Response**: HTTP redirect with status parameters

### Data Stores:

- **Web Files**: PHP files, HTML templates, CSS, JavaScript, images
- **Configuration**: Email settings, contact information

## Trust Boundaries

- **User Input**: All form data is considered untrusted and must be validated
- **Email Server**: External service - communication is one-way (outbound only)
- **File System**: Local file access for including PHP files

## Security Considerations

- Form data validation prevents injection attacks
- Email headers are properly set to prevent spoofing
- No sensitive data is stored locally (stateless application)
- HTTPS should be implemented for production deployment

---

**DFD Created**: [11/02/2026]
**Version**: 1.0
