<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\FieldController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::get('/', function () {

    // Jika belum login, tampilkan halaman login
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $user = Auth::user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'customer' &&
        $user->registration_status !== 'approved') {
        return redirect()->route('customer.status');
    }

    return redirect()->route('customer.dashboard');

})->name('home');

// Authentication
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Semua pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Halaman status pendaftaran customer
    Route::get('/customer/status', function () {
        abort_unless(
            Auth::user()->role === 'customer',
            403
        );

        return view('customer.status');
    })->name('customer.status');

    Route::prefix('customer')
        ->name('customer.')
        ->middleware('customer')
        ->group(function () {
        });

        Route::get(
    '/bookings/{booking}/payment',
    [PaymentController::class, 'create']
)->name('payments.create');

Route::post(
    '/bookings/{booking}/payment',
    [PaymentController::class, 'store']
)->name('payments.store');


    // Route khusus admin
    Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Verifikasi pendaftaran Customer
Route::get('/users', [UserController::class, 'index'])
    ->name('users.index');

Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])
    ->name('users.updateStatus');

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
    ->name('dashboard');

    Route::get('/dashboard/data', [AdminDashboardController::class, 'data'])
    ->name('dashboard.data');

        Route::resource('fields', FieldController::class);

        Route::resource('announcements', AnnouncementController::class);

        Route::get('/bookings', [AdminBookingController::class, 'index'])
    ->name('bookings.index');

Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])
    ->name('bookings.show');

Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])
    ->name('bookings.updateStatus');

    Route::get('/payments', [AdminPaymentController::class, 'index'])
    ->name('payments.index');

Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])
    ->name('payments.show');

Route::patch('/payments/{payment}/status', [AdminPaymentController::class, 'updateStatus'])
    ->name('payments.updateStatus');
    

    });


    
// Route khusus customer yang sudah disetujui
Route::middleware(['auth', 'customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        // Dashboard Customer
        Route::get('/dashboard', [
            \App\Http\Controllers\Customer\DashboardController::class,
            'index'
        ])->name('dashboard');

        // Halaman Status Customer
        Route::get('/status', function () {
            return view('customer.status');
        })->name('status');

        // CRUD Booking Customer
        Route::resource('bookings', BookingController::class)
            ->only(['index', 'create', 'store', 'show']);

        // Endpoint Data Booking (Realtime)
        Route::get('/bookings/data', [
            \App\Http\Controllers\Customer\BookingController::class,
            'data'
        ])->name('bookings.data');

        // Halaman Pembayaran
        Route::get('/bookings/{booking}/payment', [
            PaymentController::class,
            'create'
        ])->name('payments.create');

        // Proses Pembayaran
        Route::post('/bookings/{booking}/payment', [
            PaymentController::class,
            'store'
        ])->name('payments.store');

    });

});
