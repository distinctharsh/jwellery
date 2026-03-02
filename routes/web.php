<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Admin authentication routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Authentication routes (no middleware)
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    
    // Protected admin routes
    Route::middleware('admin')->group(function () {
        Route::get('/', [HomepageController::class, 'index'])->name('dashboard');
        Route::post('/hero', [HomepageController::class, 'updateHero'])->name('hero.update');

        Route::post('/categories', [HomepageController::class, 'storeCategory'])->name('categories.store');
        Route::put('/categories/{category}', [HomepageController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [HomepageController::class, 'destroyCategory'])->name('categories.destroy');

        Route::post('/best-sellers', [HomepageController::class, 'storeBestSeller'])->name('best-sellers.store');
        Route::put('/best-sellers/{bestSeller}', [HomepageController::class, 'updateBestSeller'])->name('best-sellers.update');
        Route::delete('/best-sellers/{bestSeller}', [HomepageController::class, 'destroyBestSeller'])->name('best-sellers.destroy');
    });
});
