<?php
// Base URL for links
if (!isset($base)) {
    $base = '/';
}
?>
<footer class="relative text-gray-900 overflow-hidden bg-white">
  <div class="relative max-w-7xl mx-auto px-6 py-6 grid grid-cols-2 md:grid-cols-4 gap-8">
    <!-- Company Section -->
    <div class="text-center md:text-left">
      <!-- Smaller Logo Card -->
      <div class="bg-gray-100 rounded-xl px-3 py-2 inline-flex flex-col items-center shadow-lg mb-4">
        <img src="https://i.ibb.co/NdjRt7xr/PNG-FILE.png" alt="SS Construction Logo" class="h-14 w-auto">
        <h3 class="text-gray-900 font-semibold text-sm mt-1">SS Construction</h3>
      </div>

      <p class="text-gray-600 text-sm leading-relaxed mb-4">
        High-quality fabrication & construction solutions across NCR.
        Precision engineering and industrial infrastructure delivered
        with safety and excellence.
      </p>

      <div class="flex justify-center md:justify-start gap-3">
        <a href="#" class="bg-gray-200 p-2.5 rounded-lg hover:bg-blue-600 hover:text-white transition">
          <i class="fab fa-facebook-f text-gray-700"></i>
        </a>
        <a href="#" class="bg-gray-200 p-2.5 rounded-lg hover:bg-blue-600 hover:text-white transition">
          <i class="fab fa-instagram text-gray-700"></i>
        </a>
        <a href="#" class="bg-gray-200 p-2.5 rounded-lg hover:bg-blue-600 hover:text-white transition">
          <i class="fab fa-linkedin-in text-gray-700"></i>
        </a>
      </div>
    </div>

    <!-- Quick Links -->
    <div>
      <h4 class="text-lg font-semibold mb-4 border-b border-gray-300 pb-1 text-gray-900">Quick Links</h4>
      <ul class="space-y-2 text-gray-600 text-sm">
        <li><a href="<?php echo $base; ?>" class="hover:text-blue-600 transition">→ Home</a></li>
        <li><a href="<?php echo $base; ?>about.php" class="hover:text-blue-600 transition">→ About</a></li>
        <li><a href="<?php echo $base; ?>services.php" class="hover:text-blue-600 transition">→ Services</a></li>
        <li><a href="<?php echo $base; ?>gallery.php" class="hover:text-blue-600 transition">→ Gallery</a></li>
        <li><a href="<?php echo $base; ?>blog.php" class="hover:text-blue-600 transition">→ Blog</a></li>
        <li><a href="<?php echo $base; ?>contact.php" class="hover:text-blue-600 transition">→ Contact</a></li>
         <li><a href="<?php echo $base; ?>privacy-policy.php" class="hover:text-blue-600 transition">→ Privacy Policy</a></li>
        <li><a href="<?php echo $base; ?>terms-of-service.php" class="hover:text-blue-600 transition">→ Terms of Service</a></li>
      </ul>
    </div>

    <!-- Contact Info -->
    <div>
      <h4 class="text-lg font-semibold mb-4 border-b border-gray-300 pb-1 text-gray-900">Contact</h4>
      <div class="space-y-3 text-sm text-gray-600">
        <a href="tel:+919910893764" class="flex items-center gap-3 hover:text-blue-600 transition">
          <i class="fas fa-phone text-blue-600"></i>
          +91 99108 93764
        </a>
        <a href="mailto:ssconstructions929@gmail.com" class="flex items-center gap-3 hover:text-blue-600 transition break-all">
          <i class="fas fa-envelope text-blue-600"></i>
          ssconstructions929@gmail.com
        </a>
        <div class="leading-relaxed">
          <strong>Factory:</strong> D-59 Lodgy Industrial Park, Bhovapur, Reliance Road, Hapur, UP, India<br />
          <strong>Office:</strong> 162 Gopal Nagar, Opp Hapur More Gurudwara, Ghaziabad, UP, India
        </div>
      </div>
    </div>
  </div>

  <!-- Bottom Bar -->
  <div class="border-t border-gray-300 text-center text-gray-500 text-xs py-4">
    © 2026 SS Construction • All rights reserved
  </div>
</footer>
