@extends('website.welcome') {{-- Assuming your layout file is named layout.blade.php --}}

@section('title', 'Our Services - Laravel') {{-- Dynamic Title --}}

@section('content')
<div class="bg-gray-50 py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="text-center">
      <h2 class="text-4xl font-bold text-gray-800">Our Services</h2>
      <p class="mt-4 text-gray-600">
        Discover the range of services we offer to help you achieve your goals.
      </p>
    </div>

    <!-- Services Section -->
    <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Service Card 1 -->
      <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:shadow-2xl transition-all duration-200">
        <div class="flex items-center justify-center h-16 w-16 bg-blue-100 text-blue-500 rounded-full mx-auto">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16l4-4m0 0l4-4m-4 4v12"/>
          </svg>
        </div>
        <h3 class="mt-4 text-lg font-semibold text-gray-800">Custom Development</h3>
        <p class="mt-2 text-gray-600">
          Tailored solutions to meet your unique business requirements.
        </p>
      </div>

      <!-- Service Card 2 -->
      <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:shadow-2xl transition-all duration-200">
        <div class="flex items-center justify-center h-16 w-16 bg-green-100 text-green-500 rounded-full mx-auto">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 0a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <h3 class="mt-4 text-lg font-semibold text-gray-800">UI/UX Design</h3>
        <p class="mt-2 text-gray-600">
          Engaging and intuitive designs for exceptional user experiences.
        </p>
      </div>

      <!-- Service Card 3 -->
      <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:shadow-2xl transition-all duration-200">
        <div class="flex items-center justify-center h-16 w-16 bg-yellow-100 text-yellow-500 rounded-full mx-auto">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
        </div>
        <h3 class="mt-4 text-lg font-semibold text-gray-800">Digital Marketing</h3>
        <p class="mt-2 text-gray-600">
          Grow your brand and reach the right audience with our expertise.
        </p>
      </div>

      <!-- Service Card 4 -->
      <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:shadow-2xl transition-all duration-200">
        <div class="flex items-center justify-center h-16 w-16 bg-red-100 text-red-500 rounded-full mx-auto">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h10m-9 4h9" />
          </svg>
        </div>
        <h3 class="mt-4 text-lg font-semibold text-gray-800">Consulting</h3>
        <p class="mt-2 text-gray-600">
          Expert advice to guide your projects to success.
        </p>
      </div>

      <!-- Service Card 5 -->
      <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:shadow-2xl transition-all duration-200">
        <div class="flex items-center justify-center h-16 w-16 bg-purple-100 text-purple-500 rounded-full mx-auto">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16l4-4m0 0l4-4m-4 4v12" />
          </svg>
        </div>
        <h3 class="mt-4 text-lg font-semibold text-gray-800">E-Commerce Solutions</h3>
        <p class="mt-2 text-gray-600">
          Complete solutions to launch and grow your online store.
        </p>
      </div>

      <!-- Service Card 6 -->
      <div class="bg-white shadow-lg rounded-lg p-6 text-center hover:shadow-2xl transition-all duration-200">
        <div class="flex items-center justify-center h-16 w-16 bg-teal-100 text-teal-500 rounded-full mx-auto">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V5a2 2 0 00-2-2h-4M4 19v-4a2 2 0 012-2h12a2 2 0 012 2v4" />
          </svg>
        </div>
        <h3 class="mt-4 text-lg font-semibold text-gray-800">Cloud Solutions</h3>
        <p class="mt-2 text-gray-600">
          Harness the power of cloud computing to streamline your business.
        </p>
      </div>
    </div>
  </div>
</div>
@endsection

