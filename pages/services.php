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
  <title>Our Services - SS Construction</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="min-h-screen bg-white">
  <?php include __DIR__ . '/../components/navbar.php'; ?>

  <!-- Hero Section -->
  <section class="relative h-[77vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8ZmFicmljYXRpb258ZW58MHx8MHx8fDA%3D');">
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>
    <div class="relative z-10 text-center text-white max-w-4xl mx-auto px-4">
      <h1 class="text-5xl md:text-7xl font-bold mb-6">Our Services</h1>
      <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto">High-quality fabrication and construction solutions in Ghaziabad and the NCR region.</p>
    </div>
  </section>

  <!-- Services Section -->
  <section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">What We Offer</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">SS Construction provides high-quality fabrication and construction solutions in Ghaziabad and the NCR region. Our services include MS fabrication, SS fabrication, aluminium fabrication, porta cabins, PUF panels, tensile structures, fence barricades, and steel fabrication, all delivered with precision, safety, and timely execution.</p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://5.imimg.com/data5/SELLER/Default/2024/1/374258806/ZK/WB/LF/45887996/ms-fabrication-service.jpg" alt="MS Fabrication" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-cogs text-3xl text-primary mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">MS Fabrication Services</h3>
            <p class="text-gray-600 mb-4">Durable, precision-engineered mild steel solutions for industrial, commercial, and infrastructure projects.</p>
            <a href="<?php echo $base; ?>service-detail.php?id=ms-fabrication" class="inline-block bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-accent transition-colors">View More</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://5.imimg.com/data5/SELLER/Default/2025/9/548566635/US/FK/ID/180913938/ms-steel-fabrication-services-500x500.jpg" alt="SS Fabrication" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-tools text-3xl text-primary mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">SS Fabrication Services</h3>
            <p class="text-gray-600 mb-4">High-quality stainless steel fabrication for corrosion-resistant and aesthetically refined solutions.</p>
            <a href="<?php echo $base; ?>service-detail.php?id=ss-fabrication" class="inline-block bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-accent transition-colors">View More</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://www.tfgusa.com/wp-content/uploads/2022/08/aluminum-fabrication-tfg-usa-2.jpg" alt="Aluminium Fabrication" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-industry text-3xl text-primary mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Aluminium Fabrication Services</h3>
            <p class="text-gray-600 mb-4">Lightweight, durable aluminium solutions for residential, commercial, and industrial applications.</p>
            <a href="<?php echo $base; ?>service-detail.php?id=aluminium-fabrication" class="inline-block bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-accent transition-colors">View More</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://5.imimg.com/data5/SELLER/Default/2022/1/LY/GC/WK/67049544/115-0936-1-500x500.jpg" alt="Porta Cabin" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-shield-alt text-3xl text-primary mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Porta Cabin Services</h3>
            <p class="text-gray-600 mb-4">Durable, cost-effective portable structures for site offices, guard cabins, and temporary accommodations.</p>
            <a href="<?php echo $base; ?>service-detail.php?id=porta-cabin" class="inline-block bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-accent transition-colors">View More</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://5.imimg.com/data5/JM/UQ/MY-27278214/puf-roofing-panels-installation-service-500x500.jpg" alt="PUF Panel" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-wrench text-3xl text-primary mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">PUF Panel Services</h3>
            <p class="text-gray-600 mb-4">Efficient insulation solutions for cold storage, industrial sheds, warehouses, and prefabricated structures.</p>
            <a href="<?php echo $base; ?>service-detail.php?id=puf-panel" class="inline-block bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-accent transition-colors">View More</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://www.kavyaroofing.com/wp-content/uploads/2025/03/1-durable-roofing-solutions-for-sports-facilities-by-kavya-roofing.webp" alt="Tensile Structure" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-robot text-3xl text-primary mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Tensile Structure Services</h3>
            <p class="text-gray-600 mb-4">Customized tensile structures combining strength, functionality, and contemporary aesthetics.</p>
            <a href="<?php echo $base; ?>service-detail.php?id=tensile-structure" class="inline-block bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-accent transition-colors">View More</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://www.shutterstock.com/image-photo/plastic-metal-temporary-fence-barricade-600nw-2539628271.jpg" alt="Fence Barricades" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-cogs text-3xl text-primary mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Fence Barricades Services</h3>
            <p class="text-gray-600 mb-4">Durable fencing and barricade solutions for safety, security, and controlled access.</p>
            <a href="<?php echo $base; ?>service-detail.php?id=fence-barricades" class="inline-block bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-accent transition-colors">View More</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
          <img src="https://rajatfabrication.com/wp-content/uploads/2024/10/heavy-steel-fabrication-companies-in-delhi-ncr.jpeg" alt="Steel Fabrication" class="w-full h-48 object-cover">
          <div class="p-6">
            <i class="fas fa-tools text-3xl text-primary mb-4"></i>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Steel Fabrication Services</h3>
            <p class="text-gray-600 mb-4">Robust and precision-engineered steel solutions for industrial and infrastructure projects.</p>
            <a href="<?php echo $base; ?>service-detail.php?id=steel-fabrication" class="inline-block bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-accent transition-colors">View More</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Why Choose Our Services Section -->
<section class="relative py-20 bg-gray-50 overflow-hidden">

  <!-- SVG Background -->
  <div class="absolute inset-0 opacity-20 pointer-events-none">
    <svg viewBox="0 0 1440 500" class="w-full h-full object-cover">
      <defs>
        <linearGradient id="whyGrad" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#e0f2fe"/>
          <stop offset="100%" stop-color="#f1f5f9"/>
        </linearGradient>
      </defs>
      <path fill="url(#whyGrad)"
        d="M0,192L120,197.3C240,203,480,213,720,208C960,203,1200,181,1320,170.7L1440,160V0H0Z">
      </path>
    </svg>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="text-center">
      <h2 class="text-3xl font-bold text-gray-900 mb-6">
        Why Choose Our Services?
      </h2>

      <div class="grid md:grid-cols-3 gap-8 mt-12">

        <!-- Card 1 -->
        <div class="bg-white/90 backdrop-blur rounded-xl shadow-lg p-8 text-center hover:-translate-y-2 hover:shadow-2xl transition-all duration-300">
          <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <h3 class="text-2xl font-bold text-gray-900 mb-4">
            20+ Years Experience
          </h3>
          <p class="text-gray-600">
            Two decades of expertise in industrial fabrication
          </p>
        </div>

        <!-- Card 2 -->
        <div class="bg-white/90 backdrop-blur rounded-xl shadow-lg p-8 text-center hover:-translate-y-2 hover:shadow-2xl transition-all duration-300">
          <div class="bg-gradient-to-r from-green-500 to-teal-600 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <h3 class="text-2xl font-bold text-gray-900 mb-4">
            ISO Certified Quality
          </h3>
          <p class="text-gray-600">
            ISO 9001 certified processes and standards
          </p>
        </div>

        <!-- Card 3 -->
        <div class="bg-white/90 backdrop-blur rounded-xl shadow-lg p-8 text-center hover:-translate-y-2 hover:shadow-2xl transition-all duration-300">
          <div class="bg-gradient-to-r from-orange-500 to-red-600 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
          </div>
          <h3 class="text-2xl font-bold text-gray-900 mb-4">
            24/7 Support
          </h3>
          <p class="text-gray-600">
            Round-the-clock technical support and service
          </p>
        </div>

      </div>
    </div>
  </div>
</section>
<!-- CTA Section -->
<section class="relative py-24 overflow-hidden text-white bg-[#0f172a]">

  <!-- SVG Wave Background -->
  <div class="absolute inset-0 opacity-40 pointer-events-none">
    <svg viewBox="0 0 1440 500" class="w-full h-full object-cover">
      <defs>
        <linearGradient id="ctaGrad2" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#2563eb"/>
          <stop offset="100%" stop-color="#1e3a8a"/>
        </linearGradient>
      </defs>
      <path fill="url(#ctaGrad2)"
        d="M0,256L120,245C240,235,480,213,720,224C960,235,1200,277,1320,298.7L1440,320V0H0Z">
      </path>
    </svg>
  </div>

  <!-- Glow Background -->
  <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 via-transparent to-blue-900/20 blur-3xl"></div>

  <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- Glass Card -->
    <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-2xl p-12 text-center shadow-2xl">

      <h2 class="text-3xl md:text-4xl font-bold mb-6">
        Ready to Get Started?
      </h2>

      <p class="text-lg md:text-xl mb-10 text-blue-100 leading-relaxed">
        Contact us today for a free consultation and customized service quote.
      </p>

      <button onclick="openQuoteModal()"
        class="bg-white text-blue-700 px-10 py-4 rounded-full font-semibold shadow-lg hover:scale-105 hover:bg-gray-100 transition-all duration-300">
        Request Quote →
      </button>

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
            <input type="tel" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="+91 98765 43210">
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
    function openQuoteModal() {
      document.getElementById('quote-modal').classList.remove('hidden');
    }

    function closeQuoteModal() {
      document.getElementById('quote-modal').classList.add('hidden');
    }
  </script>
</body>
</html>
