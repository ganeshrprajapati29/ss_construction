# Flow Diagrams - SS Construction Website

This document contains various flow diagrams illustrating the user experience and system processes of the SS Construction website.

## User Journey Flow

```mermaid
journey
    title User Journey on SS Construction Website
    section Discovery
        Visit Homepage: 5: User
        Browse Services: 4: User
        Read About Company: 3: User
    section Engagement
        View Gallery: 4: User
        Read Blog Posts: 3: User
        Contact Company: 5: User
    section Conversion
        Submit Enquiry Form: 5: User
        Request Quote: 4: User
        Get Response: 5: User
```

## Page Navigation Flow

```mermaid
flowchart TD
    A[Homepage] --> B[About]
    A --> C[Services]
    A --> D[Gallery]
    A --> E[Blog]
    A --> F[Clients]
    A --> G[Contact]

    B --> A
    C --> H[Service Detail]
    H --> C
    D --> A
    E --> I[Blog Post]
    I --> E
    F --> A
    G --> A

    A --> J[Enquiry Form]
    J --> K[Success/Error]

    A --> L[Quote Modal]
    L --> M[Quote Form]
    M --> N[Success/Error]
```

## Form Submission Process Flow

```mermaid
flowchart TD
    A[User Fills Form] --> B{Form Type?}
    B -->|Contact| C[Contact Form]
    B -->|Enquiry| D[Home Enquiry Form]
    B -->|Quote| E[Quote Modal Form]

    C --> F[Submit to process_form.php]
    D --> F
    E --> F

    F --> G{Validation}
    G -->|Valid| H[Sanitize Data]
    G -->|Invalid| I[Return Error]

    H --> J[Compose Email]
    J --> K[Send Email]
    K --> L{Success?}
    L -->|Yes| M[Redirect with Success]
    L -->|No| N[Redirect with Error]

    I --> O[Display Error Message]
    M --> P[Display Success Message]
    N --> O
```

## Mobile Menu Interaction Flow

```mermaid
stateDiagram-v2
    [*] --> Closed
    Closed --> Open: Click Hamburger
    Open --> Closed: Click Close/X
    Open --> Home: Click Home Link
    Open --> About: Click About Link
    Open --> Services: Click Services Link
    Open --> Gallery: Click Gallery Link
    Open --> Blog: Click Blog Link
    Open --> Clients: Click Clients Link
    Open --> Contact: Click Contact Link

    Home --> [*]
    About --> [*]
    Services --> [*]
    Gallery --> [*]
    Blog --> [*]
    Clients --> [*]
    Contact --> [*]
```

## Hero Carousel Auto-Rotation Flow

```mermaid
flowchart LR
    A[Slide 1] --> B[Wait 5s]
    B --> C{User Interaction?}
    C -->|Yes| D[Reset Timer]
    C -->|No| E[Next Slide]
    E --> F[Slide 2]
    F --> G[Wait 5s]
    G --> H{User Interaction?}
    H -->|Yes| I[Reset Timer]
    H -->|No| J[Next Slide]
    J --> K[Slide 3]
    K --> L[Wait 5s]
    L --> M{User Interaction?}
    M -->|Yes| N[Reset Timer]
    M -->|No| O[Loop to Slide 1]

    D --> A
    I --> F
    N --> K
```

## FAQ Accordion Interaction Flow

```mermaid
flowchart TD
    A[FAQ Section] --> B[Question 1 - Closed]
    A --> C[Question 2 - Closed]
    A --> D[Question 3 - Closed]
    A --> E[Question 4 - Closed]
    A --> F[Question 5 - Closed]

    B --> G{Click?}
    G -->|Yes| H[Open Answer 1]
    G -->|No| B

    H --> I{Click Again?}
    I -->|Yes| B
    I -->|No| H

    C --> J{Click?}
    J -->|Yes| K[Open Answer 2]
    J -->|No| C

    K --> L{Click Again?}
    L -->|Yes| C
    L -->|No| K
```

## Responsive Design Breakpoint Flow

```mermaid
flowchart TD
    A[Screen Size] --> B{Width > 1024px?}
    B -->|Yes| C[Desktop Layout]
    B -->|No| D{Width > 768px?}
    D -->|Yes| E[Tablet Layout]
    D -->|No| F{Width > 640px?}
    F -->|Yes| G[Large Mobile Layout]
    F -->|No| H[Small Mobile Layout]

    C --> I[Full Navigation Menu]
    E --> J[Condensed Navigation]
    G --> K[Hamburger Menu]
    H --> K

    I --> L[Multi-column Services]
    J --> M[Two-column Services]
    K --> N[Single-column Services]
```

## Email Processing Flow

```mermaid
flowchart TD
    A[Form Submitted] --> B[Receive POST Data]
    B --> C[Extract Form Type]
    C --> D{Form Type}
    D -->|contact| E[Process Contact Form]
    D -->|enquiry| F[Process Enquiry Form]
    D -->|quote| G[Process Quote Form]

    E --> H[Set Contact Email Template]
    F --> I[Set Enquiry Email Template]
    G --> J[Set Quote Email Template]

    H --> K[Send Email]
    I --> K
    J --> K

    K --> L{Email Sent?}
    L -->|Success| M[Redirect to Success Page]
    L -->|Failure| N[Redirect to Error Page]

    M --> O[Display Success Message]
    N --> P[Display Error Message]
```

## Search Engine Optimization Flow

```mermaid
flowchart TD
    A[Page Load] --> B[Meta Tags Loaded]
    B --> C[Title Tag]
    B --> D[Description Meta]
    B --> E[Keywords Meta]
    B --> F[Open Graph Tags]

    C --> G[Search Engine Indexing]
    D --> G
    E --> G
    F --> H[Social Media Sharing]

    G --> I[Search Rankings]
    H --> J[Social Engagement]

    I --> K[Organic Traffic]
    J --> L[Referral Traffic]
```

---

## Diagram Explanations

### User Journey Flow
Illustrates the typical path a user takes from discovering the website to converting into a lead through form submissions.

### Page Navigation Flow
Shows how users can navigate between different pages and sections of the website.

### Form Submission Process Flow
Details the backend process of handling form submissions, validation, and email sending.

### Mobile Menu Interaction Flow
Demonstrates the state changes when interacting with the mobile hamburger menu.

### Hero Carousel Auto-Rotation Flow
Shows the automatic slide transition logic with user interaction handling.

### FAQ Accordion Interaction Flow
Illustrates how the expandable FAQ section works.

### Responsive Design Breakpoint Flow
Shows how the layout adapts based on screen size breakpoints.

### Email Processing Flow
Details the server-side email processing for different form types.

### SEO Flow
Shows how meta tags and structured data contribute to search engine optimization.

---

**Flow Diagrams Created**: [11/02/2026]
**Version**: 1.0

