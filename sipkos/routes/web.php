<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KosController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kos', [KosController::class, 'index'])->name('kos.index');
Route::get('/kos/{kos:slug}', [KosController::class, 'show'])->name('kos.show');
Route::get('/kos/{kos:slug}/detail-ajax', [KosController::class, 'getDetailAjax'])->name('kos.detail-ajax');
Route::post('/kos/filter', [HomeController::class, 'filterKos'])->name('kos.filter');
Route::post('/kos/by-distance', [HomeController::class, 'getKosByDistance'])->name('kos.by-distance');
Route::get('/search', [HomeController::class, 'searchKos'])->name('search');

// Guest Routes (Login & Register)
Route::middleware('guest')->group(function () {
    // User Login
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

    // User Register
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');

    // Admin Login
    Route::get('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLoginPost'])->name('admin.login.post');
});

// User Routes
Route::middleware(['auth', 'user'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('user.dashboard');
    
    // Booking Routes
    Route::get('/booking/{kos:slug}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/{kos:slug}', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('booking.my-bookings');
    Route::get('/booking/{booking}/payment', [BookingController::class, 'paymentForm'])->name('booking.payment');
    Route::post('/booking/{booking}/upload-proof', [BookingController::class, 'uploadPaymentProof'])->name('booking.upload-proof');
    Route::post('/booking/{booking}/cancel', [BookingController::class, 'cancelBooking'])->name('booking.cancel');
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin Routes
Route::prefix('/admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Kos Management
    Route::get('/kos', [AdminController::class, 'kosIndex'])->name('admin.kos.index');
    Route::get('/kos/create', [AdminController::class, 'kosCreate'])->name('admin.kos.create');
    Route::post('/kos', [AdminController::class, 'kosStore'])->name('admin.kos.store');
    Route::get('/kos/{kos}/edit', [AdminController::class, 'kosEdit'])->name('admin.kos.edit');
    Route::put('/kos/{kos}', [AdminController::class, 'kosUpdate'])->name('admin.kos.update');
    Route::delete('/kos/{kos}', [AdminController::class, 'kosDelete'])->name('admin.kos.delete');

    // Booking Management
    Route::get('/booking', [AdminController::class, 'bookingIndex'])->name('admin.booking.index');
    Route::get('/booking/{booking}', [AdminController::class, 'bookingDetail'])->name('admin.booking.detail');
    Route::post('/booking/{booking}/approve', [AdminController::class, 'bookingApprove'])->name('admin.booking.approve');
    Route::post('/booking/{booking}/reject', [AdminController::class, 'bookingReject'])->name('admin.booking.reject');

    // Payment Management
    Route::get('/payment', [AdminController::class, 'paymentIndex'])->name('admin.payment.index');
    Route::post('/payment/{payment}/verify', [AdminController::class, 'paymentVerify'])->name('admin.payment.verify');
    Route::post('/payment/{payment}/reject', [AdminController::class, 'paymentReject'])->name('admin.payment.reject');

    // Fasilitas Management
    Route::get('/fasilitas', [AdminController::class, 'fasilitasIndex'])->name('admin.fasilitas.index');
    Route::get('/fasilitas/create', [AdminController::class, 'fasilitasCreate'])->name('admin.fasilitas.create');
    Route::post('/fasilitas', [AdminController::class, 'fasilitasStore'])->name('admin.fasilitas.store');
    Route::get('/fasilitas/{fasilitas}/edit', [AdminController::class, 'fasilitasEdit'])->name('admin.fasilitas.edit');
    Route::put('/fasilitas/{fasilitas}', [AdminController::class, 'fasilitasUpdate'])->name('admin.fasilitas.update');
    Route::delete('/fasilitas/{fasilitas}', [AdminController::class, 'fasilitasDelete'])->name('admin.fasilitas.delete');

    // User Management
    Route::get('/user', [AdminController::class, 'userIndex'])->name('admin.user.index');
    Route::post('/user/{user}/toggle-status', [AdminController::class, 'userStatusToggle'])->name('admin.user.toggle-status');

    // Logout
    Route::post('/logout', [AuthController::class, 'adminLogout'])->name('admin.logout');
});

