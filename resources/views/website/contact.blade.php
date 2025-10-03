@extends('website.welcome')

@section('title', 'Contact Us - Laravel')

@section('content')

<div class="flex items-center justify-center bg-gray-50 px-6 py-6 min-h-screen">
  <div class=" w-full bg-white shadow-2xl rounded-2xl p-10 overflow-hidden">

    <!-- Header Section -->
    <div class="text-center">
      <h2 class="text-4xl font-extrabold text-gray-800">Get in Touch</h2>
      <p class="text-gray-600 mt-2">
        We'd love to hear from you. Please fill out the form below, and we’ll get back to you shortly!
      </p>
    </div>

    <!-- Form Section -->
    <form action="#" method="POST" class="mt-8 space-y-8">
      @csrf <!-- Include CSRF Token for Security -->

      <!-- Name and Email -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
          <input type="text" id="name" name="name" required placeholder="John Doe"
            class="mt-2 w-full border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-700 sm:text-sm px-4 py-2">
        </div>
        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
          <input type="email" id="email" name="email" required placeholder="john.doe@example.com"
            class="mt-2 w-full border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-700 sm:text-sm px-4 py-2">
        </div>
      </div>

      <!-- Subject -->
      <div>
        <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
        <input type="text" id="subject" name="subject" required placeholder="Your Subject"
          class="mt-2 w-full border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-700 sm:text-sm px-4 py-2">
      </div>

      <!-- Message -->
      <div>
        <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
        <textarea id="message" name="message" rows="4" required placeholder="Your message here..."
          class="mt-2 w-full border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-gray-700 sm:text-sm px-4 py-2"></textarea>
      </div>

      <!-- Submit Button -->
      <div class="text-center">
        <button type="submit"
          class="w-full sm:w-1/2 px-6 py-3 bg-blue-600 text-white font-medium text-lg rounded-lg shadow-md hover:bg-blue-700 focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
          Send Message
        </button>
      </div>
    </form>

    <!-- Contact Info -->
    <div class="mt-10 text-center border-t pt-6 space-y-4">
      <h3 class="text-lg font-medium text-gray-800">Contact Information</h3>
      <div class="flex flex-col md:flex-row justify-center md:space-x-8 text-gray-600">
        <p><strong>Phone:</strong> (123) 456-7890</p>
        <p><strong>Email:</strong> support@example.com</p>
        <p><strong>Address:</strong> 123 Main Street, City, Country</p>
      </div>

      <!-- Social Media Links -->
      <div class="flex justify-center space-x-6 mt-6">
        <a href="#" class="text-blue-600 hover:text-blue-700">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.35C0 23.407.593 24 1.325 24h11.49v-9.294H9.69V11.25h3.125V8.797c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.098 2.796.142v3.24l-1.917.001c-1.503 0-1.793.715-1.793 1.762V11.25h3.586l-.467 3.456H16.56V24h6.115c.73 0 1.324-.593 1.324-1.325V1.325C24 .593 23.407 0 22.675 0z"/>
          </svg>
        </a>
        <a href="#" class="text-blue-400 hover:text-blue-500">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2.04c5.523 0 10.02 4.497 10.02 10.02s-4.497 10.02-10.02 10.02S1.98 17.543 1.98 12 6.477 2.04 12 2.04zm0-.963c-6.072 0-11.015 4.943-11.015 11.015S5.928 23.1 12 23.1c6.072 0 11.015-4.943 11.015-11.015S18.072 1.077 12 1.077zM9.719 16.313v-6.63l5.834 3.315z"/>
          </svg>
        </a>
        <a href="#" class="text-pink-600 hover:text-pink-700">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2.163c3.204 0 3.584.013 4.85.07 1.366.061 2.633.337 3.608 1.313.974.975 1.251 2.242 1.313 3.608.057 1.266.07 1.646.07 4.85s-.013 3.584-.07 4.85c-.061 1.366-.337 2.633-1.313 3.608-.975.974-2.242 1.251-3.608 1.313-1.266.057-1.646.07-4.85.07s-3.584-.013-4.85-.07c-1.366-.061-2.633-.337-3.608-1.313-.974-.975-1.251-2.242-1.313-3.608-.057-1.266-.07-1.646-.07-4.85s.013-3.584.07-4.85c.061-1.366.337-2.633 1.313-3.608C6.343 2.5 7.61 2.224 8.976 2.163c1.266-.057 1.646-.07 4.85-.07zm0-2.163c-3.29 0-3.69.012-4.975.07-1.504.07-2.865.405-3.85 1.39C2.405 2.968 2.07 4.33 2 5.834c-.058 1.285-.07 1.685-.07 4.975s.012 3.69.07 4.975c.07 1.504.405 2.865 1.39 3.85.984.984 2.246 1.32 3.85 1.39 1.285.058 1.685.07 4.975.07s3.69-.012 4.975-.07c1.504-.07 2.865-.405 3.85-1.39.984-.984 1.32-2.246 1.39-3.85.058-1.285.07-1.685.07-4.975s-.012-3.69-.07-4.975c-.07-1.504-.405-2.865-1.39-3.85-.984-.984-2.246-1.32-3.85-1.39-1.285-.058-1.685-.07-4.975-.07z"/>
          </svg>
        </a>
      </div>
    </div>
  </div>
</div>

@endsection
