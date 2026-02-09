<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SS Construction - Leading Fabrication Services in NCR</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    .animate-marquee {
      animation: marquee 20s linear infinite;
    }
    @keyframes marquee {
      0% { transform: translateX(100%); }
      100% { transform: translateX(-100%); }
    }
  </style>
</head>
<body class="min-h-screen bg-white overflow-x-hidden">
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
        <a href="/" class="flex flex-col items-center group">
          <img src="https://i.ibb.co/NdjRt7xr/PNG-FILE.png" alt="SS Construction Logo" class="h-20 w-auto transition-transform duration-300 group-hover:scale-110">
        </a>

        <!-- Desktop Menu -->
        <div class="hidden lg:flex items-center space-x-1">
          <a href="/" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
            Home
            <span class="absolute bottom-1 left-1/2 transform -translate-x-1/2 h-0.5 bg-blue-800 transition-all duration-300 w-0 group-hover:w-8"></span>
          </a>
          <a href="/about.php" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
            About
            <span class="absolute bottom-1 left-1/2 transform -translate-x-1/2 h-0.5 bg-blue-800 transition-all duration-300 w-0 group-hover:w-8"></span>
          </a>
          <a href="/services.php" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
            Services
            <span class="absolute bottom-1 left-1/2 transform -translate-x-1/2 h-0.5 bg-blue-800 transition-all duration-300 w-0 group-hover:w-8"></span>
          </a>
          <a href="/gallery.php" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
            Gallery
            <span class="absolute bottom-1 left-1/2 transform -translate-x-1/2 h-0.5 bg-blue-800 transition-all duration-300 w-0 group-hover:w-8"></span>
          </a>
          <a href="/blog.php" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
            Blog
            <span class="absolute bottom-1 left-1/2 transform -translate-x-1/2 h-0.5 bg-blue-800 transition-all duration-300 w-0 group-hover:w-8"></span>
          </a>
          <a href="/clients.php" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
            Clients
            <span class="absolute bottom-1 left-1/2 transform -translate-x-1/2 h-0.5 bg-blue-800 transition-all duration-300 w-0 group-hover:w-8"></span>
          </a>
          <a href="/contact.php" class="px-4 py-2 text-base font-medium rounded-lg transition-all duration-300 relative group text-gray-700 hover:text-blue-800">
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
        <a href="/" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">Home</a>
        <a href="/about.php" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">About</a>
        <a href="/services.php" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">Services</a>
        <a href="/gallery.php" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">Gallery</a>
        <a href="/blog.php" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">Blog</a>
        <a href="/clients.php" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">Clients</a>
        <a href="/contact.php" class="block px-4 py-3 rounded-lg text-base font-medium transition-all duration-300 text-gray-700 hover:bg-gray-100">Contact</a>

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
  <div class="h-[120px]"></div>

  <!-- Hero Section -->
  <section class="relative h-[77vh] flex items-center justify-center overflow-hidden">
    <!-- Carousel Background Images -->
    <div id="hero-bg-0" class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-100 transition-opacity duration-1000" style="background-image: url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8ZmFicmljYXRpb258ZW58MHx8MHx8fDA%3D');">
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>
    <div id="hero-bg-1" class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000" style="background-image: url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8ZmFicmljYXRpb258ZW58MHx8MHx8fDA%3D');">
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>
    <div id="hero-bg-2" class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-0 transition-opacity duration-1000" style="background-image: url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8ZmFicmljYXRpb258ZW58MHx8MHx8fDA%3D');">
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>

    <!-- Carousel Navigation -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 flex items-center space-x-4">
      <button onclick="changeSlide(-1)" class="bg-white/20 hover:bg-white/30 text-white p-2 rounded-full transition-all duration-300 backdrop-blur-sm">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
          <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
        </svg>
      </button>
      <div class="flex space-x-2">
        <button onclick="setSlide(0)" class="w-3 h-3 rounded-full transition-all duration-300 bg-white"></button>
        <button onclick="setSlide(1)" class="w-3 h-3 rounded-full transition-all duration-300 bg-white/50"></button>
        <button onclick="setSlide(2)" class="w-3 h-3 rounded-full transition-all duration-300 bg-white/50"></button>
      </div>
      <button onclick="changeSlide(1)" class="bg-white/20 hover:bg-white/30 text-white p-2 rounded-full transition-all duration-300 backdrop-blur-sm">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
          <path d="M8.59 16.59L10 18l6-6-6-6-1.41 1.41L13.17 12z"/>
        </svg>
      </button>
    </div>

    <!-- Content -->
    <div class="relative z-10 text-center text-white max-w-4xl mx-auto px-4">
      <h1 id="hero-title" class="text-5xl md:text-7xl font-bold mb-6">Expert Fabrication Solutions</h1>
      <p id="hero-subtitle" class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto">SS Construction delivers high-quality engineering and fabrication services to industrial, commercial, and infrastructure projects.</p>
      <a href="/services.php" class="inline-flex items-center bg-blue-800 text-white px-8 py-4 rounded-full font-semibold text-lg hover:bg-blue-600 transition-colors duration-300 shadow-lg hover:shadow-xl">
        Explore Our Services
        <i class="fas fa-arrow-right ml-2"></i>
      </a>
    </div>
  </section>


  <!-- About Section -->
  <section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid md:grid-cols-2 gap-12 items-center">
        <div>
          <h2 class="text-3xl font-bold text-gray-900 mb-6">About SS Construction</h2>
          <p class="text-gray-600 mb-6">
            With over two decades of experience in industrial fabrication, we specialize in delivering
            precision-engineered solutions that meet the highest standards of quality and performance.
            Operating from Ghaziabad in the NCR region, we serve clients across India and beyond.
          </p>
          <p class="text-gray-600">
            Our state-of-the-art facilities and skilled workforce enable us to tackle complex projects
            across various industries, from aerospace to heavy machinery, providing comprehensive fabrication
            and construction solutions in the NCR region.
          </p>
        </div>
        <div>
          <img src="https://homefirstindia.com/app/uploads/2020/09/construction-2.jpg" alt="Fabrication workshop" class="rounded-lg shadow-lg">
        </div>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Our Services</h2>
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-12">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://5.imimg.com/data5/SELLER/Default/2024/1/374258806/ZK/WB/LF/45887996/ms-fabrication-service.jpg" alt="MS Fabrication" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-cogs text-3xl text-blue-800 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">MS Fabrication Services</h3>
            <p class="text-gray-600 mb-4">Durable, precision-engineered mild steel solutions for industrial, commercial, and infrastructure projects.</p>
            <a href="/service-detail.php?id=ms-fabrication" class="inline-block bg-blue-800 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-600 transition-colors">View More</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://5.imimg.com/data5/SELLER/Default/2025/9/548566635/US/FK/ID/180913938/ms-steel-fabrication-services-500x500.jpg" alt="SS Fabrication" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-tools text-3xl text-blue-800 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">SS Fabrication Services</h3>
            <p class="text-gray-600 mb-4">High-quality stainless steel fabrication for corrosion-resistant and aesthetically refined solutions.</p>
            <a href="/service-detail.php?id=ss-fabrication" class="inline-block bg-blue-800 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-600 transition-colors">View More</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://www.tfgusa.com/wp-content/uploads/2022/08/aluminum-fabrication-tfg-usa-2.jpg" alt="Aluminium Fabrication" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-industry text-3xl text-blue-800 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Aluminium Fabrication Services</h3>
            <p class="text-gray-600 mb-4">Lightweight, durable aluminium solutions for residential, commercial, and industrial applications.</p>
            <a href="/service-detail.php?id=aluminium-fabrication" class="inline-block bg-blue-800 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-600 transition-colors">View More</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://5.imimg.com/data5/SELLER/Default/2022/1/LY/GC/WK/67049544/115-0936-1-500x500.jpg" alt="Porta Cabin" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-shield-alt text-3xl text-blue-800 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Porta Cabin Services</h3>
            <p class="text-gray-600 mb-4">Durable, cost-effective portable structures for site offices, guard cabins, and temporary accommodations.</p>
            <a href="/service-detail.php?id=porta-cabin" class="inline-block bg-blue-800 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-600 transition-colors">View More</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://5.imimg.com/data5/JM/UQ/MY-27278214/puf-roofing-panels-installation-service-500x500.jpg" alt="PUF Panel" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-wrench text-3xl text-blue-800 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">PUF Panel Services</h3>
            <p class="text-gray-600 mb-4">Efficient insulation solutions for cold storage, industrial sheds, warehouses, and prefabricated structures.</p>
            <a href="/services.php" class="inline-block bg-blue-800 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-600 transition-colors">View More</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://www.kavyaroofing.com/wp-content/uploads/2025/03/1-durable-roofing-solutions-for-sports-facilities-by-kavya-roofing.webp" alt="Tensile Structure" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-robot text-3xl text-blue-800 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Tensile Structure Services</h3>
            <p class="text-gray-600 mb-4">Customized tensile structures combining strength, functionality, and contemporary aesthetics.</p>
            <a href="/service-detail.php?id=tensile-structure" class="inline-block bg-blue-800 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-600 transition-colors">View More</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">What Our Clients Say</h2>
      <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <i class="fas fa-quote-left text-blue-800 text-2xl mb-4"></i>
          <p class="text-gray-600 mb-4">Rajat Fabrication has been our trusted partner for over 5 years. Their precision engineering and timely delivery have been crucial to our manufacturing success.</p>
          <div>
            <p class="font-semibold text-gray-900">Rajesh Kumar</p>
            <p class="text-sm text-gray-500">Tata Steel Ltd</p>
          </div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <i class="fas fa-quote-left text-blue-800 text-2xl mb-4"></i>
          <p class="text-gray-600 mb-4">The quality of work and attention to detail from Rajat Fabrication is exceptional. They consistently exceed our expectations and deliver on time.</p>
          <div>
            <p class="font-semibold text-gray-900">Priya Sharma</p>
            <p class="text-sm text-gray-500">Reliance Industries</p>
          </div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <i class="fas fa-quote-left text-blue-800 text-2xl mb-4"></i>
          <p class="text-gray-600 mb-4">Working with Rajat Fabrication has streamlined our production process. Their expertise in custom fabrication has helped us innovate and grow.</p>
          <div>
            <p class="font-semibold text-gray-900">Amit Patel</p>
            <p class="text-sm text-gray-500">Bajaj Auto Ltd</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="relative bg-gradient-to-br from-blue-800 via-blue-600 to-blue-800 text-white overflow-hidden py-16">
    <div class="absolute top-0 left-0 w-full -translate-y-full">
      <svg viewBox="0 0 1200 120" class="w-full h-14 fill-blue-800">
        <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28C270.36,69.92,336.33,42,406.8,37.79c73.64-4.36,147.34,16.88,218,35.26,69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"/>
      </svg>
    </div>
    <div class="relative max-w-3xl mx-auto text-center py-16 px-4">
      <h2 class="text-3xl md:text-4xl font-bold mb-5">Ready to Start Your Project?</h2>
      <p class="text-lg md:text-xl opacity-90 mb-8">Contact us today for a free consultation and quote.</p>
          <button onclick="openQuoteModal()" class="bg-white text-blue-800 px-8 py-3 rounded-full font-semibold shadow-xl hover:bg-gray-100 transition-all duration-300">Get Quote</button>
    </div>
    <div class="absolute bottom-0 left-0 w-full translate-y-full rotate-180">
      <svg viewBox="0 0 1200 120" class="w-full h-14 fill-blue-800">
        <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28C270.36,69.92,336.33,42,406.8,37.79c73.64-4.36,147.34,16.88,218,35.26,69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"/>
      </svg>
    </div>
  </section>

  <!-- FAQ and Enquiry Form Section -->
  <section class="py-12 bg-gray-50" id="enquiry-form">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-2 gap-12">
        <!-- FAQ Section -->
        <div>
          <h2 class="text-3xl font-bold text-gray-900 mb-8">Frequently Asked Questions</h2>
          <div class="space-y-4">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
              <button onclick="toggleFaq(0)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition-colors duration-300">
                <span class="font-semibold text-gray-900">What types of fabrication services do you offer?</span>
                <i id="faq-icon-0" class="fas fa-chevron-down text-primary"></i>
              </button>
              <div id="faq-content-0" class="px-6 pb-4 hidden">
                <p class="text-gray-600 leading-relaxed">We offer comprehensive fabrication services including precision engineering, custom fabrication, industrial assembly, and quality assurance for various industries including aerospace, automotive, and heavy machinery.</p>
              </div>
            </div>
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
              <button onclick="toggleFaq(1)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition-colors duration-300">
                <span class="font-semibold text-gray-900">How long does a typical project take?</span>
                <i id="faq-icon-1" class="fas fa-chevron-down text-primary"></i>
              </button>
              <div id="faq-content-1" class="px-6 pb-4 hidden">
                <p class="text-gray-600 leading-relaxed">Project timelines vary depending on complexity and requirements. Simple components may take 1-2 weeks, while complex assemblies can take several months. We provide detailed timelines during the consultation phase.</p>
              </div>
            </div>
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
              <button onclick="toggleFaq(2)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition-colors duration-300">
                <span class="font-semibold text-gray-900">Do you provide design consultation?</span>
                <i id="faq-icon-2" class="fas fa-chevron-down text-primary"></i>
              </button>
              <div id="faq-content-2" class="px-6 pb-4 hidden">
                <p class="text-gray-600 leading-relaxed">Yes, our experienced engineering team provides design consultation services to optimize your components for manufacturability and performance before fabrication begins.</p>
              </div>
            </div>
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
              <button onclick="toggleFaq(3)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition-colors duration-300">
                <span class="font-semibold text-gray-900">What quality standards do you follow?</span>
                <i id="faq-icon-3" class="fas fa-chevron-down text-primary"></i>
              </button>
              <div id="faq-content-3" class="px-6 pb-4 hidden">
                <p class="text-gray-600 leading-relaxed">We adhere to international quality standards including ISO 9001 certification. All our processes include rigorous testing and quality control to ensure the highest standards of performance and reliability.</p>
              </div>
            </div>
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
              <button onclick="toggleFaq(4)" class="w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 transition-colors duration-300">
                <span class="font-semibold text-gray-900">Do you work with international clients?</span>
                <i id="faq-icon-4" class="fas fa-chevron-down text-primary"></i>
              </button>
              <div id="faq-content-4" class="px-6 pb-4 hidden">
                <p class="text-gray-600 leading-relaxed">Yes, we serve clients globally and have experience with international shipping and compliance requirements. Contact us for details on international project capabilities.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Enquiry Form -->
        <div>
          <h2 class="text-3xl font-bold text-gray-900 mb-8">Get In Touch</h2>
          <div class="bg-white p-8 rounded-lg shadow-lg">
            <form class="space-y-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300" placeholder="Your Name">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300" placeholder="your@email.com">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                <input type="tel" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300" placeholder="ENTER YOUR PHONE NUMBER" maxlength="10">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                <textarea rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300" placeholder="Tell us about your project..."></textarea>
              </div>
              <button type="submit" class="w-full bg-primary text-white py-3 px-6 rounded-lg font-semibold hover:bg-accent transition-colors duration-300">Send Enquiry</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Quote Modal -->
  <div id="quote-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 hidden">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto">
      <div class="p-6">
        <div class="flex justify-between items-center mb-6">
          <h3 class="text-2xl font-bold text-gray-900">Get Quote</h3>
          <button onclick="closeQuoteModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
            <i class="fas fa-times text-2xl"></i>
          </button>
        </div>
        <form class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
            <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Your Name">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input type="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="your@email.com">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
            <input type="tel" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="ENTER YOUR PHONE NUMBER" maxlength="10">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Project Details</label>
            <textarea rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Describe your project requirements..."></textarea>
          </div>
          <button type="submit" class="w-full bg-primary text-white py-3 px-6 rounded-lg font-semibold hover:bg-accent transition-colors duration-300">Submit Enquiry</button>
        </form>
      </div>
    </div>
  </div>

  <?php include '../components/footer.php'; ?>

  <script>
    let currentSlide = 0;
    const slides = [
      {
        title: "Expert Fabrication Solutions",
        subtitle: "SS Construction delivers high-quality engineering and fabrication services to industrial, commercial, and infrastructure projects."
      },
      {
        title: "Durable Construction Structures",
        subtitle: "Specializing in porta cabins, PUF panels, tensile structures, and industrial sheds with precision and safety."
      },
      {
        title: "Precision Engineering Services",
        subtitle: "Advanced fabrication techniques for steel, aluminum, and stainless steel with cutting-edge technology."
      }
    ];

    function changeSlide(direction) {
      currentSlide = (currentSlide + direction + slides.length) % slides.length;
      updateSlide();
    }

    function setSlide(index) {
      currentSlide = index;
      updateSlide();
    }

    function updateSlide() {
      document.getElementById('hero-title').textContent = slides[currentSlide].title;
      document.getElementById('hero-subtitle').textContent = slides[currentSlide].subtitle;

      for (let i = 0; i < slides.length; i++) {
        const bg = document.getElementById(`hero-bg-${i}`);
        const indicator = document.querySelectorAll('.flex.space-x-2 button')[i];
        if (i === currentSlide) {
          bg.classList.remove('opacity-0');
          bg.classList.add('opacity-100');
          indicator.classList.remove('bg-white/50');
          indicator.classList.add('bg-white');
        } else {
          bg.classList.remove('opacity-100');
          bg.classList.add('opacity-0');
          indicator.classList.remove('bg-white');
          indicator.classList.add('bg-white/50');
        }
      }
    }

    function toggleFaq(index) {
      const content = document.getElementById(`faq-content-${index}`);
      const icon = document.getElementById(`faq-icon-${index}`);
      if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
      } else {
        content.classList.add('hidden');
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
      }
    }

    function openQuoteModal() {
      document.getElementById('quote-modal').classList.remove('hidden');
    }

    function closeQuoteModal() {
      document.getElementById('quote-modal').classList.add('hidden');
    }

    // Auto slide change
    setInterval(() => {
      changeSlide(1);
    }, 5000);
  </script>
</body>
</html>
