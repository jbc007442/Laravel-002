@extends('website.welcome') {{-- Assuming your layout file is named layout.blade.php --}}

@section('title', 'About - Laravel') {{-- Dynamic Title --}}

@section('content')
<body class="bg-gray-100 text-gray-800">
    <!-- Hero Section -->
    <header class="bg-blue-600 text-white">
        <div class="container mx-auto px-6 py-12 text-center">
            <h1 class="text-4xl font-bold mb-4">About Us</h1>
            <p class="text-lg">
                Discover who we are, what we stand for, and our mission to serve you better.
            </p>
        </div>
    </header>

    <!-- Mission Statement -->
    <section class="py-12">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-semibold mb-6">Our Mission</h2>
            <p class="text-lg leading-relaxed max-w-3xl mx-auto">
                At <strong>Our Company</strong>, our mission is to provide innovative and high-quality solutions to our customers while fostering a culture of creativity, respect, and integrity.
            </p>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-12 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-semibold text-center mb-8">Meet Our Team</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Team Member -->
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <img src="https://via.placeholder.com/150" alt="Team Member" class="mx-auto rounded-full mb-4 w-32 h-32">
                    <h3 class="text-xl font-bold">John Doe</h3>
                    <p class="text-gray-600">Founder & CEO</p>
                </div>
                <!-- Team Member -->
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <img src="https://via.placeholder.com/150" alt="Team Member" class="mx-auto rounded-full mb-4 w-32 h-32">
                    <h3 class="text-xl font-bold">Jane Smith</h3>
                    <p class="text-gray-600">Chief Operating Officer</p>
                </div>
                <!-- Team Member -->
                <div class="bg-white rounded-lg shadow-md p-6 text-center">
                    <img src="https://via.placeholder.com/150" alt="Team Member" class="mx-auto rounded-full mb-4 w-32 h-32">
                    <h3 class="text-xl font-bold">Emily Johnson</h3>
                    <p class="text-gray-600">Head of Marketing</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-12">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-semibold mb-6">Our Values</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Value -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-4">Innovation</h3>
                    <p>We are committed to fostering creativity and pushing boundaries to deliver outstanding solutions.</p>
                </div>
                <!-- Value -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-4">Integrity</h3>
                    <p>We believe in doing the right thing, always acting ethically and transparently.</p>
                </div>
                <!-- Value -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold mb-4">Excellence</h3>
                    <p>We strive for excellence in every project we undertake, ensuring customer satisfaction.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-12 bg-blue-600 text-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-semibold mb-6">Want to Learn More?</h2>
            <p class="mb-6">
                We’re here to answer your questions and help you get to know us better.
            </p>
            <a href="/contact" class="bg-white text-blue-600 px-6 py-3 rounded-lg font-bold hover:bg-gray-200">
                Contact Us
            </a>
        </div>
    </section>
</body>
@endsection
