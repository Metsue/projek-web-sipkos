<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KosController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kos', [KosController::class, 'index'])->name('kos.index');
Route::get('/kos/{kos}', [KosController::class, 'show'])->name('kos.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/booking/{kos}', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/booking/{kos}', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/booking/status/{booking}', [BookingController::class, 'status'])->name('bookings.status');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
