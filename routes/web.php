<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\EmailController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirect root ke dashboard
Route::get('/', function () {
    return redirect('/dashboard');
});

// Routes yang butuh login
Route::middleware('auth')->group(function () {

    // Dashboard - semua role bisa akses
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Barang - admin & operator_barang
    Route::middleware('role:admin,operator_barang')->group(function () {
        Route::resource('barang', BarangController::class);
    });

    // Mahasiswa - admin & operator_mahasiswa
    Route::middleware('role:admin,operator_mahasiswa')->group(function () {
        Route::resource('mahasiswa', MahasiswaController::class);
        Route::get('/mahasiswa/export/excel', [MahasiswaController::class, 'exportExcel'])->name('mahasiswa.export.excel');
        Route::get('/mahasiswa/export/pdf', [MahasiswaController::class, 'exportPdf'])->name('mahasiswa.export.pdf');
    });

    // Pegawai - hanya admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('pegawai', PegawaiController::class);
    });

    // Email - hanya admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/email', [EmailController::class, 'index'])->name('email.index');
        Route::post('/email/send', [EmailController::class, 'send'])->name('email.send');
    });

    // Akun - hanya admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('akun', AkunController::class)->except(['show']);
    });
});

