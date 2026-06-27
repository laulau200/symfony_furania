<?php
// Optional: For dynamic content, you can fetch from DB or config
// Example: $heroTitle = "Welcome to Our Modern Site";
// Example: $ctaText = "Get Started";
// Example: $contactEmail = "contact@example.com";
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Modern PHP Site with Tailwind</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-md fixed w-full z-50 top-0">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="text-xl font-bold text-blue-600">ModernSite</div>
            <div class="hidden md:flex space-x-6">
                <a href="#hero" class="hover:text-blue-500 transition">Home</a>
                <a href="#presentation" class="hover:text-blue-500 transition">Presentation</a>
                <a href="#diaporama" class="hover:text-blue-500 transition">Diaporama</a>
                <a href="#contact" class="hover:text-blue-500 transition">Contact</a>
            </div>
            <button class="md:hidden text-gray-600" id="menuBtn">?</button>
        </div>
    </nav>

    <!-- MOBILE MENU -->
    <div id="mobileMenu" class="md:hidden fixed top-0 left-0 w-full bg-white shadow-md z-50 p-4 flex flex-col gap-4">
        <a href="#hero" class="block py-2 px-4 text-lg hover:text-blue-500 transition">Home</a>
        <a href="#presentation" class="block py-2 px-4 text-lg hover:text-blue-500 transition">Presentation</a>
        <a href="#diaporama" class="block py-2 px-4 text-lg hover:text-blue-500 transition">Diaporama</a>
        <a href="#contact" class="block py-2 px-4 text-lg hover:text-blue-500 transition">Contact</a>
    </div>

    <!-- HERO ZONE -->
    <section id="hero" class="pt-20 md:pt-32 bg-gradient-to-r from-blue-500 to-indigo-600 text-white min-h-screen flex items-center justify-center">
        <div class="container mx-auto text-center px-4">
            <h1 class="text-5xl md:text-6xl font-extrabold mb-4">Welcome to ModernSite</h1>
            <p class="text-xl md:text-2xl mb-8">A modern, dynamic, responsive website built with PHP and Tailwind CSS.</p>
            <a href="#contact" class="px-8 py-4 bg-white text-blue-600 font-bold rounded-lg shadow-lg hover:bg-gray-100 transition duration-300">
                Get Started
            </a>
        </div>
    </section>

    <!-- PRESENTATION SECTION -->
    <section id="presentation" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-10">Our Presentation</h2>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-gray-100 p-6 rounded-lg shadow-md">
                    <h3 class="text-2xl font-bold mb-3">Feature 1</h3>
                    <p>Powerful PHP backend with Tailwind CSS frontend. Responsive design for all devices.</p>
                </div>
                <div class="bg-gray-100 p-6 rounded-lg shadow-md">
                    <h3 class="text-2xl font-bold mb-3">Feature 2</h3>
                    <p>Modern UI, beautiful animations, and seamless navigation. Built for performance.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- DIAPORAMA (CAROUSEL) -->
    <section id="diaporama" class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-10">Our Diaporama</h2>
            <div class="relative w-full max-w-4xl mx-auto">
                <!-- Slide 1 -->
                <div class="absolute w-full h-96 bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center text-white text-4xl font-bold">
                    <div class="p-8 rounded-lg shadow-lg">Slide 1</div>
                </div>
                <!-- Slide 2 -->
                <div class="absolute w-full h-96 bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white text-4xl font-bold">
                    <div class="p-8 rounded-lg shadow-lg">Slide 2</div>
                </div>
                <!-- Slide 3 -->
                <div class="absolute w-full h-96 bg-gradient-to-br from-green-400 to-teal-500 flex items-center justify-center text-white text-4xl font-bold">
                    <div class="p-8 rounded-lg shadow-lg">Slide 3</div>
                </div>

                <!-- Arrows -->
                <button class="absolute top-1/2 left-0 transform -translate-y-1/2 -ml-4 text-2xl" onclick="showSlide(0)">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="absolute top-1/2 right-0 transform -translate-y-1/2 mr-4 text-2xl" onclick="showSlide(2)">
                    <i class="fas fa-chevron-right"></i>
                </button>

                <!-- Dots -->
                <div class="flex justify-center mt-8">
                    <button class="h-4 w-4 mx-1 rounded-full bg-blue-500" onclick="showSlide(0)"></button>
                    <button class="h-4 w-4 mx-1 rounded-full bg-gray-300" onclick="showSlide(1)"></button>
                    <button class="h-4 w-4 mx-1 rounded-full bg-gray-300" onclick="showSlide(2)"></button>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-10">Contact Us</h2>
            <div class="max-w-lg mx-auto bg-gray-100 p-6 rounded-lg shadow-md">
                <form action="#" method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium mb-1">Your Name</label>
                        <input type="text" name="name" placeholder="John Doe" class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Your Email</label>
                        <input type="email" name="email" placeholder="john@example.com" class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Message</label>
                        <textarea name="message" rows="5" placeholder="Your message..." class="w-full p-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                    </div>
                    <button type="submit" class="w-full py-3 bg-blue-600 text-white font-bold rounded-md hover:bg-blue-700 transition">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-gray-800 text-white py-8 mt-16">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2025 ModernSite. All rights reserved.</p>
            <p class="mt-2 text-sm">Built with <span class="text-blue-400">PHP</span> & <span class="text-blue-400">Tailwind CSS</span></p>
        </div>
    </footer>

    <!-- JS for mobile menu & carousel -->
    <script>
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Simple Carousel
        let slideIndex = 0;
        const slides = document.querySelectorAll('.absolute.w-full.h-96');
        const dots = document.querySelectorAll('.h-4.w-4');

        function showSlide(n) {
            if (n >= slides.length) slideIndex = 0;
            if (n < 0) slideIndex = slides.length - 1;
            slides.forEach((slide, i) => {
                slide.classList.toggle('hidden', i !== slideIndex);
            });
            dots.forEach((dot, i) => {
                dot.classList.toggle('bg-blue-500', i === slideIndex);
                dot.classList.toggle('bg-gray-300', i !== slideIndex);
            });
            slideIndex = n;
        }

        // Auto slide every 3 seconds
        setInterval(() => {
            showSlide((slideIndex + 1) % slides.length);
        }, 3000);
    </script>

</body>
</html>
