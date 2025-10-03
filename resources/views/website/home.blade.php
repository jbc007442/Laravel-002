@extends('website.welcome') {{-- Assuming your layout file is named layout.blade.php --}}

@section('title', 'Home - Laravel') {{-- Dynamic Title --}}

@section('content')
<style>
    /* 3D Transition Effect for Card Container */
    #cards {
        transition: transform 0.8s ease-in-out, opacity 0.8s ease-in-out;
        transform-origin: center;
        opacity: 1;
    }

    /* View Buttons */
    .view-button {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.2rem;
        font-size: 0.9rem;
        font-weight: 600;
        border-radius: 30px;
        transition: background-color 0.3s, color 0.3s, transform 0.3s;
        background: linear-gradient(to right, #e0eafc, #cfdef3); /* Gradient background */
        color: #1f2937; /* Dark gray text */
        cursor: pointer;
        border: none;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Subtle shadow */
    }

    .view-button:hover {
        background: linear-gradient(to right, #cfdef3, #e0eafc); /* Reverse gradient on hover */
        transform: translateY(-2px); /* Slight lift */
    }

    .view-button.active {
        background: linear-gradient(to right, #3b82f6, #60a5fa); /* Blue gradient for active button */
        color: white; /* White text for active button */
        box-shadow: 0 6px 12px rgba(59, 130, 246, 0.3); /* Stronger shadow */
    }

    /* Card Grid Views */
    .grid-view {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 2rem;
    }

    .column-view {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 2rem;
    }

    .list-view {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    /* Card Styling */
    .card {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        background: linear-gradient(to right, #ffffff, #f8f9fa); /* Light gradient */
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        padding: 1.5rem;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-10px); /* Lift effect */
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2); /* Enhanced shadow */
    }

    /* Card Decorative Accent */
    .card::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.15), transparent 70%);
        z-index: 0;
        transition: transform 0.4s;
    }

    .card:hover::before {
        transform: scale(1.2); /* Slight zoom on hover */
    }

    /* Card Content */
    .card h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        z-index: 1; /* Above decorative accent */
    }

    .card p {
        font-size: 1rem;
        color: #6b7280;
        z-index: 1; /* Above decorative accent */
    }

    /* Icon Styling */
    .card i {
        font-size: 1.5rem;
        color: #3b82f6;
    }

    </style>




<div id="hero" class="bg-gradient-to-r from-blue-200 to-gray-200 text-black py-20">
    <div class="container mx-auto text-center px-6">
        <h1 class="text-5xl font-bold mb-6">Welcome to Your Dream Application</h1>
        <p class="text-lg mb-8">
            Experience modern design, unmatched functionality, and the ultimate luxury in one place.
        </p>
        <button id="cta-button" class="bg-white text-blue-800 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Get Started
        </button>
    </div>
</div>


<div id="testimonials" class="bg-gray-100 py-16">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold text-center text-gray-800 mb-10">What Our Clients Say</h2>
        <div id="carousel" class="relative perspective-1000 h-64">
            <div id="carousel-inner" class="absolute inset-0 transform-style-3d">
                <!-- Testimonials will be dynamically added -->
            </div>
        </div>
    </div>
</div>



<div id="faqs" class="bg-white py-16">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold text-center text-gray-800 mb-10">Frequently Asked Questions</h2>
        <div class="space-y-6">
            <!-- FAQs will be dynamically added -->
        </div>
    </div>
</div>


<div id="controls" class="bg-gray-100 py-6">
    <div class="container mx-auto flex justify-center space-x-4">
        <button
            class="view-button active flex items-center gap-2 px-4 py-2 text-sm font-semibold rounded-lg bg-blue-500 text-white shadow-md hover:bg-blue-600 transition"
            data-view="grid"
        >
            <i class="fas fa-th-large"></i> Grid View
        </button>
        <button
            class="view-button flex items-center gap-2 px-4 py-2 text-sm font-semibold rounded-lg bg-gray-200 text-gray-700 shadow-md hover:bg-gray-300 transition"
            data-view="column"
        >
            <i class="fas fa-columns"></i> Column View
        </button>
    </div>
</div>

<div id="card-container" class="bg-gray-100 py-16">
    <div class="container mx-auto">
        <div
            id="cards"
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 transition-transform duration-700 ease-in-out"
        >
            @for ($i = 1; $i <= 8; $i++)
                <div class="card bg-white rounded-lg shadow-lg hover:shadow-xl hover:-translate-y-2 transition-transform duration-300 overflow-hidden">
                    <!-- Card Image -->
                    <div class="w-full h-40 bg-gray-200">
                        <img
                            src="https://images.pexels.com/photos/6861153/pexels-photo-6861153.jpeg?auto=compress&cs=tinysrgb&w=800+{{ $i }}"
                            alt="Card Image {{ $i }}"
                            class="object-cover w-full h-full"
                        />
                    </div>

                    <!-- Card Content -->
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2 mb-3">
                            <i class="fas fa-layer-group text-blue-500"></i> Card {{ $i }}
                        </h3>
                        <p class="text-sm text-gray-600 flex items-center gap-2">
                            <i class="fas fa-info-circle text-gray-400"></i>
                            This is a description for card {{ $i }}. It dynamically adjusts to the selected view.
                        </p>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>





@endsection


<script>
document.addEventListener("DOMContentLoaded", () => {
    const buttons = document.querySelectorAll(".view-button");
    const cards = document.getElementById("cards");

    buttons.forEach((button) => {
        button.addEventListener("click", () => {
            // Remove active class from all buttons
            buttons.forEach((btn) => btn.classList.remove("active"));
            button.classList.add("active");

            // Apply 3D left-to-right curvy transition effect
            cards.style.transform = "perspective(1000px) rotateY(-20deg)";
            cards.style.opacity = "0";

            setTimeout(() => {
                // Update the view layout with Grid or Column design
                const view = button.dataset.view;
                if (view === "grid") {
                    cards.className =
                        "grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 transition-transform duration-700 ease-in-out";
                } else if (view === "column") {
                    cards.className =
                        "grid grid-cols-1 md:grid-cols-2 gap-8 bg-gray-100 p-4 rounded-lg";
                }

                // Reset the 3D effect
                cards.style.transform = "perspective(1000px) rotateY(0deg)";
                cards.style.opacity = "1";
            }, 800); // Match the CSS transition duration
        });
    });
});

</script>

