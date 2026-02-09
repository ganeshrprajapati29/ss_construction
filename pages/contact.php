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
  <title>Contact Us - SS Construction</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="min-h-screen bg-white">
  <?php include '../components/navbar.php'; ?>

  <!-- Hero Section -->
  <section class="relative h-[60vh] sm:h-[70vh] lg:h-[77vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8Y29udGFjdHxlbnwwfHwwfHx8MA%3D%3D');">
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>
    <div class="relative z-10 text-center text-white max-w-4xl mx-auto px-4">
      <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold mb-4 sm:mb-6">Contact Us</h1>
      <p class="text-lg sm:text-xl md:text-2xl mb-6 sm:mb-8 max-w-2xl mx-auto">Get in touch with our expert team for all your fabrication and construction needs.</p>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Let's Start a Conversation</h2>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">Have a project in mind? We'd love to hear about it. Send us a message and we'll respond as soon as possible.</p>
      </div>
      <div class="grid lg:grid-cols-2 gap-12">
        <!-- Contact Form -->
        <div class="bg-white p-8 rounded-xl shadow-xl border border-gray-100">
          <h3 class="text-2xl font-bold text-gray-900 mb-6">Send us a Message</h3>
          <form action="https://formsubmit.co/ssconstructions929@gmail.com" method="POST" class="space-y-6">
            <input type="hidden" name="_subject" value="New Contact Form Submission - SS Construction">
            <input type="hidden" name="_next" value="<?php echo $base; ?>contact.php?success=1">
            <input type="hidden" name="_captcha" value="false">
            <div class="grid md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                <input type="text" name="First Name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Your first name">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                <input type="text" name="Last Name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Your last name">
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
              <input type="email" name="Email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="your@email.com">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
              <input type="tel" name="Phone" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Enter your phone number" maxlength="10">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Service Type</label>
              <select name="Service Type" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                <option>Select a service</option>
                <option>MS Fabrication</option>
                <option>SS Fabrication</option>
                <option>Aluminium Fabrication</option>
                <option>Porta Cabin</option>
                <option>PUF Panel</option>
                <option>Tensile Structure</option>
                <option>Fence Barricades</option>
                <option>Steel Fabrication</option>
                <option>Other</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
              <textarea name="Message" rows="5" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" placeholder="Tell us about your project..."></textarea>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-700 transition-colors duration-300 shadow-lg hover:shadow-xl">
              Send Message
            </button>
          </form>
        </div>

        <!-- Contact Info -->
        <div class="space-y-8">
          <div>
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Get in Touch</h3>
            <p class="text-gray-600 mb-8">
              Ready to start your project? Our team is here to help you every step of the way.
              Contact us today for a free consultation and quote.
            </p>
          </div>

          <!-- Contact Details -->
          <div class="space-y-6">
            <div class="flex items-start space-x-4">
              <div class="bg-blue-600 text-white p-3 rounded-lg">
                <i class="fas fa-phone text-xl"></i>
              </div>
              <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-1">Phone</h4>
                <p class="text-gray-600">+91 99108 93764</p>
               
              </div>
            </div>

            <div class="flex items-start space-x-4">
              <div class="bg-blue-600 text-white p-3 rounded-lg">
                <i class="fas fa-envelope text-xl"></i>
              </div>
              <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-1">Email</h4>
                <p class="text-gray-600">ssconstructions929@gmail.com</p>
                
              </div>
            </div>

            <div class="flex items-start space-x-4">
              <div class="bg-blue-600 text-white p-3 rounded-lg">
                <i class="fas fa-map-marker-alt text-xl"></i>
              </div>
              <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-1">Office Address</h4>
                <p class="text-gray-600">162 Gopal Nagar, Opp Hapur More<br>Gurudwara, Ghaziabad, UP, India</p>
              </div>
            </div>

            <div class="flex items-start space-x-4">
              <div class="bg-blue-600 text-white p-3 rounded-lg">
                <i class="fas fa-industry text-xl"></i>
              </div>
              <div>
                <h4 class="text-lg font-semibold text-gray-900 mb-1">Factory Address</h4>
                <p class="text-gray-600">D-59 Lodgy Industrial Park, Bhovapur, Reliance Road, Hapur, UP, India</p>
              </div>
            </div>
          </div>

          <!-- Business Hours -->
          <div class="bg-white p-6 rounded-lg shadow-lg border border-gray-100">
            <h4 class="text-lg font-semibold text-gray-900 mb-4">Business Hours</h4>
            <div class="space-y-2 text-sm text-gray-600">
              <div class="flex justify-between">
                <span>Monday - Friday</span>
                <span>9:00 AM - 6:00 PM</span>
              </div>
              <div class="flex justify-between">
                <span>Saturday</span>
                <span>9:00 AM - 4:00 PM</span>
              </div>
              <div class="flex justify-between">
                <span>Sunday</span>
                <span>Closed</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

</body>
</html>
