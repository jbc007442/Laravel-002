<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Dashboard</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-gray-800 text-white flex flex-col fixed lg:static lg:translate-x-0 transition-transform transform -translate-x-full z-20">
            <div class="py-6 px-4 text-center text-xl font-bold border-b border-gray-700">
                Admin Dashboard
            </div>
            <nav class="flex-1 px-4 mt-4 space-y-2">
                <a href="#" class="block py-2 px-4 rounded hover:bg-gray-700">Dashboard</a>
                <a href="#" class="block py-2 px-4 rounded hover:bg-gray-700">Users</a>
                <a href="#" class="block py-2 px-4 rounded hover:bg-gray-700">Reports</a>
                <a href="#" class="block py-2 px-4 rounded hover:bg-gray-700">Settings</a>
                <a href="#" class="block py-2 px-4 rounded hover:bg-gray-700">Profile</a>
                <a href="#" class="block py-2 px-4 rounded hover:bg-gray-700">Logout</a>
            </nav>
            <footer class="px-4 py-2 text-center text-sm text-gray-400 border-t border-gray-700">
                &copy; 2024 Admin Dashboard
            </footer>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 bg-gray-100 p-6 transition-all duration-300">
            <!-- Header -->
            <header class="flex justify-between items-center mb-6">
                <!-- Sidebar Toggle Button -->
                <button id="sidebarToggle" class="text-gray-800 lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
                <h1 class="text-2xl font-semibold text-gray-800">Dashboard Overview</h1>

                <!-- Dropdown Menu -->
                <div class="relative">
                    <button id="dropdownToggle" class="bg-gray-800 text-white px-4 py-2 rounded focus:outline-none">
                        Admin
                        <svg class="w-4 h-4 inline ml-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div id="dropdownMenu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-2 hidden">
                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Settings</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-responsive-nav-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-responsive-nav-link>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-lg font-semibold text-gray-700">Total Users</h2>
                    <p class="mt-2 text-3xl font-bold text-gray-800">1,245</p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-lg font-semibold text-gray-700">Reports Generated</h2>
                    <p class="mt-2 text-3xl font-bold text-gray-800">342</p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-lg font-semibold text-gray-700">System Uptime</h2>
                    <p class="mt-2 text-3xl font-bold text-gray-800">99.9%</p>
                </div>
            </div>

            <!-- Table Section -->
            <div class="mt-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Recent Activities</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white rounded-lg shadow-md">
                        <thead>
                            <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-left">Activity</th>
                                <th class="py-3 px-6 text-center">Status</th>
                                <th class="py-3 px-6 text-center">Date</th>
                                <th class="py-3 px-6 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 text-sm">
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="py-3 px-6 text-left">User John updated profile</td>
                                <td class="py-3 px-6 text-center">
                                    <span class="bg-green-200 text-green-700 py-1 px-3 rounded-full text-xs">Completed</span>
                                </td>
                                <td class="py-3 px-6 text-center">2024-12-20</td>
                                <td class="py-3 px-6 text-center">
                                    <button class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600 text-xs">View</button>
                                    <button class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600 text-xs">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- JavaScript for Sidebar and Dropdown -->
    <script>
        // Toggle Sidebar
        document.getElementById('sidebarToggle').addEventListener('click', () => {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        });

        // Toggle Dropdown Menu
        document.getElementById('dropdownToggle').addEventListener('click', () => {
            const dropdownMenu = document.getElementById('dropdownMenu');
            dropdownMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
