<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController; 
use App\Http\Controllers\BookingController; // PASTIKAN CONTROLLER INI DI-IMPORT

// --- LANDING PAGE ---
Route::get('/', function () {
    return view('welcome');
});

// --- AUTH ROUTES ---
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- PROTECTED ROUTES (HARUS LOGIN) ---
Route::middleware(['auth'])->group(function () {

    // Rute Pengaturan Profil (Netral, untuk semua user terautentikasi)
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');

    // 1. ADMIN ROUTES 
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        // ... (Route Admin lainnya)
        Route::get('/dashboard', [AdminController::class, 'bookingIndex'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'usersIndex'])->name('users');
        Route::get('/trainers', [AdminController::class, 'trainersIndex'])->name('trainers');
        Route::get('/services', [AdminController::class, 'servicesIndex'])->name('services');
        Route::get('/reports', [AdminController::class, 'reportsIndex'])->name('reports');
        Route::prefix('bookings')->name('bookings.')->group(function () {

            // 1. Index Utama (Menampilkan Requested & Confirmed)
            Route::get('/', [AdminController::class, 'bookingIndex'])->name('index'); 
            
            // 2. Aksi Penugasan/Konfirmasi
            Route::post('/{booking}/assign-confirm', [AdminController::class, 'assignTrainerAndConfirm'])->name('assign.confirm'); 
            
            // 3. Aksi Penolakan
            Route::post('/{booking}/reject', [AdminController::class, 'rejectBooking'])->name('reject');
            
            // 4. Proses Update Data (Digunakan oleh Modal)
            Route::put('/{booking}', [AdminController::class, 'updateBooking'])->name('update'); 
            
            // 5. Menghapus Booking
            Route::delete('/{booking}', [AdminController::class, 'destroyBooking'])->name('destroy');
            
            // [BARU] Rute Menampilkan Form Tambah Booking Manual
Route::get('/create-manual', [\App\Http\Controllers\AdminController::class, 'createManualBookingForm'])->name('create_manual'); 

// [BARU] Rute Memproses Penyimpanan Booking Manual
Route::post('/store-manual', [\App\Http\Controllers\AdminController::class, 'storeManualBooking'])->name('store_manual');
            // CATATAN: Semua route lain yang redundan/duplikasi sudah dihapus.
        
        });
        Route::get('/all-history', [\App\Http\Controllers\AdminController::class, 'allHistoryIndex'])->name('history.all');
    });

    // 2. TRAINER ROUTES 
    Route::middleware(['role:trainer'])->prefix('trainer')->name('trainer.')->group(function () {
        // ... (Route Trainer lainnya)
        Route::get('/dashboard', [TrainerController::class, 'dashboard'])->name('dashboard');
        Route::get('/schedule', [TrainerController::class, 'schedule'])->name('schedule');
        Route::get('/sessions', [TrainerController::class, 'sessions'])->name('sessions');
        Route::get('/history', [TrainerController::class, 'history'])->name('history');
    });

    // 3. USER ROUTES (PELANGGAN)
    Route::middleware(['role:user'])->prefix('user')->name('user.')->group(function () {
        // Rute untuk Pembayaran (Pay Now)
    Route::post('/pay/{booking}', [\App\Http\Controllers\UserController::class, 'payBooking'])->name('pay');

    // Rute untuk Pembatalan (Cancel)
    Route::patch('/cancel/{booking}', [\App\Http\Controllers\UserController::class, 'cancelBooking'])->name('cancel');
        // Dashboard User
        Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
        // Janji Temu Saya & Riwayat Kunjungan
        Route::get('/appointments', [UserController::class, 'listAppointments'])->name('appointments'); 
        Route::get('/history', [UserController::class, 'history'])->name('history');
        // --- RUTE BOOKING (Menggunakan BookingController yang Baru) ---
        
        // Prefix: /user/booking | Name: user.booking.
        Route::prefix('booking')->name('booking.')->group(function () {
            // URL: /user/booking/create (Tampilkan form awal)
            Route::get('/create', [BookingController::class, 'create'])->name('create');
            // URL: /user/booking/sessions (Cari ketersediaan sesi)
            Route::post('/sessions', [BookingController::class, 'findSessions'])->name('find_sessions');
            // URL: /user/booking (Simpan booking final)
            Route::post('/', [BookingController::class, 'store'])->name('store');

            // Tambahkan index (untuk melihat daftar booking)
            Route::get('/', [BookingController::class, 'index'])->name('index'); 
        });
        // --- AKHIR RUTE BOOKING ---

        // Hapus Route::get('/booking', [UserController::class, 'createBooking'])->name('booking'); yang lama
    });

});