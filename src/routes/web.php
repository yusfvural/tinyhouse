<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TinyHouseController as AdminTinyHouseController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Owner\OwnerController;
use App\Http\Controllers\Owner\TinyHouseController as OwnerTinyHouseController;
use App\Http\Controllers\Owner\ReservationController as OwnerReservationController;
use App\Http\Controllers\Owner\ReviewController as OwnerReviewController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TinyHouseController;
use App\Http\Controllers\Tenant\ReservationController as TenantReservationController;
use App\Http\Controllers\Tenant\ReviewController as TenantReviewController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ilan/{tinyHouse}', [TinyHouseController::class, 'show'])->name('tiny-houses.show');
Route::resource('reservations', \App\Http\Controllers\ReservationController::class)->only(['store']);
Route::get('/api/tiny-houses/{tinyHouse}/unavailable-dates', [TinyHouseController::class, 'getUnavailableDates'])->name('tiny-houses.unavailable-dates');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Admin Routes
Route::middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // User Management
    Route::resource('users', UserController::class);

    // Tiny House Management
    Route::resource('tiny-houses', AdminTinyHouseController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);

    // Reservation Management
    Route::resource('reservations', AdminReservationController::class)->only(['index', 'show', 'destroy']);
});

// Owner Routes
Route::middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'index'])->name('dashboard');
    Route::resource('tiny-houses', OwnerTinyHouseController::class);
    Route::resource('reservations', OwnerReservationController::class)->only(['index', 'show', 'update']);
    Route::resource('reviews', OwnerReviewController::class)->only(['index', 'show']);
});

// Tenant Routes
Route::middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':tenant'])->prefix('my-account')->name('tenant.')->group(function () {
    Route::get('/reservations', [TenantReservationController::class, 'index'])->name('reservations.index');
    Route::delete('/reservations/{reservation}', [TenantReservationController::class, 'destroy'])->name('reservations.destroy');

    Route::get('/reviews/create/{reservation}', [TenantReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews', [TenantReviewController::class, 'store'])->name('reviews.store');
});
