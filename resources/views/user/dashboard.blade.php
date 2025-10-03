<x-app-layout>
    <!-- Main Layout -->
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white h-full hidden md:flex flex-col">
            <div class="py-4">
                <!-- Sidebar Header -->
                <div class="text-center font-bold text-xl mb-4">Dashboard</div>
                <!-- Sidebar Links -->
                <nav class="space-y-2 px-4">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 bg-gray-700 rounded hover:bg-gray-600 transition">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        Dashboard
                    </a>
                    <a href="{{ route('dashboard.reports') }}" class="flex items-center px-4 py-2 bg-gray-700 rounded hover:bg-gray-600 transition">
                        <i class="fas fa-chart-bar mr-3"></i>
                        Report
                    </a>
                    <a href="{{ route('dashboard.project') }}" class="flex items-center px-4 py-2 bg-gray-700 rounded hover:bg-gray-600 transition">
                        <i class="fas fa-clipboard-list mr-3"></i>
                        Projects
                    </a>
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 bg-gray-700 rounded hover:bg-gray-600 transition">
                        <i class="fas fa-cogs mr-3"></i>
                        Settings
                    </a>
                </nav>
            </div>
        </aside>


        <!-- Main Content -->
        <div class="flex-1 flex flex-col">

            <!-- Content Section -->
            <main class="flex-1 overflow-y-auto px-4 py-6">
                @yield('content')
            </main>
        </div>
    </div>
</x-app-layout>


