<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        return match($user->role) {
            'siswa' => redirect()->route('siswa.dashboard'),
            'guru_bk' => redirect()->route('guru.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => view('welcome'),
        };
    }
    return view('welcome');
})->name('home');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Password reset routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Siswa routes
Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    
    // Jadwal & Booking
    Route::get('/jadwal', [SiswaController::class, 'jadwal'])->name('jadwal');
    Route::get('/booking/{jadwal}', [SiswaController::class, 'bookingForm'])->name('booking.form');
    Route::post('/booking/{jadwal}', [SiswaController::class, 'storeBooking'])->name('booking.store');
    
    // My Bookings
    Route::get('/my-bookings', [SiswaController::class, 'myBookings'])->name('my-bookings');
    Route::get('/booking/{booking}/export-pdf', [SiswaController::class, 'exportBookingPDF'])->name('booking.export-pdf');
    Route::post('/booking/{booking}/cancel', [SiswaController::class, 'cancelBooking'])->name('booking.cancel');
    
    // Riwayat
    Route::get('/riwayat', [SiswaController::class, 'riwayat'])->name('riwayat');
    Route::get('/riwayat/{riwayat}', [SiswaController::class, 'riwayatDetail'])->name('riwayat.detail');
    
    // Notifications
    Route::get('/notifications', [SiswaController::class, 'notifications'])->name('notifications');
    Route::get('/notification/{notification}', [\App\Http\Controllers\NotifikasiController::class, 'show'])->name('notification.show');
    Route::post('/notification/{notification}/mark-read', [\App\Http\Controllers\NotifikasiController::class, 'markAsRead'])->name('notification.mark-read');
    
    // Profile
    Route::get('/profile', [SiswaController::class, 'profile'])->name('profile');
    Route::post('/profile', [SiswaController::class, 'updateProfile'])->name('profile.update');
});

// Guru BK routes
Route::prefix('guru')->name('guru.')->middleware(['auth', 'role:guru_bk'])->group(function () {
    Route::get('/dashboard', [GuruController::class, 'dashboard'])->name('dashboard');
    
    // Jadwal Management
    Route::get('/jadwal', [GuruController::class, 'jadwal'])->name('jadwal');
    Route::get('/jadwal/create', [GuruController::class, 'createJadwal'])->name('jadwal.create');
    Route::post('/jadwal', [GuruController::class, 'storeJadwal'])->name('jadwal.store');
    Route::get('/jadwal/{jadwal}/edit', [GuruController::class, 'editJadwal'])->name('jadwal.edit');
    Route::put('/jadwal/{jadwal}', [GuruController::class, 'updateJadwal'])->name('jadwal.update');
    Route::delete('/jadwal/{jadwal}', [GuruController::class, 'deleteJadwal'])->name('jadwal.delete');
    
    // Bookings
    Route::get('/bookings', [GuruController::class, 'bookings'])->name('bookings');
    Route::get('/bookings/{booking}', [GuruController::class, 'bookingDetail'])->name('bookings.detail');
    Route::post('/bookings/{booking}/confirm', [GuruController::class, 'confirmBooking'])->name('bookings.confirm');
    Route::get('/bookings/{booking}/export-pdf', [GuruController::class, 'exportBookingPDF'])->name('bookings.export-pdf');
    
    // Riwayat Konseling
    Route::get('/riwayat', [GuruController::class, 'riwayat'])->name('riwayat');
    Route::get('/riwayat/{riwayat}', [GuruController::class, 'riwayatDetail'])->name('riwayat.detail');
    Route::get('/booking/{booking}/riwayat/create', [GuruController::class, 'showRiwayatForm'])->name('riwayat.create');
    Route::post('/booking/{booking}/riwayat', [GuruController::class, 'storeRiwayat'])->name('riwayat.store');
    Route::get('/riwayat/{riwayat}/edit', [GuruController::class, 'editRiwayat'])->name('riwayat.edit');
    Route::put('/riwayat/{riwayat}', [GuruController::class, 'updateRiwayat'])->name('riwayat.update');
    
    // Students
    Route::get('/students', [GuruController::class, 'students'])->name('students');
    Route::get('/students/{siswa}', [GuruController::class, 'studentDetail'])->name('students.detail');
    
    // Profile
    Route::get('/profile', [GuruController::class, 'profile'])->name('profile');
    Route::post('/profile', [GuruController::class, 'updateProfile'])->name('profile.update');
    
    // Notifications
    Route::get('/notifications', [GuruController::class, 'notifications'])->name('notifications');
    Route::get('/notification/{notification}', [\App\Http\Controllers\NotifikasiController::class, 'show'])->name('notification.show');
    Route::post('/notification/{notification}/mark-read', [\App\Http\Controllers\NotifikasiController::class, 'markAsRead'])->name('notification.mark-read');
});

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{user}/edit', [AdminController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/toggle-active', [AdminController::class, 'toggleActive'])->name('users.toggle');
    
    // Guru Management
    Route::get('/guru/create', [AdminController::class, 'createGuru'])->name('guru.create');
    Route::post('/guru', [AdminController::class, 'storeGuru'])->name('guru.store');
    
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    
    // Profile
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::post('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    
    // Notifications CRUD
    Route::resource('notifications', \App\Http\Controllers\NotifikasiController::class);
    Route::post('/notifications/{notification}/mark-read', [\App\Http\Controllers\NotifikasiController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotifikasiController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
});

