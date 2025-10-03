@extends('user.dashboard')

@section('title', 'Report - Laravel')

@section('content')

<div class="bg-gray-100 min-h-screen p-6">
    <!-- Cover and Profile Section -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="relative">
            <!-- Cover Image -->
            <img class="w-full h-48 object-cover" src="https://images.pexels.com/photos/338504/pexels-photo-338504.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Cover Image">

            <!-- Profile Section -->
            <div class="absolute bottom-0 left-4 flex items-center space-x-4 transform translate-y-1/2">
                <img class="w-16 h-16 rounded-full border-4 border-white object-cover" src="https://images.pexels.com/photos/4342352/pexels-photo-4342352.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Profile Picture">
                <div>
                    <h1 class="text-lg font-bold text-gray-800">Richard Davis</h1>
                    <p class="text-sm text-gray-500">CEO / Co-Founder</p>
                </div>
            </div>
        </div>
        <div class="px-4 py-6">
            <!-- Tabs -->
            <div class="flex justify-end space-x-4">
                <button id="app-tab" class="tab-button px-4 py-2 bg-gray-200 hover:bg-gray-300 text-sm font-medium rounded-lg shadow active">
                    <i class="fas fa-home mr-2"></i>App
                </button>
                <button id="message-tab" class="tab-button px-4 py-2 bg-gray-200 hover:bg-gray-300 text-sm font-medium rounded-lg shadow">
                    <i class="fas fa-envelope mr-2"></i>Message
                </button>
                <button id="settings-tab" class="tab-button px-4 py-2 bg-gray-200 hover:bg-gray-300 text-sm font-medium rounded-lg shadow">
                    <i class="fas fa-cog mr-2"></i>Settings
                </button>
            </div>
        </div>
    </div>

    <!-- Tab Contents -->
    <div id="tab-content" class="mt-6">
        <!-- App Tab -->
        <div id="app-content" class="tab-content">
            <h2 class="text-xl font-bold text-gray-800 mb-4">App Overview</h2>
            <!-- App Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800">App Card 1</h3>
                    <p class="text-sm text-gray-500 mt-2">
                        This is a description for the first app feature. Learn more about it here.
                    </p>
                    <button class="mt-4 bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                        Learn More
                    </button>
                </div>
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-lg font-bold text-gray-800">App Card 2</h3>
                    <p class="text-sm text-gray-500 mt-2">
                        This is a description for the second app feature. Discover more details.
                    </p>
                    <button class="mt-4 bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                        Discover
                    </button>
                </div>
            </div>
        </div>

        <!-- Message Tab -->
        <div id="message-content" class="tab-content hidden">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Messages</h2>
            <!-- Message UI -->
            <div class="bg-white shadow-md rounded-lg p-4">
                <div class="flex items-center space-x-4">
                    <img src="https://images.pexels.com/photos/29876569/pexels-photo-29876569/free-photo-of-elegant-black-and-white-portrait-of-a-man.jpeg?auto=compress&cs=tinysrgb&w=800" alt="User Avatar" class="w-12 h-12 rounded-full">
                    <div>
                        <h3 class="font-semibold text-gray-800">John Doe</h3>
                        <p class="text-sm text-gray-500">Hey! Can you check this out?</p>
                    </div>
                    <span class="ml-auto text-xs text-gray-400">2m ago</span>
                </div>
            </div>
            <div class="bg-white shadow-md rounded-lg p-4 mt-4">
                <div class="flex items-center space-x-4">
                    <img src="https://images.pexels.com/photos/29877592/pexels-photo-29877592/free-photo-of-portrait-of-a-man-in-urban-setting.jpeg?auto=compress&cs=tinysrgb&w=800" alt="User Avatar" class="w-12 h-12 rounded-full">
                    <div>
                        <h3 class="font-semibold text-gray-800">Jane Smith</h3>
                        <p class="text-sm text-gray-500">Let’s meet at 3 PM today.</p>
                    </div>
                    <span class="ml-auto text-xs text-gray-400">5m ago</span>
                </div>
            </div>
        </div>

        <!-- Settings Tab -->
        <div id="settings-content" class="tab-content hidden">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Settings</h2>
            <!-- Settings Form -->
            <form class="bg-white shadow-md rounded-lg p-6 space-y-4">
                <div>
                    <label class="block text-gray-600 font-medium mb-2" for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="w-full px-4 py-2 border rounded-lg text-gray-800 focus:outline-none focus:ring focus:ring-blue-200"
                        placeholder="Enter your username"
                    />
                </div>
                <div>
                    <label class="block text-gray-600 font-medium mb-2" for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="w-full px-4 py-2 border rounded-lg text-gray-800 focus:outline-none focus:ring focus:ring-blue-200"
                        placeholder="Enter your email"
                    />
                </div>
                <div>
                    <label class="block text-gray-600 font-medium mb-2" for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="w-full px-4 py-2 border rounded-lg text-gray-800 focus:outline-none focus:ring focus:ring-blue-200"
                        placeholder="Enter a new password"
                    />
                </div>
                <button type="submit" class="w-full bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                    Save Changes
                </button>
            </form>
        </div>
    </div>

</div>

@endsection


