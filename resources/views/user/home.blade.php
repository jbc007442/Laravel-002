@extends('user.dashboard')

@section('title', 'Dashboard - Laravel')

@section('content')

<div class="px-6 py-4">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Card 1 -->
        <div class="glass-card p-6 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Total Users</h3>
                <p class="text-2xl font-bold text-blue-600">1,245</p>
            </div>
            <div class="icon bg-blue-100 p-4 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 text-blue-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 6h18M3 14h18M3 18h18" />
                </svg>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="glass-card p-6 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">New Orders</h3>
                <p class="text-2xl font-bold text-green-600">378</p>
            </div>
            <div class="icon bg-green-100 p-4 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 text-green-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 6h18M3 14h18M3 18h18" />
                </svg>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="glass-card p-6 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Revenue</h3>
                <p class="text-2xl font-bold text-yellow-600">$12,345</p>
            </div>
            <div class="icon bg-yellow-100 p-4 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 text-yellow-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 6h18M3 14h18M3 18h18" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Recent Activities Section -->
    <div class="mt-10 glass-card p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Recent Activities</h3>
        <div class="overflow-x-auto">
            <table class="w-full bg-white bg-opacity-60 backdrop-filter backdrop-blur-md rounded-lg">
                <thead class="bg-gray-200 bg-opacity-60">
                    <tr>
                        <th class="px-4 py-2 text-left text-gray-700 font-medium">Activity</th>
                        <th class="px-4 py-2 text-left text-gray-700 font-medium">Date</th>
                        <th class="px-4 py-2 text-left text-gray-700 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="hover:bg-gray-100">
                        <td class="px-4 py-2 text-gray-600">Updated Profile</td>
                        <td class="px-4 py-2 text-gray-500">2024-12-20</td>
                        <td class="px-4 py-2 text-green-600">Completed</td>
                    </tr>
                    <tr class="hover:bg-gray-100">
                        <td class="px-4 py-2 text-gray-600">Submitted Report</td>
                        <td class="px-4 py-2 text-gray-500">2024-12-18</td>
                        <td class="px-4 py-2 text-yellow-600">Pending</td>
                    </tr>
                    <tr class="hover:bg-gray-100">
                        <td class="px-4 py-2 text-gray-600">Completed Task</td>
                        <td class="px-4 py-2 text-gray-500">2024-12-15</td>
                        <td class="px-4 py-2 text-green-600">Completed</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Glassmorphism CSS -->
<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection

