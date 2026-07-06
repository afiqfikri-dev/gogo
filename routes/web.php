<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ManagerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
Route::get('/activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');
Route::get('/activities/{activity}/availability', [ActivityController::class, 'availability'])->name('activities.availability');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/checkout/{booking}', [BookingController::class, 'checkout'])->name('checkout.show');
    Route::post('/checkout/{booking}', [BookingController::class, 'pay'])->name('checkout.pay');
    Route::get('/confirmation/{booking}', [BookingController::class, 'confirmation'])->name('confirmation.show');
    Route::get('/reviews/create/{booking}', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/reviews/{booking}', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
});

Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/activities', [AdminController::class, 'activities'])->name('activities');
    Route::post('/activities', [AdminController::class, 'storeActivity'])->name('activities.store');
    Route::patch('/activities/{activity}', [AdminController::class, 'updateActivity'])->name('activities.update');
    Route::get('/schedules', [AdminController::class, 'schedules'])->name('schedules');
    Route::post('/schedules', [AdminController::class, 'storeSchedule'])->name('schedules.store');
    Route::patch('/schedules/{schedule}', [AdminController::class, 'updateSchedule'])->name('schedules.update');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::patch('/bookings/{booking}', [AdminController::class, 'updateBooking'])->name('bookings.update');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::patch('/users/{user}/suspension', [AdminController::class, 'toggleUserSuspension'])->name('users.suspension');
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
    Route::patch('/payments/{payment}/refund', [AdminController::class, 'refundPayment'])->name('payments.refund');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/reports/export', [AdminController::class, 'exportReports'])->name('reports.export');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
});

Route::middleware(['auth', 'active', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/', [ManagerController::class, 'dashboard'])->name('dashboard');
    Route::get('/activities', [ManagerController::class, 'activities'])->name('activities');
    Route::post('/activities', [ManagerController::class, 'storeActivity'])->name('activities.store');
    Route::patch('/activities/{activity}', [ManagerController::class, 'updateActivity'])->name('activities.update');
    Route::post('/schedules', [ManagerController::class, 'storeSchedule'])->name('schedules.store');
    Route::patch('/schedules/{schedule}', [ManagerController::class, 'updateSchedule'])->name('schedules.update');
    Route::get('/bookings', [ManagerController::class, 'bookings'])->name('bookings');
    Route::get('/reports', [ManagerController::class, 'reports'])->name('reports');
    Route::get('/reports/export', [ManagerController::class, 'exportReports'])->name('reports.export');
    Route::get('/staffing', [ManagerController::class, 'staffing'])->name('staffing');
    Route::get('/settings', [ManagerController::class, 'settings'])->name('settings');
});
