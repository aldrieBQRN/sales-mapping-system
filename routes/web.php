<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Artisan;

Route::get('/fix-site', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    return "Application Optimized. Try loading the site now.";
});

// --- Public Routes (No Login Required) ---

// 1. ROOT URL (Now shows the Map immediately)
// This makes https://salesmapping.page.gd load the map directly.
Route::get('/', [MapController::class, 'index'])->name('map.index');

// 2. PUBLIC MAP API (Required for the map to fetch pins)
Route::get('/api/locations', [MapController::class, 'getLocations'])->name('api.locations');

// --- Authentication Routes ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Forgot Password
Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

// Terms
Route::view('/terms', 'terms')->name('terms');

// --- Protected Routes (Require Login) ---
Route::middleware('auth')->group(function () {

    // 1. Dashboard Route
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Client Management
    Route::get('clients/export-pdf', [ClientController::class, 'exportPdf'])->name('clients.export.pdf');
    Route::resource('clients', ClientController::class);

    // 3. Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
