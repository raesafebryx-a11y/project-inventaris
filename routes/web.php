<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Auth;

// 1. Root Redirect
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// 2. Route GUEST (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
    
    Route::get('password/reset', function () {
        return redirect()->route('login')->with('info', 'Fitur reset password dinonaktifkan.');
    })->name('password.request');
});

// 3. Route AUTH (Admin Only)
Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // Route Export (Wajib di atas Resource)
    Route::get('barang/export', [BarangController::class, 'export'])->name('barang.export');
    Route::get('barangmasuk/export', [BarangMasukController::class, 'export'])->name('barangmasuk.export');
    Route::get('barangkeluar/export', [BarangKeluarController::class, 'export'])->name('barangkeluar.export');
    Route::get('peminjaman/export', [PeminjamanController::class, 'export'])->name('peminjaman.export');
    Route::get('pengembalian/export', [PengembalianController::class, 'export'])->name('pengembalian.export');

    // Route Resource
    Route::resource('barang', BarangController::class);
    Route::resource('barangmasuk', BarangMasukController::class);
    Route::resource('barangkeluar', BarangKeluarController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::resource('pengembalian', PengembalianController::class);
});