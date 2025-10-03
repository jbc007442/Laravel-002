<nav class="container mx-auto bg-gray-50 text-black relative sticky top-0 z-50">
    <div class=" px-6 py-4 flex justify-between items-center">
        <!-- Logo -->
        <div class="text-lg font-bold flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01-6.16-2.072 12.083 12.083 0 01-6.16 2.072L12 14z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14v6" />
            </svg>
            <span>TARUN APP</span>
        </div>

        <!-- Navigation Links -->

        <div class="hidden md:flex space-x-6 t">
            <a href="{{ url('/') }}" class="relative text-black hover:text-gray-500 group">
                Home
                <span class="absolute left-0 bottom-0 h-0.5 w-full bg-blue-300 scale-x-0 transition-transform duration-700 group-hover:scale-x-100 origin-left"></span>
            </a>
            <a href="{{ url('/services') }}" class="relative text-black hover:text-gray-500 group">
                Services
                <span class="absolute left-0 bottom-0 h-0.5 w-full bg-blue-300 scale-x-0 transition-transform duration-700 group-hover:scale-x-100 origin-left"></span>
            </a>
            <a href="{{ url('/about') }}" class="relative text-black hover:text-gray-500 group">
                About Us
                <span class="absolute left-0 bottom-0 h-0.5 w-full bg-blue-300 scale-x-0 transition-transform duration-700 group-hover:scale-x-100 origin-left"></span>
            </a>
            <a href="{{ url('/contact') }}" class="relative text-black hover:text-gray-500 group">
                Contact
                <span class="absolute left-0 bottom-0 h-0.5 w-full bg-blue-300 scale-x-0 transition-transform duration-700 group-hover:scale-x-100 origin-left"></span>
            </a>
        </div>


        <!-- Auth Dropdown -->
        <div class="relative">
            <button id="authDropdownToggle" class="bg-[#F59E0B] hover:bg-yellow-500 px-4 py-2 rounded text-white focus:outline-none">
                Menu
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4 inline ml-1">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div id="authDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded shadow-lg py-2 hidden">
                @auth
                    @if (Auth::user()->usertype === 'admin')
                        <a href="{{ url('admin/dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Admin Dashboard</a>
                    @else
                        <a href="{{ url('/dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Register</a>
                    @endif
                @endauth
            </div>
        </div>

        <!-- Mobile Navigation Toggle -->
        <button id="mobileNavToggle" class="md:hidden text-white focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16m-7 6h7" />
            </svg>
        </button>
    </div>

    <!-- Mobile Navigation Links -->
    <div id="mobileNav" class="hidden md:hidden bg-[#1D4ED8] text-white">
        <a href="{{ url('/') }}" class="block px-6 py-2 hover:bg-[#1a3bb5]">Home</a>
        <a href="{{ url('/services') }}" class="block px-6 py-2 hover:bg-[#1a3bb5]">Services</a>
        <a href="{{ url('/about') }}" class="block px-6 py-2 hover:bg-[#1a3bb5]">About Us</a>
        <a href="{{ url('/contact') }}" class="block px-6 py-2 hover:bg-[#1a3bb5]">Contact</a>
    </div>
</nav>
