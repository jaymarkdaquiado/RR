document.addEventListener('DOMContentLoaded', () => {

    // ===================================
    // 1. Navigation Menu & Active Link Logic
    // ===================================

    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');
    const navAnchors = document.querySelectorAll('.nav-links a');

    // Toggle Mobile Menu
    menuToggle.addEventListener('click', function() {
        navLinks.classList.toggle('active');
        // Toggle the hamburger icon to an X (optional but good UX)
        const icon = menuToggle.querySelector('i');
        icon.classList.toggle('fa-bars');
        icon.classList.toggle('fa-times');
    });

    // Handle Active Link and Close Menu on Click
    navAnchors.forEach(link => {
        link.addEventListener('click', function() {
            // A. Remove 'active-link' from all
            navAnchors.forEach(item => item.classList.remove('active-link'));
            
            // B. Add 'active-link' to the clicked item
            this.classList.add('active-link');
            
            // C. Close mobile menu
            navLinks.classList.remove('active');
            menuToggle.querySelector('i').classList.add('fa-bars');
            menuToggle.querySelector('i').classList.remove('fa-times');
        });
    });

    // Optional: Highlight link based on URL hash on load
    const currentHash = window.location.hash || '#'; 
    const initialLink = document.querySelector(`.nav-links li a[href="${currentHash}"]`) || document.querySelector('.nav-links li a[href="#"]');
    if (initialLink) {
        initialLink.classList.add('active-link');
    }

    // ===================================
    // 2. About Section Image Carousel Logic
    // ===================================

    const aboutImage = document.getElementById('aboutImage');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const dotsContainer = document.getElementById('dots');

    // Array of image sources for the slideshow
    const images = [
    '../assets/pools/pool.jpg',
    '../assets/pools/pool2.jpg',
    '../assets/pools/pool3.jpg',
    '../assets/pools/pool4.jpg',
    '../assets/pools/pool5.jpg'
    ];
    let currentIndex = 0;

    // A. Function to update the image and dot indicator
    const updateCarousel = (index) => {
        // Ensure index wraps around
        if (index < 0) {
            currentIndex = images.length - 1;
        } else if (index >= images.length) {
            currentIndex = 0;
        } else {
            currentIndex = index;
        }

        // Set the new image source
        aboutImage.src = images[currentIndex];
        
        // Update the active dot
        document.querySelectorAll('.dot').forEach((dot, i) => {
            dot.classList.toggle('active', i === currentIndex);
        });
    };

    // B. Create the dot indicators dynamically
    images.forEach((_, i) => {
        const dot = document.createElement('span');
        dot.classList.add('dot');
        dot.addEventListener('click', () => updateCarousel(i));
        dotsContainer.appendChild(dot);
    });

    // C. Add event listeners for the navigation buttons
    prevBtn.addEventListener('click', () => updateCarousel(currentIndex - 1));
    nextBtn.addEventListener('click', () => updateCarousel(currentIndex + 1));

    // D. Initialize the carousel on load
    updateCarousel(0); // Display the first image and highlight the first dot
});