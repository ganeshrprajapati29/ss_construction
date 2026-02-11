# SS Construction Website

A professional, responsive website for SS Construction, a leading fabrication and construction services company in the NCR region. The website showcases their comprehensive range of fabrication services including MS fabrication, SS fabrication, aluminum fabrication, porta cabins, PUF panels, and tensile structures.

## 🌟 Features

### Core Functionality
- **Responsive Design**: Fully responsive across all devices (desktop, tablet, mobile)
- **Modern UI/UX**: Clean, professional design using Tailwind CSS
- **Multi-page Website**: Complete website with routing system
- **Contact Forms**: Multiple enquiry forms with email processing
- **SEO Optimized**: Proper meta tags and semantic HTML structure

### Pages Included
- **Home Page**: Hero carousel, services overview, testimonials, FAQ section
- **About Page**: Company information, mission, and vision
- **Services Page**: Detailed service offerings with images and descriptions
- **Gallery Page**: Showcase of completed projects
- **Blog Page**: Industry insights and technical articles
- **Contact Page**: Contact information and enquiry form
- **Client Page**: Client testimonials and partnerships
- **Privacy Policy & Terms of Service**: Legal pages

### Interactive Elements
- **Hero Carousel**: Auto-rotating background images with navigation
- **Mobile Menu**: Responsive hamburger menu for mobile devices
- **FAQ Accordion**: Expandable FAQ section
- **Modal Forms**: Quote request modal
- **Smooth Scrolling**: Navigation between sections
- **Form Validation**: Client-side and server-side form processing

## 🛠️ Technologies Used

### Frontend
- **HTML5**: Semantic markup and structure
- **Tailwind CSS**: Utility-first CSS framework for styling
- **Font Awesome**: Icon library for visual elements
- **JavaScript**: Interactive functionality and animations

### Backend
- **PHP**: Server-side scripting for routing and form processing
- **Email Processing**: PHP mail() function for form submissions

### Development Tools
- **XAMPP/Apache**: Local development server
- **Git**: Version control
- **VS Code**: Code editor

## 📋 Prerequisites

Before running this project, ensure you have:
- **Web Server**: Apache/Nginx or XAMPP/WAMP
- **PHP**: Version 7.4 or higher
- **Browser**: Modern web browser (Chrome, Firefox, Safari, Edge)

## 🚀 Installation

### Method 1: Using XAMPP (Recommended for Windows)

1. **Download and Install XAMPP**
   - Download XAMPP from [apachefriends.org](https://www.apachefriends.org/)
   - Install XAMPP on your system

2. **Clone or Download the Project**
   ```bash
   # If using Git
   git clone [repository-url]
   cd ss-construction-website
   ```

3. **Move to XAMPP Directory**
   - Copy the project folder to `C:\xampp\htdocs\`
   - Rename the folder to `ss-construction` (or your preferred name)

4. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

5. **Access the Website**
   - Open your browser
   - Navigate to: `http://localhost/ss-construction/`

### Method 2: Using Apache/Nginx

1. **Clone the Repository**
   ```bash
   git clone [repository-url]
   cd ss-construction-website
   ```

2. **Move to Web Root**
   - Copy files to your web server's document root
   - For Apache: `/var/www/html/`
   - For Nginx: `/usr/share/nginx/html/`

3. **Set Permissions**
   ```bash
   sudo chown -R www-data:www-data /var/www/html/ss-construction
   sudo chmod -R 755 /var/www/html/ss-construction
   ```

4. **Configure Virtual Host** (Optional)
   - Create a virtual host configuration
   - Point document root to the project directory

5. **Access the Website**
   - Navigate to your configured domain or `http://localhost`

## 📖 Usage

### Navigation
- Use the main navigation menu to browse different sections
- Mobile users can access the hamburger menu for navigation
- All internal links are properly configured for smooth navigation

### Contact Forms
- **Home Page Enquiry Form**: Located in the FAQ and Enquiry section
- **Contact Page Form**: Detailed contact form with service selection
- **Quote Modal**: Quick quote request accessible from CTA buttons

### Form Processing
- Forms are processed by `process_form.php`
- Emails are sent to `ssconstructions929@gmail.com`
- Success/error messages are displayed via URL parameters

## 📁 Project Structure

```
ss-construction/
├── index.php                 # Main routing file
├── process_form.php          # Form processing script
├── .htaccess                 # Apache configuration
├── README.md                 # Project documentation
├── tailwind/
│   └── 3.4.17                # Tailwind CSS CDN version
├── images/
│   └── gallery/              # Project gallery images
├── components/
│   ├── navbar.php           # Navigation component
│   └── footer.php           # Footer component
└── pages/
    ├── index.php            # Home page
    ├── about.php            # About page
    ├── services.php         # Services page
    ├── service-detail.php   # Individual service details
    ├── gallery.php          # Project gallery
    ├── blog.php             # Blog listing
    ├── blog-*.php           # Individual blog posts
    ├── clients.php          # Client testimonials
    ├── contact.php          # Contact page
    ├── privacy-policy.php   # Privacy policy
    └── terms-of-service.php # Terms of service
```

## 🎨 Customization

### Styling
- Modify Tailwind CSS classes directly in HTML files
- Update color scheme by changing Tailwind color classes
- Customize fonts and spacing as needed

### Content
- Update company information in respective PHP files
- Modify service descriptions and images
- Add new blog posts following existing structure

### Functionality
- Extend form processing in `process_form.php`
- Add new pages by updating routing in `index.php`
- Modify JavaScript functionality in page scripts

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Development Guidelines
- Follow PHP PSR standards
- Use semantic HTML5 elements
- Maintain responsive design principles
- Test forms and navigation thoroughly

## 📄 License

This project is proprietary software owned by SS Construction.
All rights reserved. Unauthorized copying, modification, or distribution is prohibited.

## 📞 Contact

**SS Construction**
- **Address**: D-59 Lodgy Industrial Park, Bhovapur, Reliance Road, Hapur, UP, India
- **Office**: 162 Gopal Nagar, Opp Hapur More Gurudwara, Ghaziabad, UP, India
- **Phone**: +91 9811225893
- **Email**: rajatfibreglass@gmail.com
- **Website**: [www.ssconstruction.com](https://www.ssconstruction.com)

### Technical Support
For technical issues or development inquiries:
- Create an issue in the repository
- Contact the development team

## 🔄 Version History

- **v1.0.0** (Current)
  - Initial release
  - Complete website with all major pages
  - Responsive design implementation
  - Form processing functionality

## 📝 Notes

- The website uses external CDN links for Tailwind CSS and Font Awesome
- Image assets are hosted on external services (ImgBB, Unsplash)
- Email functionality requires proper server configuration for production use
- Consider implementing a database for dynamic content management in future updates

---

**Built with ❤️ for SS Construction**
#