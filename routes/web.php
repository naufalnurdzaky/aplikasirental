<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ReportController;

// Halaman Publik (Katalog & Booking)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/booking', [HomeController::class, 'storeBooking'])->name('booking.store');

// Autentikasi Admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Panel Admin (Terkunci: Wajib Login)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.vehicles.index');
    })->name('dashboard');

    // 1. Data Kendaraan
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');

    // 2. Pemesanan
    Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
    Route::post('/rentals/{rental}/cancel', [RentalController::class, 'cancel'])->name('rentals.cancel');

    // 3. Pengembalian & Hitung Denda Keterlambatan
    Route::get('/returns', [RentalController::class, 'returnsIndex'])->name('returns.index');
    Route::post('/returns/{rental}/process', [RentalController::class, 'processReturn'])->name('returns.process');

    // 4. Laporan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
