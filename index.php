<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ZaCouture</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

  <style>
    .font-playfair { font-family: 'Playfair Display', serif; }

    /* tambah warna */
    .bg-cream { background-color: #df9fb0; }     
    .bg-pink-soft { background-color: #f7e3e3; } 
    .bg-brownie { background-color: #d8b7a3; }   
    .text-brownie { color: #5a3e36; }            
    .text-pink { color: #d88c9a; }               
  </style>
</head>
<body class="bg-cream text-brownie font-playfair">

<!-- ================= HEADER ================= -->
<header class="fixed top-0 left-0 w-full bg-white/70 backdrop-blur-md shadow z-50">
  <div class="container mx-auto px-6 py-4 flex justify-between items-center">
    <a href="#home" class="flex items-center space-x-2">
      <img src="images/logo.png" alt="Za Couture Logo" class="h-10 w-auto">
      <span class="font-playfair text-xl font-bold text-brownie">Za Couture</span>
    </a>
    
    <!-- Desktop Menu -->
    <nav class="hidden md:flex space-x-8 text-brownie font-semibold">
      <a href="#home" class="hover:text-pink transition">Home</a>
      <a href="#about" class="hover:text-pink transition">About</a>
      <a href="#services" class="hover:text-pink transition">Services</a>
      <a href="#collection" class="hover:text-pink transition">Collection</a>
      <a href="#testimonials" class="hover:text-pink transition">Testimonials</a>
      <a href="#contact" class="hover:text-pink transition">Contact</a>
    </nav>

    <!-- Mobile Button -->
    <button id="menu-btn" class="md:hidden text-brownie focus:outline-none text-2xl">☰</button>
  </div>

  <!-- Mobile Menu -->
  <div id="menu" class="hidden md:hidden flex-col bg-white/90 text-brownie font-semibold px-6 py-4 space-y-4">
    <a href="#home" class="hover:text-pink transition">Home</a>
    <a href="#about" class="hover:text-pink transition">About</a>
    <a href="#services" class="hover:text-pink transition">Services</a>
    <a href="#collection" class="hover:text-pink transition">Collection</a>
    <a href="#testimonials" class="hover:text-pink transition">Testimonials</a>
    <a href="#contact" class="hover:text-pink transition">Contact</a>
  </div>
</header>

<!-- ================= HERO ================= -->
<section id="home" class="h-screen relative bg-gradient-to-r from-[#f8f1e7] via-[#f9ecec] to-[#f8f1e7] overflow-hidden pt-24">
  <div class="container mx-auto px-6 relative z-10 flex flex-col-reverse md:flex-row items-center md:justify-between h-full">
    
    <!-- Left: Text -->
    <div class="text-center md:text-left md:w-1/2 flex flex-col justify-center space-y-6 h-full">
      <div class="flex flex-col items-center md:items-start space-y-4">
        <img src="images/logo.png" alt="Za Couture Logo" class="h-48 md:h-60 lg:h-72 w-auto">
      </div>
      <div class="space-y-4">
        <p class="text-xl md:text-3xl text-brownie">Elegance in Every Stitch</p>
        <a href="#collection" class="inline-block px-8 py-4 rounded-xl shadow-lg bg-[#5a4436] text-white font-semibold hover:bg-[#f7e3e3] hover:text-[#55372e] transition duration-300">Explore Collection</a>
      </div>
    </div>

    <!-- Right: Images -->
    <div class="md:w-1/2 relative flex justify-center mb-8 md:mb-0 h-full">
      <img src="images/collection1.png" alt="Collection 1" 
           class="h-72 w-72 md:h-96 md:w-96 object-cover rounded-xl shadow-2xl transform -rotate-6 md:-translate-x-12 hover:scale-105 transition-transform duration-300 absolute top-1/4 left-0 z-10">
      <img src="images/collection2.png" alt="Collection 2" 
           class="h-72 w-92 md:h-96 md:w-96 object-cover rounded-xl shadow-2xl transform rotate-12 md:translate-x-12 hover:scale-105 transition-transform duration-300 absolute top-1/3 right-0 z-0">

      <!-- Decorations -->
      <img src="images/flower1.png" alt="Flower Decoration" 
           class="hidden sm:block absolute top-10 right-[-120px] w-[480px] opacity-70 pointer-events-none -z-10">
      <img src="images/flower2.png" alt="Flower Decoration" 
           class="hidden sm:block absolute bottom-0 left-[-80px] w-[320px] opacity-60 pointer-events-none -z-10">
    </div>
  </div>
</section>

<!-- ================= ABOUT ================= -->
<section id="about" class="py-24 bg-gradient-to-r from-[#f7e3e3] via-[#f8f1e7] to-[#d8b7a3] text-brownie px-6 md:px-20 relative">
  <div class="max-w-4xl mx-auto text-center bg-white/80 backdrop-blur-sm p-10 rounded-2xl shadow-lg border-t-4 border-yellow-400 relative overflow-hidden">
    <img src="images/flower1.png" alt="Flower Decoration" 
         class="hidden sm:block absolute top-1/2 -right-32 w-72 opacity-90 pointer-events-none transform -translate-y-1/2">

    <div class="mb-8 flex flex-col items-center relative z-10">
      <img src="images/about-title.png" alt="About Za Couture" class="h-16 md:h-24 object-contain">
      <div class="w-24 h-1 bg-[#f2994a] mt-4 rounded-full"></div>
    </div>

    <p class="text-lg md:text-xl leading-relaxed relative z-10">
      <span class="italic text-brownie">ZaCouture</span> adalah butik premium yang menghadirkan karya seni mode dengan sentuhan personal dan keahlian tinggi.  
      Kami memadukan <span class="font-semibold">teknik menjahit klasik</span> dengan <span class="font-semibold">desain kontemporer</span> untuk menciptakan pakaian yang elegan, <span class="italic">timeless</span>, dan berkarakter.
    </p>
  </div>
</section>

<!-- ================= SERVICES ================= -->
<section id="services" class="py-24 bg-brownie text-white px-6 md:px-20">
  <h2 class="text-3xl md:text-5xl font-semibold mb-12 text-center">Our Services</h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
    <div class="bg-[#b48a78] p-6 rounded-xl shadow hover:scale-105 transition flex flex-col items-center text-center">
      <img src="images/customtailoring.png" alt="Custom Tailoring" class="h-56 w-56 object-cover rounded-full mb-6 shadow-lg">
      <h3 class="text-2xl font-semibold mb-3">Custom Tailoring</h3>
      <p class="text-base">Create your own bespoke pieces tailored to perfection.</p>
    </div>
    <div class="bg-[#b48a78] p-6 rounded-xl shadow hover:scale-105 transition flex flex-col items-center text-center">
      <img src="images/readytowear.png" alt="Ready-to-Wear" class="h-56 w-56 object-cover rounded-full mb-6 shadow-lg">
      <h3 class="text-2xl font-semibold mb-3">Ready-to-Wear</h3>
      <p class="text-base">Explore our exclusive collection designed for elegance.</p>
    </div>
    <div class="bg-[#b48a78] p-6 rounded-xl shadow hover:scale-105 transition flex flex-col items-center text-center">
      <img src="images/akterations.png" alt="Alterations" class="h-56 w-56 object-cover rounded-full mb-6 shadow-lg">
      <h3 class="text-2xl font-semibold mb-3">Alterations</h3>
      <p class="text-base">Perfect fit guaranteed for all your favorite outfits.</p>
    </div>
  </div>
</section>

<!-- ================= COLLECTION ================= -->
<section id="collection" class="py-24 bg-white text-brownie px-6 md:px-20">
  <h2 class="text-3xl md:text-5xl font-semibold mb-12 text-center text-pink">Our Collection</h2>
  <div class="grid grid-cols-2 md:grid-cols-3 gap-8">
    <img src="images/collectionnya1.png" class="rounded-2xl shadow-lg hover:scale-105 transition">
    <img src="images/collectionnya2.png" class="rounded-2xl shadow-lg hover:scale-105 transition">
    <img src="images/collectionnya3.png" class="rounded-2xl shadow-lg hover:scale-105 transition">
    <img src="images/collectionnya4.png" class="rounded-2xl shadow-lg hover:scale-105 transition">
    <img src="images/collectionnya5.png" class="rounded-2xl shadow-lg hover:scale-105 transition">
    <img src="images/collectionnya6.png" class="rounded-2xl shadow-lg hover:scale-105 transition">
  </div>
</section>

<!-- ================= TESTIMONIALS ================= -->
<section id="testimonials" class="py-24 bg-pink-soft text-brownie px-6 md:px-20">
  <h2 class="text-3xl md:text-5xl font-semibold mb-12 text-center">Testimonials</h2>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
    <div class="bg-white/80 p-6 rounded-xl shadow">
      <p>“Za Couture made my wedding dress a dream come true!”</p>
      <span class="mt-4 block font-semibold">– Anna Smith</span>
    </div>
    <div class="bg-white/80 p-6 rounded-xl shadow">
      <p>“Amazing attention to detail and elegant designs.”</p>
      <span class="mt-4 block font-semibold">– John Doe</span>
    </div>
    <div class="bg-white/80 p-6 rounded-xl shadow">
      <p>“I always get compliments when wearing their pieces.”</p>
      <span class="mt-4 block font-semibold">– Maria Lee</span>
    </div>
  </div>
</section>

<!-- ================= CONTACT ================= -->
<section id="contact" class="py-24 bg-gradient-to-tr from-white via-[#fff5f7] to-white text-brownie px-6 md:px-20 relative">
  <h2 class="text-3xl md:text-5xl font-semibold mb-12 text-center text-pink relative z-10">Contact Us</h2>
  <form class="max-w-2xl mx-auto grid grid-cols-1 gap-6 relative z-10">
    <input type="text" placeholder="Your Name" class="p-4 border rounded-lg">
    <input type="email" placeholder="Your Email" class="p-4 border rounded-lg">
    <textarea placeholder="Your Message" class="p-4 border rounded-lg"></textarea>
    <button type="submit" class="px-6 py-3 bg-[#d8b7a3] rounded-lg shadow text-white hover:bg-[#f7e3e3] hover:text-[#55372e] transition">Send Message</button>
  </form>

  <!-- Decoration -->
  <img src="images/flower1.png" alt="Flower Decoration" 
       class="hidden sm:block absolute bottom-0 right-[-255px] w-[500px] opacity-90 pointer-events-none">
</section>

<!-- ================= FOOTER ================= -->
<footer class="bg-brownie text-white py-12 text-center">
  <p>&copy; 2025 Za Couture. All rights reserved.</p>
</footer>

<!-- ================= SCRIPT ================= -->
<script>
  const menuBtn = document.getElementById('menu-btn');
  const menu = document.getElementById('menu');
  menuBtn.addEventListener('click', () => {
    menu.classList.toggle('hidden');
  });

  // Smooth scroll
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      document.querySelector(this.getAttribute('href')).scrollIntoView({behavior: 'smooth'});
      menu.classList.add('hidden');
    });
  });
</script>
</body>
</html>
