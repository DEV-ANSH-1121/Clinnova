<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\GalleryController;

// API v1 routes
Route::prefix('v1')->group(function () {
    // Public routes (with language middleware)
    Route::middleware(['api', 'api.language'])->group(function () {
        // Auth routes
        Route::post('/signup', [AuthController::class, 'signup']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('/reset-password', [AuthController::class, 'resetPassword']);

        // Public content routes
        Route::get('/home', [HomeController::class, 'index']);
        Route::post('/services', [ServiceController::class, 'index']);
        Route::get('/services/{id}', [ServiceController::class, 'show']);
        Route::post('/doctors', [DoctorController::class, 'index']);
        Route::get('/doctors/{id}', [DoctorController::class, 'show']);
        Route::get('/gallery', [GalleryController::class, 'index']);
        Route::get('/gallery/{categoryId}', [GalleryController::class, 'show']);
    });

    // Protected routes (require authentication)
    Route::middleware(['api', 'api.language', 'auth:sanctum'])->group(function () {
        // Profile routes
        Route::get('/profile', [ProfileController::class, 'show']);
        Route::put('/profile', [ProfileController::class, 'update']);
        Route::post('/change-password', [ProfileController::class, 'changePassword']);

        // Logout
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});
