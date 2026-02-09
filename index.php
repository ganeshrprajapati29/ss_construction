<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SS Construction - Expert Fabrication & Construction Services</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="min-h-screen bg-white">
<?php
// Entry point for the website - handles routing
$request_uri = $_SERVER['REQUEST_URI'];

// Remove query string if present
$path = parse_url($request_uri, PHP_URL_PATH);

// Remove leading slash and any base path if needed
$path = ltrim($path, '/');

// URL decode the path to handle spaces
$path = urldecode($path);

// Handle subdirectory base path
$base_path = basename(dirname($_SERVER['SCRIPT_NAME']));
if (strpos($path, $base_path . '/') === 0) {
    $path = substr($path, strlen($base_path) + 1);
} elseif ($path === $base_path || $path === $base_path . '/') {
    $path = '';
}

// Detect base URL for links
$base = dirname($_SERVER['SCRIPT_NAME']) . '/';

// Handle different routes
switch ($path) {
    case '':
    case 'index.php':
        include 'pages/index.php';
        break;
    case 'about':
    case 'about.php':
        include 'pages/about.php';
        break;
    case 'services':
    case 'services.php':
        include 'pages/services.php';
        break;
    case 'service-detail':
    case 'service-detail.php':
        include 'pages/service-detail.php';
        break;
    case 'gallery':
    case 'gallery.php':
        include 'pages/gallery.php';
        break;
    case 'blog':
    case 'blog.php':
        include 'pages/blog.php';
        break;
    case 'clients':
    case 'clients.php':
        include 'pages/clients.php';
        break;
    case 'contact':
    case 'contact.php':
        include 'pages/contact.php';
        break;
    case 'privacy-policy':
    case 'privacy-policy.php':
        include 'pages/privacy-policy.php';
        break;
    case 'terms-of-service':
    case 'terms-of-service.php':
        include 'pages/terms-of-service.php';
        break;
    case 'blog-future-of-precision-cnc-machining':
    case 'blog-future-of-precision-cnc-machining.php':
        include 'pages/blog-future-of-precision-cnc-machining.php';
        break;
    case 'blog-industry-4-0-automation':
    case 'blog-industry-4-0-automation.php':
        include 'pages/blog-industry-4-0-automation.php';
        break;
    case 'blog-advanced-welding-techniques':
    case 'blog-advanced-welding-techniques.php':
        include 'pages/blog-advanced-welding-techniques.php';
        break;
    case 'blog-reducing-waste-in-metal-fabrication':
    case 'blog-reducing-waste-in-metal-fabrication.php':
        include 'pages/blog-reducing-waste-in-metal-fabrication.php';
        break;
    case 'blog-sustainable-manufacturing-practices':
    case 'blog-sustainable-manufacturing-practices.php':
        include 'pages/blog-sustainable-manufacturing-practices.php';
        break;
    case 'blog-quality-control-in-industrial-production':
    case 'blog-quality-control-in-industrial-production.php':
        include 'pages/blog-quality-control-in-industrial-production.php';
        break;
    default:
        // Handle 404 or redirect to home
        include 'pages/index.php';
        break;
}
?>

<!-- Top Marquee -->
<div class="fixed top-0 w-full bg-gradient-to-r from-blue-800 via-blue-500 to-blue-800 border-b border-gray-700 z-50 overflow-hidden">
  <div class="animate-marquee whitespace-nowrap py-3">
    <div class="flex items-center space-x-8 text-sm font-medium text-white">
      <marquee behavior="scroll" direction="left" scrollamount="5">
        Welcome to SS Construction | Leading Fabrication Services in NCR |
        Call us at +91 99108 93764 |
        Email: ssconstructions929@gmail.com
      </marquee>
    </div>
  </div>
</div>

<!-- Main Navbar -->
<nav class="fixed top-10 w-full bg-white z-40 transition-all duration-300 shadow-lg">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-24">
      <!-- Logo -->
      <a href="<?php echo $base; ?>" class="flex flex-col items-center group">
        <img src="https://i.ibb.co/NdjRt7xr/PNG-FILE.png" alt="SS Construction Logo" class="h-20 w-auto transition-transform duration-300 group-hover:scale-110">
      </a>

      <!-- Desktop Menu -->
      <div class="hidden lg:flex items-center space-x-1">
        <a href="./" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
          Home
          <span class="absolute bottom-1 left-1/2 transform -translate-x-1/2 h-0.5 bg-blue-800 transition-all duration-300 w-0 group-hover:w-8"></span>
        </a>
        <a href="<?php echo $base; ?>about.php" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
          About
          <span class="absolute bottom-1 left-1/2 transform -translate-x-1/2 h-0.5 bg-blue-800 transition-all duration-300 w-0 group-hover:w-8"></span>
        </a>
        <a href="<?php echo $base; ?>services.php" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
          Services
          <span class="absolute bottom-1 left-1/2 transform -translate-x-1/2 h-0.5 bg-blue-800 transition-all duration-300 w-0 group-hover:w-8"></span>
        </a>
        <a href="<?php echo $base; ?>gallery.php" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
          Gallery
          <span class="absolute bottom-1 left-1/2 transform -translate-x-1/2 h-0.5 bg-blue-800 transition-all duration-300 w-0 group-hover:w-8"></span>
        </a>
        <a href="<?php echo $base; ?>blog.php" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
          Blog
          <span class="absolute bottom-1 left-1/2 transform -translate-x-1/2 h-0.5 bg-blue-800 transition-all duration-300 w-0 group-hover:w-8"></span>
        </a>
        <a href="<?php echo $base; ?>clients.php" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
          Clients
          <span class="absolute bottom-1 left-1/2 transform -translate-x-1/2 h-0.5 bg-blue-800 transition-all duration-300 w-0 group-hover:w-8"></span>
        </a>
        <a href="<?php echo $base; ?>contact.php" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
          Contact
          <span class="absolute bottom-1 left-1/2 transform -translate-x-1/2 h-0.5 bg-blue-800 transition-all duration-300 w-0 group-hover:w-8"></span>
        </a>
      </div>

      <!-- Desktop CTA Button -->
      <div class="hidden lg:block">
        <button onclick="scrollToEnquiryForm()" class="bg-gradient-to-r from-blue-800 to-blue-500 text-white px-6 py-2.5 rounded-full hover:shadow-xl transition-all duration-300 font-semibold transform hover:scale-105 flex items-center space-x-2">
          <span>Request Quote</span>
          <span class="text-lg">→</span>
        </button>
      </div>

      <!-- Mobile Menu Button -->
      <button onclick="toggleMenu()" class="lg:hidden text-gray-700 hover:text-blue-800 transition-colors p-2" aria-label="Toggle menu">
        <i id="menu-icon" class="fas fa-bars text-2xl"></i>
      </button>
    </div>
  </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="lg:hidden bg-white border-t border-gray-200 overflow-hidden hidden">
      <div class="max-w-7xl mx-auto px-4 py-4 space-y-1">
        <a href="<?php echo $base; ?>" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">Home</a>
        <a href="<?php echo $base; ?>about.php" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">About</a>
        <a href="<?php echo $base; ?>services.php" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">Services</a>
        <a href="<?php echo $base; ?>gallery.php" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">Gallery</a>
        <a href="<?php echo $base; ?>blog.php" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">Blog</a>
        <a href="<?php echo $base; ?>clients.php" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">Clients</a>
        <a href="<?php echo $base; ?>contact.php" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">Contact</a>

      <!-- Mobile Contact Info -->
      <div class="pt-4 mt-4 border-t border-gray-200 space-y-3">
        <a href="tel:+919811225893" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:text-blue-800 transition-colors">
          <i class="fas fa-phone text-blue-800"></i>
          <span class="text-sm font-medium">+91 9811225893</span>
        </a>
        <a href="mailto:rajatfibreglass@gmail.com" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:text-blue-800 transition-colors">
          <i class="fas fa-envelope text-blue-800"></i>
          <span class="text-sm font-medium">rajatfibreglass@gmail.com</span>
        </a>
      </div>

      <!-- Mobile Quote Button -->
      <div class="pt-4">
        <button onclick="scrollToEnquiryForm()" class="w-full bg-gradient-to-r from-blue-800 to-blue-500 text-white px-6 py-3 rounded-full hover:shadow-xl transition-all duration-300 font-semibold">
          Get Free Quote
        </button>
      </div>
    </div>
  </div>
</nav>

<!-- Spacer to prevent content from going under fixed navbar -->
<!-- <div class="h-[120px]"></div> -->

<footer class="relative text-white overflow-hidden bg-[#0b0f19]">
  <!-- Premium SVG Background -->
  <div class="absolute inset-0 opacity-25">
    <svg viewBox="0 0 1440 600" class="w-full h-full object-cover">
      <defs>
        <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#1f2937" stop-opacity="1" />
          <stop offset="100%" stop-color="#111827" stop-opacity="1" />
        </linearGradient>
      </defs>
      <path fill="url(#grad1)" d="M0,320L80,330C160,340,320,360,480,346.7C640,333,800,287,960,272C1120,256,1280,272,1360,280L1440,288V0H0Z"/>
    </svg>
  </div>

  <div class="relative max-w-7xl mx-auto px-6 py-12 grid md:grid-cols-3 gap-8">
    <!-- Company Section -->
    <div class="text-center md:text-left">
      <!-- Smaller Logo Card -->
      <div class="bg-white/95 rounded-xl px-3 py-2 inline-flex flex-col items-center shadow-lg mb-4">
        <img src="https://i.ibb.co/NdjRt7xr/PNG-FILE.png" alt="SS Construction Logo" class="h-14 w-auto">
        <h3 class="text-gray-900 font-semibold text-sm mt-1">SS Construction</h3>
      </div>

      <p class="text-gray-400 text-sm leading-relaxed mb-4">
        High-quality fabrication & construction solutions across NCR.
        Precision engineering and industrial infrastructure delivered
        with safety and excellence.
      </p>

      <div class="flex justify-center md:justify-start gap-3">
        <a href="#" class="bg-gray-800 p-2.5 rounded-lg hover:bg-primary transition">
          <i class="fab fa-facebook-f"></i>
        </a>
        <a href="#" class="bg-gray-800 p-2.5 rounded-lg hover:bg-primary transition">
          <i class="fab fa-instagram"></i>
        </a>
        <a href="#" class="bg-gray-800 p-2.5 rounded-lg hover:bg-primary transition">
          <i class="fab fa-linkedin-in"></i>
        </a>
      </div>
    </div>

    <!-- Quick Links -->
    <div>
      <h4 class="text-lg font-semibold mb-4 border-b border-gray-700 pb-1">Quick Links</h4>
      <ul class="space-y-2 text-gray-400 text-sm">
        <li><a href="<?php echo $base; ?>" class="hover:text-white transition">→ Home</a></li>
        <li><a href="<?php echo $base; ?>about.php" class="hover:text-white transition">→ About</a></li>
        <li><a href="<?php echo $base; ?>services.php" class="hover:text-white transition">→ Services</a></li>
        <li><a href="<?php echo $base; ?>gallery.php" class="hover:text-white transition">→ Gallery</a></li>
        <li><a href="<?php echo $base; ?>blog.php" class="hover:text-white transition">→ Blog</a></li>
        <li><a href="<?php echo $base; ?>contact.php" class="hover:text-white transition">→ Contact</a></li>
        <li><a href="<?php echo $base; ?>privacy-policy.php" class="hover:text-white transition">→ Privacy Policy</a></li>
        <li><a href="<?php echo $base; ?>terms-of-service.php" class="hover:text-white transition">→ Terms of Service</a></li>
      </ul>
    </div>

    <!-- Contact Info -->
    <div>
      <h4 class="text-lg font-semibold mb-4 border-b border-gray-700 pb-1">Contact</h4>
      <div class="space-y-3 text-sm text-gray-400">
        <a href="tel:+919910893764" class="flex items-center gap-3 hover:text-white transition">
          <i class="fas fa-phone"></i>
          +91 99108 93764
        </a>
        <a href="mailto:ssconstructions929@gmail.com" class="flex items-center gap-3 hover:text-white transition break-all">
          <i class="fas fa-envelope"></i>
          ssconstructions929@gmail.com
        </a>
        <div class="flex gap-3">
          <i class="fas fa-map-marker-alt mt-1"></i>
          <span class="leading-relaxed">
            <strong>Factory:</strong> D-59 Lodgy Industrial Park, Bhovapur, Reliance Road, Hapur, UP, India<br />
            <strong>Office:</strong> 162 Gopal Nagar, Opp Hapur More Gurudwara, Ghaziabad, UP, India
          </span>
        </div>
      </div>
    </div>
  </div>

  <!-- Bottom Bar -->
  <div class="border-t border-gray-800 text-center text-gray-500 text-xs py-4">
    © 2026 SS Construction • All rights reserved
  </div>
</footer>

<script>
  function toggleMenu() {
    const menu = document.getElementById('mobile-menu');
    const icon = document.getElementById('menu-icon');
    if (menu.classList.contains('hidden')) {
      menu.classList.remove('hidden');
      icon.classList.remove('fa-bars');
      icon.classList.add('fa-times');
    } else {
      menu.classList.add('hidden');
      icon.classList.remove('fa-times');
      icon.classList.add('fa-bars');
    }
  }

  function scrollToEnquiryForm() {
    const element = document.getElementById('enquiry-form');
    if (element) {
      element.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } else {
      window.location.href = './#enquiry-form';
    }
  }
</script>
