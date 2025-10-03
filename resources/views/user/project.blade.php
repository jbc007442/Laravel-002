@extends('user.dashboard') {{-- Assuming your layout file is named dashboard.blade.php --}}

@section('title', 'Report - Laravel') {{-- Dynamic Title --}}

@section('content')
<div class="bg-gray-100 min-h-screen py-10 px-6">
    <h1 class="text-3xl font-extrabold text-gray-800 mb-8">Reports</h1>

    <!-- Card Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden transition transform hover:scale-105 hover:shadow-2xl">
            <img src="https://images.pexels.com/photos/1591055/pexels-photo-1591055.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Card Image" class="w-full h-40 object-cover">
            <div class="p-4">
                <h2 class="text-lg font-bold text-gray-700 mb-2">Sales Report</h2>
                <p class="text-sm text-gray-500 mb-4">Track your sales performance and analytics.</p>
                <button class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">View Report</button>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden transition transform hover:scale-105 hover:shadow-2xl">
            <img src="https://images.pexels.com/photos/3772531/pexels-photo-3772531.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Card Image" class="w-full h-40 object-cover">
            <div class="p-4">
                <h2 class="text-lg font-bold text-gray-700 mb-2">Expense Summary</h2>
                <p class="text-sm text-gray-500 mb-4">Analyze your expenses and optimize costs.</p>
                <button class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">View Summary</button>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden transition transform hover:scale-105 hover:shadow-2xl">
            <img src="https://images.pexels.com/photos/564883/pexels-photo-564883.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Card Image" class="w-full h-40 object-cover">
            <div class="p-4">
                <h2 class="text-lg font-bold text-gray-700 mb-2">Customer Insights</h2>
                <p class="text-sm text-gray-500 mb-4">Understand your customers with detailed insights.</p>
                <button class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">View Insights</button>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden transition transform hover:scale-105 hover:shadow-2xl">
            <img src="https://images.pexels.com/photos/5632397/pexels-photo-5632397.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Card Image" class="w-full h-40 object-cover">
            <div class="p-4">
                <h2 class="text-lg font-bold text-gray-700 mb-2">Revenue Report</h2>
                <p class="text-sm text-gray-500 mb-4">Get a clear view of your revenue streams.</p>
                <button class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">View Report</button>
            </div>
        </div>
    </div>
</div>
@endsection

