# SS Construction Website - Project Structure

This document provides a detailed overview of the SS Construction website project structure.

## Root Directory

```
ss-construction/
├── index.php                 # Main routing file - handles URL routing and includes appropriate page files
├── process_form.php          # Form processing script - handles contact forms, enquiries, and quote requests
├── .htaccess                 # Apache configuration file - URL rewriting and server configuration
├── README.md                 # Project documentation - installation, usage, and project information
├── project_structure.md      # This file - detailed project structure documentation
```

## Assets and Resources

```
├── tailwind/
│   └── 3.4.17                # Tailwind CSS CDN version reference (external CDN link)
├── images/
│   └── gallery/              # Project gallery images (multiple image files for services and projects)
```

## Components

```
├── components/
│   ├── navbar.php           # Navigation component - main menu, mobile menu, and header
│   └── footer.php           # Footer component - contact info, quick links, and social media
```

## Pages Directory

```
└── pages/
    ├── index.php            # Home page - hero carousel, services overview, testimonials, FAQ
    ├── about.php            # About page - company information, mission, and vision
    ├── services.php         # Services page - detailed service offerings with descriptions
    ├── service-detail.php   # Individual service details - dynamic service information
    ├── gallery.php          # Project gallery - showcase of completed projects
    ├── blog.php             # Blog listing page - industry insights and articles
    ├── blog-advanced-welding-techniques.php           # Blog post: Advanced Welding Techniques
    ├── blog-future-of-precision-cnc-machining.php     # Blog post: Future of Precision CNC Machining
    ├── blog-industry-4-0-automation.php               # Blog post: Industry 4.0 Automation
    ├── blog-quality-control-in-industrial-production.php  # Blog post: Quality Control in Industrial Production
    ├── blog-reducing-waste-in-metal-fabrication.php   # Blog post: Reducing Waste in Metal Fabrication
    ├── blog-sustainable-manufacturing-practices.php   # Blog post: Sustainable Manufacturing Practices
    ├── clients.php          # Client testimonials page - partnerships and client feedback
    ├── contact.php          # Contact page - contact form and company information
    ├── privacy-policy.php   # Privacy policy page - legal compliance
    └── terms-of-service.php # Terms of service page - legal terms and conditions
```

## File Descriptions

### Core Files
- **index.php**: Entry point that handles routing based on URL paths, includes appropriate page files
- **process_form.php**: Processes all form submissions (contact, enquiry, quote) and sends emails

### Component Files
- **navbar.php**: Contains the main navigation menu, mobile hamburger menu, and top marquee
- **footer.php**: Contains footer content with company info, quick links, and contact details

### Page Files
- **pages/index.php**: Home page with hero section, services grid, testimonials, and enquiry form
- **pages/about.php**: Company background and information
- **pages/services.php**: Overview of all fabrication and construction services
- **pages/gallery.php**: Image gallery of completed projects
- **pages/blog.php**: Blog listing with article previews
- **pages/contact.php**: Contact form and company contact information
- **pages/clients.php**: Client testimonials and partnership logos

### Configuration Files
- **.htaccess**: Apache server configuration for URL rewriting and clean URLs

### Documentation
- **README.md**: Comprehensive project documentation
- **project_structure.md**: This detailed structure overview

## Technology Stack

- **Frontend**: HTML5, Tailwind CSS, JavaScript, Font Awesome icons
- **Backend**: PHP (server-side routing and form processing)
- **Server**: Apache/XAMPP compatible
- **Styling**: Utility-first CSS with Tailwind CSS framework

## Directory Notes

- The `images/gallery/` directory contains numerous image files for project showcases
- All PHP files use a consistent structure with base URL calculation for proper linking
- The routing system in `index.php` allows for clean URLs without file extensions
- Forms are processed server-side with email notifications sent to company contacts

---

**Last Updated**: [Current Date]
**Project Version**: 1.0.0
