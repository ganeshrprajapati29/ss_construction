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
  <title>Service Details - SS Construction</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="min-h-screen bg-white overflow-x-hidden">
  <?php include __DIR__ . '/../components/navbar.php'; ?>

  <?php
  $services = [
    [
      'id' => 'ms-fabrication',
      'icon' => 'fas fa-cogs',
      'title' => 'MS Fabrication Services',
      'description' => 'Durable, precision-engineered mild steel solutions for industrial, commercial, and infrastructure projects.',
      'details' => 'SS Construction, Ghaziabad is a trusted name in MS fabrication services in Ghaziabad, delivering durable, precision-engineered mild steel solutions for industrial, commercial, and infrastructure projects across the NCR region. With years of hands-on experience, advanced fabrication facilities, and skilled professionals, we provide reliable mild steel fabrication in NCR that meets the highest quality standards. Mild steel is one of the most widely used materials in construction due to its strength, versatility, and cost efficiency. At SS Construction, we use high-grade raw materials to ensure superior durability and long-term performance. Our MS fabrication Ghaziabad services cover the complete process including design, cutting, bending, welding, assembly, surface finishing, and on-site installation. We specialize in a wide range of mild steel fabrication services, including industrial sheds, steel structures, beams, columns, trusses, staircases, platforms, handrails, gates, grills, fencing systems, and structural frameworks. Each fabrication project is executed with strict attention to dimensional accuracy, load-bearing capacity, and safety compliance. Our well-equipped workshop supports heavy MS fabrication and complex structural jobs. Using modern machinery and advanced welding techniques, our team ensures strong joints, precise fabrication, and superior finishing. Every stage of fabrication undergoes rigorous quality checks to maintain consistency and reliability, making us one of the preferred MS fabrication companies in Ghaziabad. Understanding that every project has unique requirements, SS Construction offers customized mild steel fabrication NCR solutions based on client drawings, specifications, and site conditions. We work closely with contractors, engineers, and project managers to ensure seamless coordination and timely execution. Serving Ghaziabad, Noida, Delhi, and surrounding NCR areas, SS Construction is recognized for transparent communication, competitive pricing, and dependable delivery. Whether it is a new construction project, industrial expansion, or replacement of existing steel structures, our MS steel fabrication services in Ghaziabad provide long-lasting and cost-effective results. With a strong focus on quality workmanship, safety, and customer satisfaction, SS Construction continues to set benchmarks in MS fabrication services in NCR. Our commitment to excellence ensures that every mild steel structure we fabricate stands strong and performs reliably under demanding conditions.',
      'features' => ['Precision engineering and fabrication', 'High-quality mild steel materials', 'Custom design and manufacturing', 'Structural integrity testing', 'Corrosion-resistant coatings', 'On-time delivery and installation'],
      'benefits' => ['Cost-effective solutions', 'Durable and long-lasting', 'Customizable to project needs', 'Expert craftsmanship', 'Quality assurance', 'Comprehensive support'],
      'process' => ['Initial consultation and design', 'Material selection and procurement', 'Precision cutting and welding', 'Quality control and testing', 'Surface treatment and finishing', 'Installation and commissioning'],
      'image' => 'https://5.imimg.com/data5/SELLER/Default/2024/1/374258806/ZK/WB/LF/45887996/ms-fabrication-service.jpg',
      'gallery' => ['https://5.imimg.com/data5/SELLER/Default/2024/1/374258806/ZK/WB/LF/45887996/ms-fabrication-service.jpg', 'https://rajatfabrication.com/wp-content/uploads/2024/03/3.png', 'https://rajatfabrication.com/wp-content/uploads/2024/03/2_20240226_135708_0000-e1710059020974.png']
    ],
    [
      'id' => 'ss-fabrication',
      'icon' => 'fas fa-tools',
      'title' => 'SS Fabrication Services',
      'description' => 'High-quality stainless steel fabrication for corrosion-resistant and aesthetically refined solutions.',
      'details' => 'SS Construction, Ghaziabad provides high-quality and precision-driven SS fabrication services in Ghaziabad for industrial, commercial, and architectural applications across the NCR region. With advanced fabrication facilities and a skilled team of stainless steel fabricators, we deliver durable, corrosion-resistant, and aesthetically refined stainless steel solutions tailored to client requirements. Stainless steel is widely preferred for its strength, hygiene, corrosion resistance, and long service life. At SS Construction, we use premium-grade stainless steel to ensure superior performance and long-term reliability. Our SS fabrication Ghaziabad services cover the complete fabrication process including cutting, bending, welding, polishing, assembly, and on-site installation, ensuring accuracy and consistency at every stage. We specialize in a wide range of stainless steel fabrication services, including SS railings, staircases, handrails, gates, grills, canopies, platforms, tanks, industrial frames, cabinets, partitions, fencing, and custom-designed SS structures. Our fabrication solutions are suitable for factories, commercial buildings, hospitals, residential projects, food processing units, and infrastructure developments. Our well-equipped workshop enables us to undertake both light and heavy SS fabrication work with precision. Using modern machinery and advanced welding techniques such as TIG and MIG welding, we ensure strong joints, smooth finishes, and excellent structural integrity. Each project undergoes strict quality inspection to meet industry standards and safety norms, making us a preferred SS fabrication company in Ghaziabad. At SS Construction, we understand that every project has specific functional and design requirements. Therefore, we offer customized stainless steel fabrication NCR solutions based on client drawings, site conditions, and technical specifications. Our team works closely with architects, engineers, and contractors to ensure timely execution and seamless coordination. Serving clients across Ghaziabad, Noida, Delhi, and the NCR region, SS Construction has built a strong reputation for dependable service, competitive pricing, and transparent communication. Whether it is a new installation, renovation, or replacement of existing structures, our SS steel fabrication services in Ghaziabad deliver strength, durability, and visual appeal. With a strong commitment to quality craftsmanship and customer satisfaction, SS Construction continues to set high standards in SS fabrication services in NCR, ensuring every stainless steel structure we fabricate stands the test of time.',
      'features' => ['Corrosion-resistant stainless steel', 'Aesthetic and modern designs', 'Custom fabrication services', 'High durability and strength', 'Precision welding and finishing', 'Versatile applications'],
      'benefits' => ['Long-term corrosion resistance', 'Low maintenance requirements', 'Enhanced aesthetic appeal', 'Strong and reliable structures', 'Customizable designs', 'Professional installation'],
      'process' => ['Design consultation and planning', 'Material sourcing and preparation', 'Precision cutting and shaping', 'Expert welding and assembly', 'Surface polishing and finishing', 'Quality inspection and delivery'],
      'image' => 'https://rajatfabrication.com/wp-content/uploads/2024/03/2_20240226_135708_0000-e1710059020974.png',
      'gallery' => ['https://rajatfabrication.com/wp-content/uploads/2024/03/2_20240226_135708_0000-e1710059020974.png', 'https://rajatfabrication.com/wp-content/uploads/2024/03/3.png', 'https://rajatfabrication.com/wp-content/uploads/2024/02/Picsart_24-02-21_13-06-59-791.jpg']
    ],
    [
      'id' => 'aluminium-fabrication',
      'icon' => 'fas fa-industry',
      'title' => 'Aluminium Fabrication Services',
      'description' => 'Lightweight, durable aluminium solutions for residential, commercial, and industrial applications.',
      'details' => 'SS Construction, Ghaziabad offers high-quality and precision-driven aluminium fabrication services in Ghaziabad for residential, commercial, and industrial applications across the NCR region. With advanced fabrication facilities and a skilled team of professionals, we deliver lightweight, durable, and aesthetically appealing aluminium solutions customized to meet diverse project requirements. Aluminium is widely used in modern construction due to its corrosion resistance, strength-to-weight ratio, low maintenance, and design flexibility. At SS Construction, we use premium-grade aluminium profiles and materials to ensure long-lasting performance and superior finish. Our aluminium fabrication Ghaziabad services cover the complete fabrication process including cutting, bending, machining, welding, assembly, surface treatment, and on-site installation. We specialize in a wide range of aluminium fabrication services, including aluminium doors and windows, partitions, curtain walls, ACP structures, louvers, railings, grills, frames, canopies, skylights, and custom aluminium structures. Our solutions are ideal for commercial buildings, offices, retail spaces, residential projects, factories, and institutional premises. Our well-equipped workshop supports both standard and complex aluminium fabrication NCR projects. Using modern tools, precision machinery, and advanced joining techniques, our team ensures accurate dimensions, smooth finishes, and strong structural integrity. Strict quality checks are conducted at every stage of fabrication to maintain consistency, safety, and performance, making us a reliable aluminium fabrication company in Ghaziabad. At SS Construction, we understand that each project has unique functional and aesthetic requirements. Therefore, we offer customized aluminium fabrication solutions based on architectural drawings, site conditions, and client specifications. Our team works closely with architects, engineers, and contractors to ensure seamless coordination, timely execution, and cost-effective results. Serving clients across Ghaziabad, Noida, Delhi, and the NCR region, SS Construction has earned a reputation for transparent communication, dependable service, and competitive pricing. Whether it is new construction, renovation, or retrofitting work, our aluminium fabrication services in Ghaziabad deliver modern design, durability, and efficiency. With a strong focus on quality craftsmanship, innovation, and customer satisfaction, SS Construction continues to be a preferred choice for aluminium fabrication services in NCR, delivering solutions that combine functionality with contemporary aesthetics.',
      'features' => ['Lightweight yet strong materials', 'Corrosion-resistant properties', 'Modern and sleek designs', 'Energy-efficient solutions', 'Custom fabrication options', 'Easy installation and maintenance'],
      'benefits' => ['Reduced structural load', 'Long-lasting durability', 'Aesthetic versatility', 'Cost-effective over time', 'Environmentally friendly', 'Low maintenance costs'],
      'process' => ['Project assessment and design', 'Material selection and procurement', 'Precision cutting and forming', 'Assembly and joining techniques', 'Surface treatment and coating', 'Final installation and testing'],
      'image' => 'https://www.tfgusa.com/wp-content/uploads/2022/08/aluminum-fabrication-tfg-usa-2.jpg',
      'gallery' => ['https://www.tfgusa.com/wp-content/uploads/2022/08/aluminum-fabrication-tfg-usa-2.jpg', 'https://rajatfabrication.com/wp-content/uploads/2024/03/3.png', 'https://rajatfabrication.com/wp-content/uploads/2024/03/2_20240226_135708_0000-e1710059020974.png']
    ],
    [
      'id' => 'porta-cabin',
      'icon' => 'fas fa-shield-alt',
      'title' => 'Porta Cabin Services',
      'description' => 'Durable, cost-effective portable structures for site offices, guard cabins, and temporary accommodations.',
      'details' => 'SS Construction, Ghaziabad is a reliable provider of high-quality porta cabin services in Ghaziabad, offering durable, cost-effective, and customized portable structures for a wide range of applications across the NCR region. With strong technical expertise and modern manufacturing facilities, we design and deliver porta cabins that meet diverse industrial and commercial requirements. Porta cabins are widely used due to their mobility, quick installation, and flexibility. At SS Construction, our porta cabins are manufactured using premium-grade steel structures, insulated panels, and quality fittings to ensure strength, safety, and long service life. Our porta cabin Ghaziabad solutions are ideal for site offices, guard cabins, labour accommodations, storage units, classrooms, security cabins, and temporary or permanent workspaces. We offer end-to-end porta cabin manufacturing and installation services, including design, fabrication, electrical fittings, insulation, flooring, doors, windows, and interior customization. Each porta cabin is designed to provide comfort, ventilation, and functionality while maintaining high structural standards. Our cabins can be customized in size, layout, and finish to suit specific project needs. Our advanced workshop enables us to handle both standard and large-scale porta cabin projects in NCR efficiently. Using precision fabrication techniques and strict quality-control processes, we ensure that every cabin meets safety norms and performs reliably under different site conditions. As a trusted porta cabin manufacturer in Ghaziabad, we focus on timely delivery and hassle-free installation. At SS Construction, we understand the importance of cost efficiency and project timelines. Our porta cabins are designed for easy relocation, quick assembly, and minimal maintenance, making them a practical solution for construction sites, factories, offices, schools, and infrastructure projects. We also provide options for thermal insulation, weather resistance, and secure locking systems. Serving clients across Ghaziabad, Noida, Delhi, and the NCR region, SS Construction has built a strong reputation for dependable service, transparent communication, and competitive pricing. Whether you require a single unit or multiple porta cabins, our porta cabin services in Ghaziabad deliver convenience, durability, and value. With a strong commitment to quality, innovation, and customer satisfaction, SS Construction continues to be a preferred choice for porta cabin services in NCR, providing portable structures that combine efficiency, comfort, and reliability.',
      'features' => ['Portable and relocatable designs', 'Quick assembly and installation', 'Customizable interiors', 'Weather-resistant construction', 'Electrical and plumbing integration', 'Cost-effective solutions'],
      'benefits' => ['Rapid deployment', 'Flexible usage options', 'Secure and comfortable', 'Economical alternative', 'Customizable to requirements', 'Durable and long-lasting'],
      'process' => ['Requirement analysis and design', 'Structural fabrication', 'Interior fitting and customization', 'Electrical and plumbing work', 'Quality testing and inspection', 'On-site installation and setup'],
      'image' => 'https://5.imimg.com/data5/SELLER/Default/2022/1/LY/GC/WK/67049544/115-0936-1-500x500.jpg',
      'gallery' => ['https://rajatfabrication.com/wp-content/uploads/2024/02/Picsart_24-02-21_13-15-59-543.jpg', 'https://rajatfabrication.com/wp-content/uploads/2024/03/3.png', 'https://rajatfabrication.com/wp-content/uploads/2024/03/2_20240226_135708_0000-e1710059020974.png']
    ],
    [
      'id' => 'puf-panel',
      'icon' => 'fas fa-wrench',
      'title' => 'PUF Panel Services',
      'description' => 'Efficient insulation solutions for cold storage, industrial sheds, warehouses, and prefabricated structures.',
      'details' => 'SS Construction, Ghaziabad offers high-quality and reliable PUF panel services in Ghaziabad for industrial, commercial, and infrastructure projects across the NCR region. With strong technical expertise and modern fabrication capabilities, we provide efficient insulation solutions designed to meet diverse construction and temperature-control requirements. PUF (Polyurethane Foam) panels are widely used for their excellent thermal insulation, energy efficiency, lightweight structure, and durability. At SS Construction, our PUF panel Ghaziabad solutions are manufactured using premium raw materials and advanced technology to ensure superior insulation performance and long service life. These panels are ideal for cold storage units, industrial sheds, clean rooms, warehouses, site offices, portable cabins, and prefabricated structures. We offer end-to-end PUF panel installation services, including design consultation, panel supply, fabrication support, and on-site installation. Our panels are available in various thicknesses and finishes to suit different temperature and structural requirements. Each installation is carried out with precision to ensure airtight sealing, structural strength, and optimal thermal efficiency. Our experienced team follows strict quality-control procedures at every stage of the project. From material selection to final installation, we ensure that all PUF panel fabrication and installation in NCR complies with industry standards and safety norms. As a trusted PUF panel service provider in Ghaziabad, we focus on delivering cost-effective and long-lasting insulation solutions. At SS Construction, we understand that every project has unique functional needs. Therefore, we provide customized PUF panel solutions in Ghaziabad based on site conditions, application type, and client specifications. Our team works closely with engineers, contractors, and project managers to ensure smooth execution, timely delivery, and minimal disruption at the site. Serving clients across Ghaziabad, Noida, Delhi, and the NCR region, SS Construction has earned a reputation for dependable service, transparent communication, and competitive pricing. Whether it is a new industrial facility, expansion project, or temporary structure, our PUF panel services in Ghaziabad deliver energy efficiency, durability, and performance. With a strong commitment to quality, innovation, and customer satisfaction, SS Construction continues to be a preferred choice for PUF panel services in NCR, providing insulation solutions that enhance efficiency and structural reliability for a wide range of applications.',
      'features' => ['Superior thermal insulation', 'Lightweight panel construction', 'Air-tight sealing technology', 'Fire-resistant options', 'Quick installation process', 'Energy-efficient solutions'],
      'benefits' => ['Reduced energy costs', 'Temperature control', 'Moisture resistance', 'Structural integrity', 'Fast construction time', 'Long-term durability'],
      'process' => ['Thermal design consultation', 'Panel manufacturing and preparation', 'Structural framework setup', 'Panel installation and sealing', 'Insulation testing and verification', 'Final quality assurance'],
      'image' => 'https://rajatfabrication.com/wp-content/uploads/2024/02/Picsart_24-02-21_13-13-22-545.jpg',
      'gallery' => ['https://rajatfabrication.com/wp-content/uploads/2024/02/Picsart_24-02-21_13-13-22-545.jpg', 'https://rajatfabrication.com/wp-content/uploads/2024/03/3.png', 'https://rajatfabrication.com/wp-content/uploads/2024/03/2_20240226_135708_0000-e1710059020974.png']
    ],
    [
      'id' => 'tensile-structure',
      'icon' => 'fas fa-robot',
      'title' => 'Tensile Structure Services',
      'description' => 'Customized tensile structures combining strength, functionality, and contemporary aesthetics.',
      'details' => 'SS Construction, Ghaziabad offers reliable and customized tensile structure services in Ghaziabad for a wide range of commercial, industrial, and public infrastructure applications across the NCR region. With expertise in structural fabrication and modern design techniques, we deliver tensile structures that combine strength, functionality, and contemporary aesthetics. Tensile structures are widely used for their lightweight design, flexibility, and ability to cover large areas without heavy support columns. At SS Construction, we design and install high-quality tensile structures using premium-grade tensile fabrics, steel frameworks, and advanced fixing systems to ensure durability and weather resistance. Our tensile structure Ghaziabad solutions are ideal for parking sheds, walkways, entrances, canopies, stadium covers, outdoor seating areas, industrial sheds, and commercial spaces. We provide end-to-end tensile structure fabrication and installation services, including site inspection, structural design, fabrication of supporting steel frameworks, membrane installation, and final finishing. Each structure is engineered to withstand wind loads, rain, heat, and UV exposure, ensuring long-term performance with minimal maintenance. Our experienced team follows strict quality and safety standards at every stage of execution. Using precision tools and modern installation techniques, we ensure proper tensioning, secure anchoring, and smooth finishing. As a trusted tensile structure service provider in Ghaziabad, we focus on structural stability, visual appeal, and timely project completion. At SS Construction, we understand that every project has unique design and functional requirements. Therefore, we offer customized tensile structure solutions in NCR based on site conditions, architectural needs, and client specifications. Our team works closely with architects, engineers, and contractors to deliver solutions that enhance both utility and appearance. Serving clients across Ghaziabad, Noida, Delhi, and the NCR region, SS Construction has built a strong reputation for dependable service, transparent communication, and competitive pricing. Whether it is a small canopy installation or a large-span tensile structure project, our tensile structure services in Ghaziabad provide cost-effective, durable, and visually striking results. With a strong commitment to quality workmanship, innovation, and customer satisfaction, SS Construction continues to be a preferred choice for tensile structure services in NCR, delivering modern roofing and shading solutions that stand the test of time.',
      'features' => ['Innovative tensile design', 'Weather-resistant materials', 'Aesthetic architectural solutions', 'Flexible and adaptable structures', 'High strength-to-weight ratio', 'Customizable shapes and sizes'],
      'benefits' => ['Modern and attractive design', 'Excellent weather protection', 'Versatile applications', 'Low maintenance requirements', 'Sustainable construction', 'Enhanced functionality'],
      'process' => ['Architectural design and planning', 'Engineering calculations', 'Material procurement and preparation', 'Fabrication of structural elements', 'Tensioning and assembly', 'Final installation and tensioning'],
      'image' => 'https://rajatfabrication.com/wp-content/uploads/2024/03/3.png',
      'gallery' => ['https://rajatfabrication.com/wp-content/uploads/2024/03/3.png', 'https://rajatfabrication.com/wp-content/uploads/2024/03/2_20240226_135708_0000-e1710059020974.png', 'https://rajatfabrication.com/wp-content/uploads/2024/02/Picsart_24-02-21_13-06-59-791.jpg']
    ],
    [
      'id' => 'fence-barricades',
      'icon' => 'fas fa-cogs',
      'title' => 'Fence Barricades Services',
      'description' => 'Durable fencing and barricade solutions for safety, security, and controlled access.',
      'details' => 'SS Construction, Ghaziabad provides durable and reliable fence barricades services in Ghaziabad for industrial, commercial, residential, and infrastructure applications across the NCR region. With strong expertise in steel and metal fabrication, we design and install fencing and barricade solutions that ensure safety, security, and controlled access for various sites. Fence barricades play a critical role in defining boundaries, managing crowd movement, enhancing security, and protecting property. At SS Construction, we fabricate high-quality fence barricades using premium-grade mild steel, stainless steel, and galvanized materials to ensure strength, corrosion resistance, and long-term performance. Our fence barricades Ghaziabad solutions are suitable for construction sites, factories, warehouses, commercial complexes, parking areas, road projects, events, and restricted zones. We offer end-to-end fence barricade fabrication and installation services, including site assessment, design customization, fabrication, surface treatment, and on-site installation. Our range includes MS fencing, temporary and permanent barricades, safety barricades, crowd-control barriers, boundary fencing, and customized metal fencing systems. All barricades are designed to meet safety norms while maintaining a neat and professional appearance. Our well-equipped fabrication facility enables us to handle both small and large-scale fence barricade projects in NCR efficiently. Using advanced welding techniques and precision tools, our skilled team ensures accurate fabrication, strong joints, and smooth finishing. Strict quality checks are conducted at every stage to ensure durability, stability, and compliance with project requirements, making us a trusted fence barricade service provider in Ghaziabad. At SS Construction, we understand that different sites require different levels of security and functionality. Therefore, we offer customized fence barricade solutions in Ghaziabad based on site conditions, application needs, and client specifications. Our team works closely with contractors, engineers, and project managers to ensure timely execution and cost-effective solutions. Serving clients across Ghaziabad, Noida, Delhi, and the NCR region, SS Construction has earned a strong reputation for dependable service, transparent communication, and competitive pricing. Whether you require temporary barricades for a project site or permanent fencing for property protection, our fence barricade services in Ghaziabad deliver safety, durability, and peace of mind. With a firm commitment to quality craftsmanship and customer satisfaction, SS Construction continues to be a preferred choice for fence barricades services in NCR, delivering fencing solutions that stand strong and perform reliably over time.',
      'features' => ['High-security fencing systems', 'Durable metal construction', 'Customizable designs', 'Quick installation options', 'Weather-resistant materials', 'Various barrier types'],
      'benefits' => ['Enhanced security and safety', 'Long-lasting durability', 'Flexible configuration', 'Cost-effective solutions', 'Professional installation', 'Maintenance-free operation'],
      'process' => ['Site assessment and design', 'Material selection and fabrication', 'Foundation and post installation', 'Panel assembly and mounting', 'Gates and access points setup', 'Final inspection and testing'],
      'image' => 'https://rajatfabrication.com/wp-content/uploads/2024/03/2_20240226_135708_0000-e1710059020974.png',
      'gallery' => ['https://rajatfabrication.com/wp-content/uploads/2024/03/2_20240226_135708_0000-e1710059020974.png', 'https://rajatfabrication.com/wp-content/uploads/2024/03/3.png', 'https://rajatfabrication.com/wp-content/uploads/2024/02/Picsart_24-02-21_13-06-59-791.jpg']
    ],
    [
      'id' => 'steel-fabrication',
      'icon' => 'fas fa-tools',
      'title' => 'Steel Fabrication Services',
      'description' => 'Robust and precision-engineered steel solutions for industrial and infrastructure projects.',
      'details' => 'SS Construction, Ghaziabad is a trusted provider of high-quality steel fabrication services in Ghaziabad, delivering robust and precision-engineered steel solutions for industrial, commercial, and infrastructure projects across the NCR region. With strong technical expertise, modern fabrication facilities, and a skilled workforce, we execute steel fabrication projects that meet stringent quality and safety standards. Steel fabrication plays a vital role in construction due to its exceptional strength, durability, and load-bearing capacity. At SS Construction, we use premium-grade structural steel and advanced fabrication techniques to ensure long-lasting and reliable results. Our steel fabrication Ghaziabad services include cutting, bending, welding, drilling, assembling, surface treatment, and on-site installation, ensuring complete project support from start to finish. We specialize in a wide range of structural steel fabrication services, including industrial sheds, steel frameworks, beams, columns, trusses, platforms, staircases, handrails, mezzanine floors, sheds, roofing structures, and customized steel components. Each structure is fabricated with precision to ensure dimensional accuracy, structural stability, and compliance with engineering specifications. Our well-equipped fabrication workshop enables us to handle both light and heavy steel fabrication projects efficiently. Using modern machinery and advanced welding techniques, our experienced team ensures strong joints, clean finishing, and superior structural integrity. Strict quality checks are conducted at every stage of fabrication to maintain consistency and reliability, making us a preferred steel fabrication company in Ghaziabad. At SS Construction, we understand that every project has unique technical and operational requirements. Therefore, we offer customized steel fabrication services in NCR based on client drawings, site conditions, and application needs. Our team works closely with architects, engineers, and contractors to ensure seamless coordination, timely execution, and cost-effective solutions. Serving clients across Ghaziabad, Noida, Delhi, and the NCR region, SS Construction has built a strong reputation for transparent communication, dependable service, and competitive pricing. Whether it is a new construction project, industrial expansion, or structural upgrade, our steel fabrication services in Ghaziabad deliver strength, durability, and long-term performance. With a strong commitment to quality workmanship, safety, and customer satisfaction, SS Construction continues to be a preferred choice for steel fabrication services in NCR, delivering steel structures that stand strong under demanding conditions.',
      'features' => ['Heavy-duty steel construction', 'Precision engineering', 'Custom fabrication services', 'Structural steel expertise', 'Quality welding and assembly', 'Comprehensive project support'],
      'benefits' => ['Superior strength and durability', 'Versatile applications', 'Cost-effective for large projects', 'Professional craftsmanship', 'Timely delivery', 'Expert technical support'],
      'process' => ['Project engineering and design', 'Material procurement and cutting', 'Welding and assembly operations', 'Surface preparation and coating', 'Quality control and inspection', 'Installation and commissioning'],
      'image' => 'https://rajatfabrication.com/wp-content/uploads/2024/02/Picsart_24-02-21_13-06-59-791.jpg',
      'gallery' => ['https://rajatfabrication.com/wp-content/uploads/2024/02/Picsart_24-02-21_13-06-59-791.jpg', 'https://rajatfabrication.com/wp-content/uploads/2024/03/3.png', 'https://rajatfabrication.com/wp-content/uploads/2024/03/2_20240226_135708_0000-e1710059020974.png']
    ]
  ];

  $serviceId = isset($_GET['id']) ? $_GET['id'] : 'ms-fabrication';
  $service = null;
  foreach ($services as $s) {
    if ($s['id'] === $serviceId) {
      $service = $s;
      break;
    }
  }
  if (!$service) {
    $service = $services[0];
  }
  ?>

  <!-- Hero Section -->
  <section class="relative h-[60vh] sm:h-[70vh] lg:h-[77vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('<?php echo $service['image']; ?>');">
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>
    <div class="relative z-10 text-center text-white max-w-4xl mx-auto px-4">
      <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold mb-4 sm:mb-6"><?php echo $service['title']; ?></h1>
      <p class="text-lg sm:text-xl md:text-2xl mb-6 sm:mb-8 max-w-2xl mx-auto"><?php echo $service['description']; ?></p>
    </div>
  </section>

  <!-- Service Details Section -->
  <section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
        <div class="order-2 lg:order-1">
          <div class="flex items-center mb-6">
            <div class="bg-blue-800 text-white p-3 md:p-4 rounded-xl mr-3 md:mr-4 flex-shrink-0">
              <i class="<?php echo $service['icon']; ?> text-2xl md:text-3xl"></i>
            </div>
            <h2 class="text-xl md:text-2xl lg:text-3xl font-bold text-gray-900"><?php echo $service['title']; ?></h2>
          </div>
          <div class="bg-gray-50 px-4 md:px-6 py-6 rounded-lg mb-6">
            <div class="prose prose-sm md:prose-lg max-w-none text-gray-700 leading-relaxed text-left">
              <?php
              $paragraphs = explode("\n\n", $service['details']);
              $mid = ceil(count($paragraphs) / 2);
              for ($i = 0; $i < $mid; $i++) {
                echo '<p class="mb-4 text-sm md:text-base">' . $paragraphs[$i] . '</p>';
              }
              ?>
            </div>
          </div>
          <a href="<?php echo $base; ?>contact.php" class="inline-flex items-center bg-blue-800 text-white px-6 md:px-8 py-3 rounded-full font-semibold hover:bg-blue-600 transition-colors duration-300 text-sm md:text-base">
            <span>Get Quote</span>
            <i class="fas fa-arrow-right ml-2"></i>
          </a>
        </div>
        <div class="order-1 lg:order-2">
          <div class="bg-gray-50 px-4 md:px-6 py-6 rounded-lg mb-6">
            <div class="prose prose-sm md:prose-lg max-w-none text-gray-700 leading-relaxed text-left mb-6">
              <?php
              $paragraphs = explode("\n\n", $service['details']);
              $mid = ceil(count($paragraphs) / 2);
              for ($i = $mid; $i < count($paragraphs); $i++) {
                echo '<p class="mb-4 text-sm md:text-base">' . $paragraphs[$i] . '</p>';
              }
              ?>
            </div>
            <img src="<?php echo $service['image']; ?>" alt="<?php echo $service['title']; ?>" class="w-full h-48 md:h-64 lg:h-80 object-cover rounded-xl shadow-lg mb-6">
            <div class="border-t pt-6">
              <h4 class="text-base md:text-lg font-semibold text-gray-900 mb-4">Key Highlights</h4>
              <ul class="space-y-2">
                <?php for ($i = 0; $i < 3 && $i < count($service['features']); $i++): ?>
                  <li class="flex items-start text-sm text-gray-600">
                    <i class="fas fa-check-circle text-blue-800 mr-2 mt-0.5 flex-shrink-0"></i>
                    <span><?php echo $service['features'][$i]; ?></span>
                  </li>
                <?php endfor; ?>
              </ul>
              <h4 class="text-base md:text-lg font-semibold text-gray-900 mb-4 mt-6">Benefits</h4>
              <ul class="space-y-2">
                <?php for ($i = 0; $i < 3 && $i < count($service['benefits']); $i++): ?>
                  <li class="flex items-start text-sm text-gray-600">
                    <i class="fas fa-check-circle text-blue-800 mr-2 mt-0.5 flex-shrink-0"></i>
                    <span><?php echo $service['benefits'][$i]; ?></span>
                  </li>
                <?php endfor; ?>
              </ul>
              <h4 class="text-base md:text-lg font-semibold text-gray-900 mb-4 mt-6">Our Process</h4>
              <ul class="space-y-2">
                <?php for ($i = 0; $i < 3 && $i < count($service['process']); $i++): ?>
                  <li class="flex items-start text-sm text-gray-600">
                    <span class="bg-blue-800 text-white rounded-full w-5 h-5 md:w-6 md:h-6 flex items-center justify-center text-xs font-bold mr-2 flex-shrink-0"><?php echo $i + 1; ?></span>
                    <span><?php echo $service['process'][$i]; ?></span>
                  </li>
                <?php endfor; ?>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Process Section -->
  <section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Process</h2>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
        <?php foreach ($service['process'] as $index => $step): ?>
          <div class="bg-gray-50 p-4 md:p-6 rounded-lg text-center">
            <div class="bg-blue-800 text-white rounded-full w-10 h-10 md:w-12 md:h-12 flex items-center justify-center text-base md:text-lg font-bold mx-auto mb-4"><?php echo $index + 1; ?></div>
            <h3 class="text-base md:text-lg font-semibold text-gray-900 mb-2"><?php echo $step; ?></h3>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Features and Benefits Section -->
  <section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid md:grid-cols-2 gap-8">
        <div>
          <h3 class="text-2xl font-bold text-gray-900 mb-6">Key Features</h3>
          <ul class="space-y-3">
            <?php foreach ($service['features'] as $feature): ?>
              <li class="flex items-center">
                <i class="fas fa-check-circle text-primary mr-3 flex-shrink-0"></i>
                <span class="text-gray-600"><?php echo $feature; ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div>
          <h3 class="text-2xl font-bold text-gray-900 mb-6">Benefits</h3>
          <ul class="space-y-3">
            <?php foreach ($service['benefits'] as $benefit): ?>
              <li class="flex items-center">
                <i class="fas fa-check-circle text-primary mr-3 flex-shrink-0"></i>
                <span class="text-gray-600"><?php echo $benefit; ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Gallery Section -->
  <section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">Project Gallery</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">Explore our completed projects showcasing the quality and craftsmanship of our <?php echo strtolower($service['title']); ?>.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 md:gap-8">
        <?php foreach ($service['gallery'] as $index => $image): ?>
          <div class="relative overflow-hidden rounded-xl shadow-lg group">
            <img src="<?php echo $image ; ?>" alt="<?php echo $service['title'] . ' Project ' . ($index + 1); ?>" class="w-full h-48 sm:h-56 md:h-64 object-cover group-hover:scale-105 transition-transform duration-300">
            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-300 flex items-center justify-center">
              <span class="text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 font-semibold text-sm md:text-base">View Project</span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php include '../components/Footer.php'; ?>
</body>
</html>
 