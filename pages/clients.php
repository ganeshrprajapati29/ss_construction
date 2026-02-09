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
  <title>Our Clients - SS Construction</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    @keyframes scroll {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    .animate-scroll {
      animation: scroll 20s linear infinite;
    }
  </style>
</head>
<body class="min-h-screen bg-white">
  <?php include '../components/navbar.php'; ?>

  <!-- Hero Section -->
  <section class="relative h-[60vh] sm:h-[70vh] lg:h-[77vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8Y2xpZW50c3xlbnwwfHwwfHx8MA%3D%3D');">
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>
    <div class="relative z-10 text-center text-white max-w-4xl mx-auto px-4">
      <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold mb-4 sm:mb-6">Our Clients</h1>
      <p class="text-lg sm:text-xl md:text-2xl mb-6 sm:mb-8 max-w-2xl mx-auto">Trusted by leading companies across industries for quality fabrication and construction services.</p>
    </div>
  </section>
 <!-- Partners Section -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Trusted Partners</h2>
        <p class="text-gray-600">We collaborate with industry leaders to deliver exceptional results</p>
      </div>
      <div class="overflow-hidden">
        <div class="flex animate-scroll">
          <!-- Duplicate the logos for seamless scrolling -->
          <div class="flex space-x-8 min-w-max">
            <img src="https://1000logos.net/wp-content/uploads/2020/06/Bajaj-Logo.png" alt="Partner 1" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCBzIRLX5yiKMNBU6haRHPFNzaSE4iTat5Fg&s" alt="Partner 2" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTuJ3ypQHIn2p-W5-GPJZ3nZeDXoGriCSUojw&s" alt="Partner 3" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://static.startuptalky.com/2021/05/Ambuja-Cement-startuptalky.jpg" alt="Partner 4" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://1000logos.net/wp-content/uploads/2020/06/Bajaj-Logo.png" alt="Partner 5" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCBzIRLX5yiKMNBU6haRHPFNzaSE4iTat5Fg&s" alt="Partner 6" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTuJ3ypQHIn2p-W5-GPJZ3nZeDXoGriCSUojw&s" alt="Partner 7" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://static.startuptalky.com/2021/05/Ambuja-Cement-startuptalky.jpg" alt="Partner 8" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
          </div>
          <!-- Duplicate for seamless loop -->
          <div class="flex space-x-8 min-w-max">
            <img src="https://1000logos.net/wp-content/uploads/2020/06/Bajaj-Logo.png" alt="Partner 1" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCBzIRLX5yiKMNBU6haRHPFNzaSE4iTat5Fg&s" alt="Partner 2" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTuJ3ypQHIn2p-W5-GPJZ3nZeDXoGriCSUojw&s" alt="Partner 3" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://static.startuptalky.com/2021/05/Ambuja-Cement-startuptalky.jpg" alt="Partner 4" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://1000logos.net/wp-content/uploads/2020/06/Bajaj-Logo.png" alt="Partner 5" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCBzIRLX5yiKMNBU6haRHPFNzaSE4iTat5Fg&s" alt="Partner 6" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTuJ3ypQHIn2p-W5-GPJZ3nZeDXoGriCSUojw&s" alt="Partner 7" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
            <img src="https://static.startuptalky.com/2021/05/Ambuja-Cement-startuptalky.jpg" alt="Partner 8" class="h-16 w-auto opacity-70 hover:opacity-100 transition-opacity duration-300">
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Clients Section -->
  <section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
       <!-- Industries Served -->
      <div class="text-center">
        <h3 class="text-2xl font-bold text-gray-900 mb-8">Industries We Serve</h3>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
            <i class="fas fa-industry text-3xl text-primary mb-4"></i>
            <h4 class="text-lg font-semibold text-gray-900 mb-2">Manufacturing</h4>
            <p class="text-gray-600 text-sm">Custom fabrication for production facilities</p>
          </div>
          <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
            <i class="fas fa-building text-3xl text-primary mb-4"></i>
            <h4 class="text-lg font-semibold text-gray-900 mb-2">Construction</h4>
            <p class="text-gray-600 text-sm">Structural steel and building solutions</p>
          </div>
          <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
            <i class="fas fa-cogs text-3xl text-primary mb-4"></i>
            <h4 class="text-lg font-semibold text-gray-900 mb-2">Engineering</h4>
            <p class="text-gray-600 text-sm">Precision engineering services</p>
          </div>
          <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
            <i class="fas fa-shield-alt text-3xl text-primary mb-4"></i>
            <h4 class="text-lg font-semibold text-gray-900 mb-2">Infrastructure</h4>
            <p class="text-gray-600 text-sm">Large-scale infrastructure projects</p>
          </div>
        </div>
      </div>
    </div>
  </section>


<!-- CTA Section -->
<section class="relative py-20 text-white overflow-hidden bg-[#0f172a]">

  <!-- SVG Background Wave -->
  <div class="absolute inset-0 opacity-30 pointer-events-none">
    <svg viewBox="0 0 1440 600" class="w-full h-full object-cover">
      <defs>
        <linearGradient id="ctaGrad" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stop-color="#2563eb"/>
          <stop offset="100%" stop-color="#1e40af"/>
        </linearGradient>
      </defs>
      <path fill="url(#ctaGrad)"
        d="M0,256L80,250.7C160,245,320,235,480,250.7C640,267,800,309,960,304C1120,299,1280,245,1360,218.7L1440,192V0H0Z">
      </path>
    </svg>
  </div>

  <!-- Floating SVG Icons Background -->
  <div class="absolute inset-0 opacity-10 pointer-events-none">
    <svg class="w-full h-full">
      <circle cx="15%" cy="30%" r="40" fill="white"/>
      <circle cx="85%" cy="70%" r="30" fill="white"/>
      <circle cx="50%" cy="15%" r="20" fill="white"/>
      <circle cx="70%" cy="40%" r="25" fill="white"/>
    </svg>
  </div>

  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

    <h2 class="text-3xl md:text-4xl font-bold mb-6">
      Join Our Client Family
    </h2>

    <p class="text-lg md:text-xl mb-8 text-blue-100">
      Experience the SS Construction difference.
      Contact us today for your next project.
    </p>

    <a href="<?php echo $base; ?>contact.php"
       class="inline-block bg-white text-blue-700 px-8 py-3 rounded-full font-semibold shadow-lg hover:scale-105 hover:bg-gray-100 transition-all duration-300">
       Get Started →
    </a>

  </div>

</section>


  <?php include '../components/footer.php'; ?>
</body>
</html>
