document.addEventListener('DOMContentLoaded', function() {
    
    const featuredPetGrid = document.getElementById('featuredPetGrid');

    if (featuredPetGrid) {
        // For now, let's simulate some pets
        const dummyFeaturedPets = [
            { name: 'Max', type: 'Dog', age: 'Adult', breed: 'Labrador', description: 'Very friendly and loves walks!', photo_url: 'images/max.jpg' },
            { name: 'Luna', type: 'Cat', age: 'Young', breed: 'Maine Coon', description: 'Curious and playful, loves toys.', photo_url: 'images/luna.jpg' },
            { name: 'Coco', 'type': 'Bird', age: 'Adult', breed: 'Cockatiel', description: 'Sings beautifully and enjoys company.', photo_url: 'images/coco.jpg' }
        ];

        // Clear loading message
        featuredPetGrid.innerHTML = '';

        dummyFeaturedPets.forEach(pet => {
            const petCard = document.createElement('div');
            petCard.classList.add('pet-card');
            petCard.innerHTML = `
                <img src="${pet.photo_url}" alt="${pet.name}">
                <div class="pet-info">
                    <h3>${pet.name}</h3>
                    <p><strong>Type:</strong> ${pet.type}</p>
                    <p><strong>Age:</strong> ${pet.age}</p>
                    <p><strong>Breed:</strong> ${pet.breed}</p>
                    <p class="description">${pet.description}</p>
                </div>
            `;
            featuredPetGrid.appendChild(petCard);
        });
    }

    // Example of a simple hover effect for nav links (already done with pure CSS in style.css, but for JS interactivity)
    const navLinks = document.querySelectorAll('.main-nav ul li a');
    navLinks.forEach(link => {
        link.addEventListener('mouseenter', () => {
            // Add a class for JS-driven effects if needed
        });
        link.addEventListener('mouseleave', () => {
            // Remove class
        });
    });
    // Toggle mobile navigation menu
    const navToggle = document.querySelector('.nav-toggle');
    const mainNav = document.querySelector('.main-nav');

    if (navToggle && mainNav) {
        navToggle.addEventListener('click', () => {
            mainNav.classList.toggle('active');
        });

        // Close menu when a link is clicked
        const navLinks = mainNav.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                mainNav.classList.remove('active');
            });
        });
    }
     function startSlideshow() {
        const slides = document.querySelectorAll('.slideshow-container img');
        let currentSlide = 0;

        if (slides.length === 0) return;

        function showSlide() {
            slides.forEach(slide => {
                slide.classList.remove('active');
            });

            currentSlide++;
            if (currentSlide >= slides.length) {
                currentSlide = 0;
            }

            slides[currentSlide].classList.add('active');
        }

        slides[currentSlide].classList.add('active');
        setInterval(showSlide, 5000); // 5000ms = 5 seconds
    }

    const heroSection = document.querySelector('.hero-section');
    if (heroSection) {
        startSlideshow();
    }
    // You can add more interactive elements here, like image sliders, dynamic content loading, etc.
});