<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home - Laravel</title>

    <!-- Tailwind CSS CDN -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1D4ED8',
                        secondary: '#F59E0B',
                    },
                },
            },
        };
    </script>
    <style>
        nav {
    transition: all 0.4s ease-in-out;
}
    </style>
    <style>
        body {
           font-family: 'Inter', sans-serif;
       }

       /* Testimonials */
       .perspective-1000 {
           perspective: 1000px;
       }

       #carousel-inner {
           display: flex;
           justify-content: center;
           align-items: center;
           height: 100%;
           transform-style: preserve-3d;
           animation: rotateCarousel 10s linear infinite;
       }

       #carousel-inner div {
           position: absolute;
           width: 250px;
           height: 150px;
           background: white;
           border-radius: 12px;
           box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
           display: flex;
           flex-direction: column;
           justify-content: center;
           align-items: center;
           text-align: center;
           transform-style: preserve-3d;
           backface-visibility: hidden;
           transition: transform 1s ease-in-out;
       }

       @keyframes rotateCarousel {
           0% {
               transform: rotateY(0deg);
           }
           100% {
               transform: rotateY(-360deg);
           }
       }

       /* FAQs */
       /* FAQs Styling */
       #faqs {
           padding: 50px 20px;
           background: #f8fafc; /* Light background color */
       }

       #faqs h2 {
           color: #2d3748; /* Darker text color */
           margin-bottom: 20px;
           font-size: 2.5rem; /* Larger font size */
       }

       .faq-item {
           border: 1px solid #e2e8f0; /* Light border */
           border-radius: 10px;
           overflow: hidden;
           box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05); /* Subtle shadow */
           transition: transform 0.3s ease, box-shadow 0.3s ease;
       }

       .faq-item:hover {
           transform: translateY(-5px); /* Slight lift effect on hover */
           box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1); /* Enhanced shadow */
       }

       .faq-question {
           background-color: #edf2f7; /* Light gray background */
           padding: 15px 20px;
           cursor: pointer;
           font-size: 1.2rem;
           font-weight: 600;
           display: flex;
           justify-content: space-between;
           align-items: center;
           transition: background-color 0.3s ease;
       }

       .faq-question:hover {
           background-color: #e2e8f0; /* Slightly darker on hover */
       }

       .faq-question span {
           font-size: 1.5rem;
           font-weight: bold;
           color: #005eff; /* Darker text color */
       }

       .faq-answer {
           max-height: 0;
           overflow: hidden;
           transition: max-height 0.3s ease, padding 0.3s ease;
           padding: 0 20px; /* Default padding when closed */
           font-size: 1rem;
           color: #4a5568;
           background: white;
           border-top: 1px solid #e2e8f0;
       }

       .faq-item.open .faq-question {
           background-color: #e2e8f0; /* Highlight the open question */
           color: #2d3748; /* Darker text for emphasis */
       }

       .faq-item.open .faq-question span {
           transform: rotate(0deg); /* Rotate the "+" to look like "x" */
           transition: transform 0.3s ease;
       }

       .faq-item.open .faq-answer {
           display: block;
           max-height: 200px; /* Adjust to fit your content */
           padding: 15px 20px; /* Add padding when open */
       }

       </style>


<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class=" flex flex-col">
        <!-- Navbar -->
        <x-navbar />

        <!-- Main Content -->
        @yield('content')

        <!-- Footer -->
        <x-footer />
    </div>

    <!-- JavaScript for Dropdown -->
    <script>
        document.getElementById('authDropdownToggle').addEventListener('click', function() {
            const dropdown = document.getElementById('authDropdown');
            dropdown.classList.toggle('hidden');
        });


        document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.querySelector('nav'); // Select the navbar element
    const navbarContent = navbar.querySelector('div'); // Select the first child <div> inside the navbar

    if (!navbar || !navbarContent) {
        console.error('Navbar or Navbar Content not found');
        return;
    }

    // Add scroll event listener
    window.addEventListener('scroll', () => {
        if (window.scrollY > 80) {
            navbar.classList.remove('top-0'); // Add sticky styles
            navbar.classList.add('top-10', 'rounded-2xl', 'container'); // Remove spacing from the top
            navbarContent.classList.remove('container', 'mx-auto'); // Add container alignment
        } else {
            navbar.classList.add('bg-white', 'top-0'); // Remove sticky styles
            navbar.classList.remove('top-10', 'rounded-2xl'); // Add spacing back
            navbarContent.classList.add('container', 'mx-auto'); // Remove container alignment
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const testimonialsData = [
        { name: 'John Doe', text: 'This application is incredible!', role: 'CEO, TechCorp' },
        { name: 'Jane Smith', text: 'Amazing design and features!', role: 'CMO, InnovateX' },
        { name: 'James Brown', text: 'Highly recommend this!', role: 'Founder, StartupWorks' },
    ];

    // Testimonials Carousel
    const carouselInner = document.getElementById('carousel-inner');
    const radius = 250; // Radius for 3D effect
    const angle = 360 / testimonialsData.length;

    testimonialsData.forEach((testimonial, index) => {
        const card = document.createElement('div');
        card.style.transform = `rotateY(${index * angle}deg) translateZ(${radius}px)`;
        card.innerHTML = `
            <p class="text-gray-600 italic mb-4">"${testimonial.text}"</p>
            <h3 class="text-lg font-semibold text-gray-800">${testimonial.name}</h3>
            <p class="text-sm text-gray-500">${testimonial.role}</p>
        `;
        carouselInner.appendChild(card);
    });
});


//faqdata on home.blade.php

document.addEventListener('DOMContentLoaded', () => {
    const faqsData = [
        { question: 'What is this app about?', answer: 'This app helps streamline workflows with modern features.' },
        { question: 'How can I get started?', answer: 'Click "Get Started" to begin your journey.' },
        { question: 'Is there a community for support?', answer: 'Yes, join our active community for help.' },
    ];

    // Select the FAQs container
    const faqsContainer = document.querySelector('#faqs .space-y-6');

    if (!faqsContainer) {
        console.error("FAQs container not found");
        return;
    }

    // Dynamically create FAQ items
    faqsData.forEach((faq, index) => {
        const faqItem = document.createElement('div');
        faqItem.classList.add('faq-item');

        faqItem.innerHTML = `
            <div class="faq-question">
                ${faq.question}
                <span class="text-gray-600">+</span>
            </div>
            <div class="faq-answer">
                ${faq.answer}
            </div>
        `;

        faqsContainer.appendChild(faqItem);

        // Add event listener to toggle the FAQ
        const faqQuestion = faqItem.querySelector('.faq-question');
        faqQuestion.addEventListener('click', () => {
            faqItem.classList.toggle('open'); // Add/remove "open" class

            // Update "+" to "-" and vice versa
            const span = faqQuestion.querySelector('span');
            span.textContent = faqItem.classList.contains('open') ? '-' : '+';
        });
    });
});

    </script>
</body>
</html>
