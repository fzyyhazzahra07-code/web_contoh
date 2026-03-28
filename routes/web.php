<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\VideoController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\VideoController as AdminVideoController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;

// ==================== FRONTEND ROUTES ====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/video', [VideoController::class, 'index'])->name('video');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');

// ==================== ADMIN ROUTES ====================
Route::prefix('admin')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Profile Management
    Route::resource('profile', ProfileController::class);

    // Video Management
    Route::resource('video', AdminVideoController::class);

    // Gallery Management
    Route::resource('gallery', AdminGalleryController::class);
});
