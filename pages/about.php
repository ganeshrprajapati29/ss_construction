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
  <title>About SS Construction - Leading Fabrication Services in NCR</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="min-h-screen bg-white">
  <?php include '../components/navbar.php'; ?>

  <!-- Hero Section -->
  <section class="relative h-[60vh] sm:h-[70vh] lg:h-[77vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8ZmFicmljYXRpb258ZW58MHx8MHx8fDA%3D');">
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>
    <div class="relative z-10 text-center text-white max-w-4xl mx-auto px-4">
      <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold mb-4 sm:mb-6">About SS Construction</h1>
      <p class="text-lg sm:text-xl md:text-2xl mb-6 sm:mb-8 max-w-2xl mx-auto">Learn more about our company, mission, and vision in the fabrication and construction industry.</p>
    </div>
  </section>

  <!-- Content Sections -->
  <div class="pt-20 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">About SS Construction</h1>
      </div>

      <!-- SS Construction Section -->
      <div class="mb-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">
          <div>
            <div class="bg-white p-8 rounded-xl shadow-lg">
              <div class="flex items-center mb-6">
                <h2 class="text-3xl font-bold text-gray-900">SS Construction</h2>
              </div>
              <div class="space-y-4">
                <p class="text-gray-600 leading-relaxed">SS Construction is a Ghaziabad-based fabrication and construction solutions company, delivering high-quality engineering and fabrication services to industrial, commercial, and infrastructure projects. With a strong foundation in technical expertise and craftsmanship, we specialize in durable, customized, and cost-effective fabrication solutions tailored to client requirements.</p>
                <p class="text-gray-600 leading-relaxed">Our core areas of expertise include MS fabrication, steel fabrication, aluminum fabrication, SS fabrication, porta cabins, PUF panels, tensile structures, fence barricades, and industrial sheds. Backed by a skilled workforce and modern fabrication facilities, we undertake projects of varying scale with precision, safety, and timely execution.</p>
                <p class="text-gray-600 leading-relaxed">As a trusted fabrication service provider, SS Construction is committed to maintaining high standards of quality across all stages of manufacturing and installation. Our porta cabins and PUF panel structures are designed for strength, mobility, and efficiency, making them ideal for site offices, guard cabins, storage units, and temporary accommodations. We also deliver robust tensile structures and parking sheds that combine functionality with modern design aesthetics.</p>
                <p class="text-gray-600 leading-relaxed">Our well-equipped fabrication workshop enables us to handle heavy steel fabrication, welding works, and customized metal structures with accuracy and reliability. Each project is executed using quality raw materials and strict quality-control processes to ensure long-lasting performance.</p>
                <p class="text-gray-600 leading-relaxed">At SS Construction, customer satisfaction is at the core of everything we do. Our ability to understand client needs, provide practical solutions, and deliver consistent results has helped us build long-term relationships across Ghaziabad and the NCR region.</p>
              </div>
            </div>
          </div>
          <div>
            <img src="https://etimg.etb2bimg.com/photo/112152614.cms" alt="SS Construction" class="w-full h-80 object-cover rounded-xl shadow-lg">
          </div>
        </div>
      </div>

      <!-- Our Mission Section -->
      <div class="mb-20 bg-gray-50 py-16">
        <div class="grid md:grid-cols-2 gap-12 items-center">
          <div>
            <img src="https://ipshan.com/wp-content/uploads/2021/11/ipshan-mission.png" alt="Our Mission" class="w-full h-80 object-cover rounded-xl shadow-lg">
          </div>
          <div>
            <div class="bg-white p-8 rounded-xl shadow-lg">
              <div class="flex items-center mb-6">
                <i class="fas fa-lightbulb text-primary text-3xl mr-4"></i>
                <h2 class="text-3xl font-bold text-gray-900">Our Mission</h2>
              </div>
              <div class="space-y-4">
                <p class="text-gray-600 leading-relaxed">To continuously adopt advanced fabrication techniques and innovative engineering practices in order to meet evolving client requirements and deliver reliable, high-quality fabrication solutions with complete customer satisfaction.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Our Vision Section -->
      <div class="mb-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">
          <div>
            <div class="bg-white p-8 rounded-xl shadow-lg">
              <div class="flex items-center mb-6">
                <i class="fas fa-handshake text-primary text-3xl mr-4"></i>
                <h2 class="text-3xl font-bold text-gray-900">Our Vision</h2>
              </div>
              <div class="space-y-4">
                <p class="text-gray-600 leading-relaxed">To be a trusted name in fabrication and construction by delivering strong, durable, and time-tested structures that meet industry standards and exceed client expectations.</p>
              </div>
            </div>
          </div>
          <div>
            <img src="https://www.worldconstructiontoday.com/wp-content/uploads/news/12504/Computer-Vision.jpg" alt="Our Vision" class="w-full h-80 object-cover rounded-xl shadow-lg">
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include '../components/footer.php'; ?>
</body>
</html>
