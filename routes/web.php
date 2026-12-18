<?php

use App\Http\Controllers\ScanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CropRecommendationController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', fn() => view('welcome'));
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Farmer routes (must be logged in)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ScanController::class, 'dashboard'])->name('dashboard');
    Route::get('/scan', [ScanController::class, 'create'])->name('scan.create');
    Route::post('/scan', [ScanController::class, 'diagnose'])->name('scan.diagnose');
    Route::get('/scan/{scan}', [ScanController::class, 'result'])->name('scan.result');
    Route::get('/history', [ScanController::class, 'history'])->name('scan.history');
    Route::get('/crop-recommendation', [CropRecommendationController::class, 'index'])->name('crop-recommendation.index');
    Route::post('/crop-recommendation', [CropRecommendationController::class, 'recommend'])->name('crop-recommendation.recommend');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/diseases', [AdminController::class, 'store'])->name('diseases.store');
    Route::delete('/diseases/{disease}', [AdminController::class, 'destroy'])->name('diseases.destroy');
});
