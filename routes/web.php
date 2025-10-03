<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', function () {
    return view('website.home');
})->name('home'); // Add a name for the home route for better referencing.

Route::get('/about', function () {
    return view('website.about');
})->name('about');

Route::get('/contact', function () {
    return view('website.contact');
})->name('contact');

Route::get('/services', function () {
    return view('website.service');
})->name('services');

// User Dashboard Routes (Authenticated & Verified)
Route::middleware(['auth', 'verified'])->prefix('dashboard')->group(function () {
    Route::get('/', function () {
        return view('user.home');
    })->name('dashboard');

    Route::get('/project', function () {
        return view('user.project');
    })->name('dashboard.project');

    Route::get('/reports', function () {
        return view('user.report');
    })->name('dashboard.reports');

    // Example for Settings Route
    Route::get('/settings', function () {
        return view('user.settings');
    })->name('dashboard.settings');
});

// Admin Dashboard Route (Admin Middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('admin.dashboard');

    // Add more admin-specific routes here, e.g.:
    Route::get('/users', [HomeController::class, 'manageUsers'])->name('admin.users');
});

// Profile Routes (Authenticated Users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Include Auth Routes
require __DIR__.'/auth.php';
