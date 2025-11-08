<?php

use App\Http\Controllers\Home\BookingController;
use App\Http\Controllers\Home\KonfirmasiController;
use App\Http\Controllers\Home\MonitoringController;
use App\Http\Controllers\Home\UsersController;
use App\Http\Controllers\Login\LoginController;
use Illuminate\Support\Facades\Route;

// Auth::routes();
// Route::get('/', function () {
//     return view('landing-page/welcome');
// });

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLogin'])->name('login.form');
    Route::post('/', [LoginController::class, 'login'])->name('login');
});

//SEMUA ROLE
Route::middleware('auth')->group(function () {
    Route::get('/home', [LoginController::class, 'home'])->name('home');
    Route::put('/tambahuser/ganti-password', [UsersController::class, 'gantiPassword'])->name('tambahuser.gantiPassword');
    Route::get('/gantipassword', [UsersController::class, 'showPassword'])->name('gantipassword');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

//ROLE ADMIN
Route::middleware(['auth', 'role:ADMIN,CHECKER'])->group(function () {
    Route::prefix('monitoring')->group(function () {
        Route::get('/monitoring', [MonitoringController::class, 'showMonitoring'])->name('monitoring');
    });

    Route::prefix('tambahuser')->group(function () {
        Route::get('/', [UsersController::class, 'showUser'])->name('tambahuser');
        Route::post('/', [UsersController::class, 'store'])->name('tambahuser.store');
        Route::get('/{id}', [UsersController::class, 'show'])->name('tambahuser.show');
        Route::put('/{id}', [UsersController::class, 'update'])->name('tambahuser.update');
    });
});

//ROLE ADMIN CHECKER
Route::middleware(['auth', 'role:ADMIN,CUSTOMER,CHECKER'])->group(function () {
    Route::prefix('booking')->group(function () {
        Route::get('/', [BookingController::class, 'showBooking'])->name('booking');
        Route::post('/', [BookingController::class, 'store'])->name('booking.store');
    });

    Route::prefix('konfirmasi')->group(function () {
        Route::get('/', [KonfirmasiController::class, 'showKonfirmasi'])->name('konfirmasi');
        Route::get('/{id}', [KonfirmasiController::class, 'show'])->name('konfirmasi.show');
        Route::put('/{id}/selesai', [KonfirmasiController::class, 'update'])->name('konfirmasi.selesai');
    });
});
