<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParkingSlotController;
use App\Http\Controllers\ParkingEventController;
use App\Http\Controllers\ArduinoController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registration Routes
Route::post('/register/send-otp', [AuthController::class, 'sendOtp'])->name('register.send-otp');
Route::post('/register/verify-otp', [AuthController::class, 'verifyOtp'])->name('register.verify-otp');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Password Reset Routes
Route::post('/forgot-password/send-otp', [AuthController::class, 'sendResetOtp'])->name('password.send-otp');
Route::post('/forgot-password/verify-otp', [AuthController::class, 'verifyResetOtp'])->name('password.verify-otp');
Route::get('/reset-password', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Protected Routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/history', [DashboardController::class, 'history'])->name('dashboard.history');
    Route::get('/dashboard/statistics', [DashboardController::class, 'getStatistics'])->name('dashboard.statistics');

    // Admin only routes
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard/documentation', [DashboardController::class, 'documentation'])->name('dashboard.documentation');
    });

    // Parking Slot Routes
    Route::prefix('slots')->name('slots.')->group(function () {
        Route::get('/', [ParkingSlotController::class, 'index'])->name('index');
        Route::post('/', [ParkingSlotController::class, 'store'])->name('store');
        Route::put('/{slot}', [ParkingSlotController::class, 'update'])->name('update');
        Route::delete('/{slot}', [ParkingSlotController::class, 'destroy'])->name('destroy');
    });

    // Parking Event Routes
    Route::prefix('events')->name('events.')->group(function () {
        Route::get('/', [ParkingEventController::class, 'index'])->name('index');
        Route::get('/{event}', [ParkingEventController::class, 'show'])->name('show');
    });
});