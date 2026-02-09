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
        <a href="<?php echo $base; ?>" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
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
      window.location.href = '<?php echo $base; ?>#enquiry-form';
    }
  }
</script>
