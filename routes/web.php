<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// ===== DASHBOARD =====
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// ===== ADMIN RESOURCES =====
Route::middleware('auth')->group(function () {
    Route::resource('kategori', KategoriController::class);
    Route::resource('alat', AlatController::class);
    Route::resource('users', UserController::class);
});

// ===== PROFILE =====
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== PEMINJAMAN =====
Route::middleware('auth')->group(function () {
    Route::get('pinjam', [PeminjamanController::class,'create'])->name('pinjam.create');
    Route::post('pinjam', [PeminjamanController::class,'store'])->name('pinjam.store');
    Route::get('peminjaman/dashboard',[PeminjamanController::class,'dashboard'])->name('peminjaman.dashboard');
});

// ===== PETUGAS =====
Route::middleware('auth')->group(function () {
    Route::get('setujui/{id}', [PeminjamanController::class,'setujui'])->name('peminjaman.setujui');
    Route::get('laporan',[PeminjamanController::class,'laporan'])->name('peminjaman.laporan');
});

// ===== LOGOUT =====
Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/')->with('success', 'Berhasil logout!');
})->name('logout');

// ===== AUTH =====
require __DIR__.'/auth.php';