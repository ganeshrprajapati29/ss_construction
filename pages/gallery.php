<?php
// Base URL for links
if (!isset($base)) {
    $base = dirname(dirname($_SERVER['SCRIPT_NAME'])) . '/';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Gallery - SS Construction</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="min-h-screen bg-white">
  <?php include '../components/navbar.php'; ?>

  <!-- Hero Section -->
  <section class="relative h-[60vh] sm:h-[70vh] lg:h-[77vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('https://www.shutterstock.com/image-photo/construction-engineer-civil-team-work-600nw-2140542901.jpg');">
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>
    <div class="relative z-10 text-center text-white max-w-4xl mx-auto px-4">
      <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold mb-4 sm:mb-6">Our Gallery</h1>
      <p class="text-lg sm:text-xl md:text-2xl mb-6 sm:mb-8 max-w-2xl mx-auto">Explore our portfolio of precision fabrication work, from complex machinery to custom metalwork.</p>
    </div>
  </section>

  <!-- Gallery Section -->
  <section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">Fabrication Showcase</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
          Explore our portfolio of precision fabrication work, from complex machinery to custom metalwork.
        </p>
      </div>

      <!-- Filters and Search -->
      <div class="flex flex-col md:flex-row justify-between items-center mb-8">
        <div class="flex flex-wrap gap-4 mb-4 md:mb-0">
          <button onclick="setFilter('all')" class="px-4 py-2 rounded-full font-medium transition-colors duration-300 bg-primary text-white">All</button>
          <button onclick="setFilter('fabrication')" class="px-4 py-2 rounded-full font-medium transition-colors duration-300 bg-gray-100 text-gray-700 hover:bg-gray-200">Fabrication</button>
          <button onclick="setFilter('machinery')" class="px-4 py-2 rounded-full font-medium transition-colors duration-300 bg-gray-100 text-gray-700 hover:bg-gray-200">Machinery</button>
          <button onclick="setFilter('welding')" class="px-4 py-2 rounded-full font-medium transition-colors duration-300 bg-gray-100 text-gray-700 hover:bg-gray-200">Welding</button>
          <button onclick="setFilter('assembly')" class="px-4 py-2 rounded-full font-medium transition-colors duration-300 bg-gray-100 text-gray-700 hover:bg-gray-200">Assembly</button>
        </div>

        <div class="relative">
          <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
          <input
            type="text"
            id="search-input"
            placeholder="Search projects..."
            onkeyup="filterImages()"
            class="pl-10 pr-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
          >
        </div>
      </div>

      <!-- Gallery Grid -->
      <div id="gallery-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="relative overflow-hidden rounded-lg shadow-lg group cursor-pointer image-item" data-category="fabrication" data-title="Fabrication Work">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/02/Picsart_24-02-21_13-06-59-791.jpg" alt="Fabrication Work" class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
          <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center">
            <div class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <h3 class="text-xl font-semibold mb-2">Fabrication Work</h3>
              <p class="text-sm capitalize">fabrication</p>
            </div>
          </div>
        </div>
        <div class="relative overflow-hidden rounded-lg shadow-lg group cursor-pointer image-item" data-category="machinery" data-title="Industrial Equipment">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/02/Picsart_24-02-21_13-15-59-543.jpg" alt="Industrial Equipment" class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
          <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center">
            <div class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <h3 class="text-xl font-semibold mb-2">Industrial Equipment</h3>
              <p class="text-sm capitalize">machinery</p>
            </div>
          </div>
        </div>
        <div class="relative overflow-hidden rounded-lg shadow-lg group cursor-pointer image-item" data-category="welding" data-title="Welding Techniques">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/02/Picsart_24-02-21_13-13-22-545.jpg" alt="Welding Techniques" class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
          <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center">
            <div class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <h3 class="text-xl font-semibold mb-2">Welding Techniques</h3>
              <p class="text-sm capitalize">welding</p>
            </div>
          </div>
        </div>
        <div class="relative overflow-hidden rounded-lg shadow-lg group cursor-pointer image-item" data-category="assembly" data-title="Assembly Work">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/03/3.png" alt="Assembly Work" class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
          <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center">
            <div class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <h3 class="text-xl font-semibold mb-2">Assembly Work</h3>
              <p class="text-sm capitalize">assembly</p>
            </div>
          </div>
        </div>
        <div class="relative overflow-hidden rounded-lg shadow-lg group cursor-pointer image-item" data-category="fabrication" data-title="Custom Fabrication">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/03/2_20240226_135708_0000-e1710059020974.png" alt="Custom Fabrication" class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
          <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center">
            <div class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <h3 class="text-xl font-semibold mb-2">Custom Fabrication</h3>
              <p class="text-sm capitalize">fabrication</p>
            </div>
          </div>
        </div>
        <div class="relative overflow-hidden rounded-lg shadow-lg group cursor-pointer image-item" data-category="machinery" data-title="Production Line">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/03/2.png" alt="Production Line" class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
          <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center">
            <div class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <h3 class="text-xl font-semibold mb-2">Production Line</h3>
              <p class="text-sm capitalize">machinery</p>
            </div>
          </div>
        </div>
        <div class="relative overflow-hidden rounded-lg shadow-lg group cursor-pointer image-item" data-category="welding" data-title="Structural Welding">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/02/Picture2.png" alt="Structural Welding" class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
          <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center">
            <div class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <h3 class="text-xl font-semibold mb-2">Structural Welding</h3>
              <p class="text-sm capitalize">welding</p>
            </div>
          </div>
        </div>
        <div class="relative overflow-hidden rounded-lg shadow-lg group cursor-pointer image-item" data-category="assembly" data-title="Precision Assembly">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/02/Picture4-1.png" alt="Precision Assembly" class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
          <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center">
            <div class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <h3 class="text-xl font-semibold mb-2">Precision Assembly</h3>
              <p class="text-sm capitalize">assembly</p>
            </div>
          </div>
        </div>
        <div class="relative overflow-hidden rounded-lg shadow-lg group cursor-pointer image-item" data-category="fabrication" data-title="Sheet Metal Work">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/02/Picture10-e1709242387516.png" alt="Sheet Metal Work" class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
          <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center">
            <div class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <h3 class="text-xl font-semibold mb-2">Sheet Metal Work</h3>
              <p class="text-sm capitalize">fabrication</p>
            </div>
          </div>
        </div>
        <div class="relative overflow-hidden rounded-lg shadow-lg group cursor-pointer image-item" data-category="machinery" data-title="Industrial Machinery">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/09/inner7-1024x467.jpg" alt="Industrial Machinery" class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
          <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center">
            <div class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <h3 class="text-xl font-semibold mb-2">Industrial Machinery</h3>
              <p class="text-sm capitalize">machinery</p>
            </div>
          </div>
        </div>
        <div class="relative overflow-hidden rounded-lg shadow-lg group cursor-pointer image-item" data-category="services" data-title="Building Services">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/09/pre-engineering-building-services-500x500-1.webp" alt="Building Services" class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
          <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition-all duration-300 flex items-center justify-center">
            <div class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <h3 class="text-xl font-semibold mb-2">Building Services</h3>
              <p class="text-sm capitalize">services</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Videos Section -->
      <div class="mt-12">
        <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">Featured Videos</h3>
        <div class="grid md:grid-cols-2 gap-8">
          <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="aspect-video">
              <iframe width="100%" height="100%" src="https://www.youtube.com/embed/_JhQ6esaLSc" title="Puff Panel Roofing | Temperature Control Panels | Call: 9811225893" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen class="w-full h-full"></iframe>
            </div>
            <div class="p-4">
              <h4 class="text-lg font-semibold text-gray-900">Puff Panel Roofing | Temperature Control Panels | Call: 9811225893</h4>
            </div>
          </div>
          <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="aspect-video">
              <iframe width="100%" height="100%" src="https://www.youtube.com/embed/_NXeelMMu-o" title="Call +91 98112 25893 for installation | Aluminium Sliding door with mosquito mesh" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen class="w-full h-full"></iframe>
            </div>
            <div class="p-4">
              <h4 class="text-lg font-semibold text-gray-900">Call +91 98112 25893 for installation | Aluminium Sliding door with mosquito mesh</h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

 <!-- CTA Section -->
<section class="relative py-24 overflow-hidden bg-[#f8fafc]">

  <!-- SVG Background -->
  <div class="absolute inset-0 opacity-30 pointer-events-none">
    <svg viewBox="0 0 1440 500" class="w-full h-full object-cover">
      <defs>
        <linearGradient id="ctaSoftGrad" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#dbeafe"/>
          <stop offset="100%" stop-color="#e2e8f0"/>
        </linearGradient>
      </defs>
      <path fill="url(#ctaSoftGrad)"
        d="M0,224L120,218.7C240,213,480,203,720,213C960,224,1200,256,1320,272L1440,288V0H0Z">
      </path>
    </svg>
  </div>

  <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Glass CTA Card -->
    <div class="bg-white/80 backdrop-blur-xl border border-gray-200 rounded-2xl p-12 text-center shadow-xl">

      <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
        Ready for Your Project?
      </h2>

      <p class="text-lg md:text-xl text-gray-600 mb-10 leading-relaxed">
        Let's discuss how we can bring your fabrication vision to life.
      </p>

      <a href="/contact.php"
        class="inline-block bg-blue-600 text-white px-10 py-4 rounded-full font-semibold shadow-lg hover:scale-105 hover:bg-blue-700 transition-all duration-300">
        Get Started →
      </a>

    </div>

  </div>

</section>


  <?php include '../components/footer.php'; ?>

  <script>
    let currentFilter = 'all';
    let searchTerm = '';

    function setFilter(filter) {
      currentFilter = filter;
      filterImages();
      // Update button styles
      document.querySelectorAll('button[onclick^="setFilter"]').forEach(btn => {
        if (btn.getAttribute('onclick').includes(`'${filter}'`)) {
          btn.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
          btn.classList.add('bg-primary', 'text-white');
        } else {
          btn.classList.remove('bg-primary', 'text-white');
          btn.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
        }
      });
    }

    function filterImages() {
      searchTerm = document.getElementById('search-input').value.toLowerCase();
      const items = document.querySelectorAll('.image-item');
      let visibleCount = 0;
      items.forEach(item => {
        const category = item.getAttribute('data-category');
        const title = item.getAttribute('data-title').toLowerCase();
        const matchesFilter = currentFilter === 'all' || category === currentFilter;
        const matchesSearch = title.includes(searchTerm);
        if (matchesFilter && matchesSearch) {
          item.style.display = 'block';
          visibleCount++;
        } else {
          item.style.display = 'none';
        }
      });
      // Show no results message if needed
      const noResults = document.getElementById('no-results');
      if (noResults) {
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
      }
    }
  </script>
</body>
</html>
