<?php
// Base URL for links
if (!isset($base)) {
    $base = dirname($_SERVER['SCRIPT_NAME']) . '/';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Our Blog - SS Construction</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="min-h-screen bg-white overflow-x-hidden">
 

  <!-- Hero Section -->
  <section class="relative h-[77vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8ZmFicmljYXRpb258ZW58MHx8MHx8fDA%3D');">
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>
    <div class="relative z-10 text-center text-white max-w-4xl mx-auto px-4">
      <h1 class="text-5xl md:text-7xl font-bold mb-6">Our Blog</h1>
      <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto">Stay updated with the latest trends, technologies, and best practices in industrial fabrication.</p>
    </div>
  </section>

  <!-- Blog Section -->
  <section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">Latest Insights</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
          Stay updated with the latest trends, technologies, and best practices in industrial fabrication.
        </p>
      </div>

      <!-- Category Filter -->
      <div class="flex justify-center mb-8">
        <div class="flex flex-wrap gap-4">
          <button onclick="setCategory('all')" class="px-6 py-2 rounded-full font-medium transition-colors duration-300 bg-primary text-white">All</button>
          <button onclick="setCategory('technology')" class="px-6 py-2 rounded-full font-medium transition-colors duration-300 bg-gray-100 text-gray-700 hover:bg-gray-200">Technology</button>
          <button onclick="setCategory('sustainability')" class="px-6 py-2 rounded-full font-medium transition-colors duration-300 bg-gray-100 text-gray-700 hover:bg-gray-200">Sustainability</button>
          <button onclick="setCategory('industry')" class="px-6 py-2 rounded-full font-medium transition-colors duration-300 bg-gray-100 text-gray-700 hover:bg-gray-200">Industry</button>
        </div>
      </div>

      <!-- Blog Posts Grid -->
      <div id="blog-posts" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 mb-12">
        <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 post-item" data-category="technology">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/09/inner7-1024x467.jpg" alt="The Future of Precision CNC Machining" class="w-full h-40 sm:h-48 object-cover">
          <div class="p-4 md:p-6">
            <div class="flex items-center mb-3">
              <i class="fas fa-tag text-primary mr-2"></i>
              <span class="text-xs md:text-sm text-primary font-medium capitalize">technology</span>
            </div>
            <h3 class="text-lg md:text-xl font-semibold text-gray-900 mb-3 line-clamp-2">The Future of Precision CNC Machining</h3>
            <p class="text-gray-600 mb-4 line-clamp-3 text-sm md:text-base">Exploring the latest advancements in CNC technology and their impact on industrial fabrication.</p>
            <div class="flex items-center justify-between text-xs md:text-sm text-gray-500 mb-4">
              <div class="flex items-center">
                <i class="fas fa-user mr-1"></i>
                <span>Rajesh Kumar</span>
              </div>
              <div class="flex items-center">
                <i class="fas fa-calendar mr-1"></i>
                <span>Jan 15, 2024</span>
              </div>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-xs md:text-sm text-gray-500">5 min read</span>
            <a href="<?php echo $base; ?>blog-future-of-precision-cnc-machining.php" class="text-primary hover:text-accent font-medium flex items-center transition-colors duration-300 text-sm md:text-base">
                Read More
                <i class="fas fa-arrow-right ml-1"></i>
              </a>
            </div>
          </div>
        </article>
        <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 post-item" data-category="sustainability">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/09/pre-engineering-building-services-500x500-1.webp" alt="Sustainable Manufacturing Practices" class="w-full h-40 sm:h-48 object-cover">
          <div class="p-4 md:p-6">
            <div class="flex items-center mb-3">
              <i class="fas fa-tag text-primary mr-2"></i>
              <span class="text-xs md:text-sm text-primary font-medium capitalize">sustainability</span>
            </div>
            <h3 class="text-lg md:text-xl font-semibold text-gray-900 mb-3 line-clamp-2">Sustainable Manufacturing Practices</h3>
            <p class="text-gray-600 mb-4 line-clamp-3 text-sm md:text-base">How modern fabrication techniques are reducing environmental impact and promoting sustainability.</p>
            <div class="flex items-center justify-between text-xs md:text-sm text-gray-500 mb-4">
              <div class="flex items-center">
                <i class="fas fa-user mr-1"></i>
                <span>Priya Sharma</span>
              </div>
              <div class="flex items-center">
                <i class="fas fa-calendar mr-1"></i>
                <span>Jan 10, 2024</span>
              </div>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-xs md:text-sm text-gray-500">4 min read</span>
            <a href="<?php echo $base; ?>blog-sustainable-manufacturing-practices.php" class="text-primary hover:text-accent font-medium flex items-center transition-colors duration-300 text-sm md:text-base">
                Read More
                <i class="fas fa-arrow-right ml-1"></i>
              </a>
            </div>
          </div>
        </article>
        <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 post-item" data-category="industry">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/02/Picture10-e1709242387516.png" alt="Industry 4.0: Automation in Fabrication" class="w-full h-40 sm:h-48 object-cover">
          <div class="p-4 md:p-6">
            <div class="flex items-center mb-3">
              <i class="fas fa-tag text-primary mr-2"></i>
              <span class="text-xs md:text-sm text-primary font-medium capitalize">industry</span>
            </div>
            <h3 class="text-lg md:text-xl font-semibold text-gray-900 mb-3 line-clamp-2">Industry 4.0: Automation in Fabrication</h3>
            <p class="text-gray-600 mb-4 line-clamp-3 text-sm md:text-base">The role of automation and smart technologies in modern industrial fabrication processes.</p>
            <div class="flex items-center justify-between text-xs md:text-sm text-gray-500 mb-4">
              <div class="flex items-center">
                <i class="fas fa-user mr-1"></i>
                <span>Amit Patel</span>
              </div>
              <div class="flex items-center">
                <i class="fas fa-calendar mr-1"></i>
                <span>Jan 5, 2024</span>
              </div>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-xs md:text-sm text-gray-500">6 min read</span>
            <a href="<?php echo $base; ?>blog-industry-4-0-automation.php" class="text-primary hover:text-accent font-medium flex items-center transition-colors duration-300 text-sm md:text-base">
                Read More
                <i class="fas fa-arrow-right ml-1"></i>
              </a>
            </div>
          </div>
        </article>
        <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 post-item" data-category="technology">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/02/Picture4-1.png" alt="Advanced Welding Techniques" class="w-full h-40 sm:h-48 object-cover">
          <div class="p-4 md:p-6">
            <div class="flex items-center mb-3">
              <i class="fas fa-tag text-primary mr-2"></i>
              <span class="text-xs md:text-sm text-primary font-medium capitalize">technology</span>
            </div>
            <h3 class="text-lg md:text-xl font-semibold text-gray-900 mb-3 line-clamp-2">Advanced Welding Techniques</h3>
            <p class="text-gray-600 mb-4 line-clamp-3 text-sm md:text-base">Modern welding methods that improve efficiency and quality in industrial applications.</p>
            <div class="flex items-center justify-between text-xs md:text-sm text-gray-500 mb-4">
              <div class="flex items-center">
                <i class="fas fa-user mr-1"></i>
                <span>Rajesh Kumar</span>
              </div>
              <div class="flex items-center">
                <i class="fas fa-calendar mr-1"></i>
                <span>Dec 28, 2023</span>
              </div>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-xs md:text-sm text-gray-500">4 min read</span>
            <a href="<?php echo $base; ?>blog-advanced-welding-techniques.php" class="text-primary hover:text-accent font-medium flex items-center transition-colors duration-300 text-sm md:text-base">
                Read More
                <i class="fas fa-arrow-right ml-1"></i>
              </a>
            </div>
          </div>
        </article>
        <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 post-item" data-category="sustainability">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/02/Picture2.png" alt="Reducing Waste in Metal Fabrication" class="w-full h-48 object-cover">
          <div class="p-6">
            <div class="flex items-center mb-3">
              <i class="fas fa-tag text-primary mr-2"></i>
              <span class="text-sm text-primary font-medium capitalize">sustainability</span>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3 line-clamp-2">Reducing Waste in Metal Fabrication</h3>
            <p class="text-gray-600 mb-4 line-clamp-3">Strategies for minimizing material waste and optimizing resource utilization.</p>
            <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
              <div class="flex items-center">
                <i class="fas fa-user mr-1"></i>
                <span>Priya Sharma</span>
              </div>
              <div class="flex items-center">
                <i class="fas fa-calendar mr-1"></i>
                <span>Dec 20, 2023</span>
              </div>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-500">5 min read</span>
              <a href="/blog-reducing-waste-in-metal-fabrication.php" class="text-primary hover:text-accent font-medium flex items-center transition-colors duration-300">
                Read More
                <i class="fas fa-arrow-right ml-1"></i>
              </a>
            </div>
          </div>
        </article>
        <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 post-item" data-category="industry">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/03/2.png" alt="Quality Control in Industrial Production" class="w-full h-40 sm:h-48 object-cover">
          <div class="p-4 md:p-6">
            <div class="flex items-center mb-3">
              <i class="fas fa-tag text-primary mr-2"></i>
              <span class="text-xs md:text-sm text-primary font-medium capitalize">industry</span>
            </div>
            <h3 class="text-lg md:text-xl font-semibold text-gray-900 mb-3 line-clamp-2">Quality Control in Industrial Production</h3>
            <p class="text-gray-600 mb-4 line-clamp-3 text-sm md:text-base">Implementing comprehensive quality assurance systems for consistent output.</p>
            <div class="flex items-center justify-between text-xs md:text-sm text-gray-500 mb-4">
              <div class="flex items-center">
                <i class="fas fa-user mr-1"></i>
                <span>Amit Patel</span>
              </div>
              <div class="flex items-center">
                <i class="fas fa-calendar mr-1"></i>
                <span>Dec 15, 2023</span>
              </div>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-xs md:text-sm text-gray-500">4 min read</span>
            <a href="<?php echo $base; ?>blog-quality-control-in-industrial-production.php" class="text-primary hover:text-accent font-medium flex items-center transition-colors duration-300 text-sm md:text-base">
                Read More
                <i class="fas fa-arrow-right ml-1"></i>
              </a>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>
<!-- Newsletter Section -->
<section class="relative py-24 overflow-hidden bg-[#f8fafc]">

  <!-- SVG Background -->
  <div class="absolute inset-0 opacity-30 pointer-events-none">
    <svg viewBox="0 0 1440 500" class="w-full h-full object-cover">
      <defs>
        <linearGradient id="newsGrad" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#dbeafe"/>
          <stop offset="100%" stop-color="#f1f5f9"/>
        </linearGradient>
      </defs>
      <path fill="url(#newsGrad)"
        d="M0,224L120,218.7C240,213,480,203,720,213C960,224,1200,256,1320,272L1440,288V0H0Z">
      </path>
    </svg>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
      Subscribe to Our Newsletter
    </h2>

    <p class="text-lg md:text-xl text-gray-600 mb-10">
      Stay updated with the latest industry insights and company news.
    </p>

    <!-- Glass Newsletter Box -->
    <div class="max-w-xl mx-auto bg-white/80 backdrop-blur-lg shadow-xl rounded-xl p-3 flex flex-col sm:flex-row gap-3">

      <input type="email"
        placeholder="Enter your email"
        class="flex-1 px-5 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">

      <button
        class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold shadow hover:scale-105 hover:bg-blue-700 transition-all duration-300">
        Subscribe →
      </button>

    </div>

  </div>

</section>


  <?php include '../components/footer.php'; ?>

  <script>
    let currentCategory = 'all';

    function setCategory(category) {
      currentCategory = category;
      filterPosts();
      // Update button styles
      document.querySelectorAll('button[onclick^="setCategory"]').forEach(btn => {
        if (btn.getAttribute('onclick').includes(`'${category}'`)) {
          btn.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
          btn.classList.add('bg-primary', 'text-white');
        } else {
          btn.classList.remove('bg-primary', 'text-white');
          btn.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
        }
      });
    }

    function filterPosts() {
      const posts = document.querySelectorAll('.post-item');
      posts.forEach(post => {
        const category = post.getAttribute('data-category');
        if (currentCategory === 'all' || category === currentCategory) {
          post.style.display = 'block';
        } else {
          post.style.display = 'none';
        }
      });
    }
  </script>
</body>
</html>
