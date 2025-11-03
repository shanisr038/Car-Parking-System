<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    ParkingController,
    SlotController,
    ProfileController
};

/*
|--------------------------------------------------------------------------
| Public Routes (No Login Required)
|--------------------------------------------------------------------------
*/

// 🔓 Authentication
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// 🔓 Password Reset
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('forgot.password');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink']);
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('reset.password.form');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset.password');

/*
|--------------------------------------------------------------------------
| Protected Routes (Require Admin Session)
|--------------------------------------------------------------------------
|
| The 'check.admin' middleware ensures only logged-in admins can access these.
| The 'web' middleware group handles sessions, CSRF, etc.
|
*/
Route::middleware(['web', 'check.admin'])->group(function () {

    // 🧱 Dashboard
    Route::get('/', [ParkingController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [ParkingController::class, 'index']);

    // 🚗 Parking Operations
    Route::get('/checkin', [ParkingController::class, 'checkinForm'])->name('checkin.form');
    Route::post('/checkin', [ParkingController::class, 'checkin'])->name('checkin');

    Route::get('/checkout', [ParkingController::class, 'checkoutForm'])->name('checkout.form');
    Route::post('/checkout/{id}', [ParkingController::class, 'checkout'])->name('checkout');

    // 📊 Report
    Route::get('/report', [ParkingController::class, 'report'])->name('report');

    // 🅿️ Slots Management
    Route::resource('slots', SlotController::class);

    // 🚘 Vehicles Management
    Route::prefix('vehicles')->name('vehicles.')->group(function () {
        Route::get('/', [ParkingController::class, 'vehicles'])->name('index');
        Route::get('/create', [ParkingController::class, 'create'])->name('create');
        Route::post('/', [ParkingController::class, 'store'])->name('store');
        Route::get('/{vehicle}/edit', [ParkingController::class, 'edit'])->name('edit');
        Route::put('/{vehicle}', [ParkingController::class, 'update'])->name('update');
        Route::delete('/{vehicle}', [ParkingController::class, 'destroy'])->name('destroy');
    });

    // 👤 Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // 🧪 Middleware test route
    Route::get('/test-middleware', fn() => '✅ Admin middleware is active and working!')
        ->name('test.middleware');
});
