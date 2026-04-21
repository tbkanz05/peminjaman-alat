<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Peminjam\AlatController as PeminjamAlatController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| UNIVERSAL DASHBOARD (Redirect berdasarkan role)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('kategori', KategoriController::class);
        Route::resource('alat', AlatController::class);
        Route::resource('users', UserController::class);
    });

use App\Http\Controllers\Petugas\AlatController as PetugasAlatController;

Route::prefix('petugas')
    ->name('petugas.')
    ->middleware(['auth', 'role:petugas'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Daftar alat petugas
        Route::get('alat', [PetugasAlatController::class, 'index'])
            ->name('alat.index');

        // Daftar peminjaman (semua)
        Route::get('peminjaman', [PeminjamanController::class, 'petugasPeminjaman'])
            ->name('peminjaman.index');

        // Setujui peminjaman
        Route::post('peminjaman/setujui/{id}', [PeminjamanController::class, 'setujui'])
            ->name('peminjaman.setujui');

        // Tolak peminjaman
        Route::post('peminjaman/tolak/{id}', [PeminjamanController::class, 'tolak'])
            ->name('peminjaman.tolak');

        // Kembalikan peminjaman
        Route::post('peminjaman/kembalikan/{id}', [PeminjamanController::class, 'kembalikan'])
            ->name('peminjaman.kembalikan');

        // Konfirmasi pembayaran denda
        Route::post('peminjaman/konfirmasi-denda/{id}', [PeminjamanController::class, 'konfirmasiDenda'])
            ->name('peminjaman.konfirmasiDenda');

        // Tolak pembayaran denda
        Route::post('peminjaman/tolak-denda/{id}', [PeminjamanController::class, 'tolakDenda'])
            ->name('peminjaman.tolakDenda');

        // Laporan peminjaman
        Route::get('laporan', [PeminjamanController::class, 'laporan'])
            ->name('laporan.index');
    });

/*
|--------------------------------------------------------------------------
| PEMINJAM ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('peminjam')
    ->name('peminjam.')
    ->middleware(['auth', 'role:peminjam'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Daftar alat → bisa lihat dan ajukan
        Route::get('alat', [App\Http\Controllers\PeminjamanController::class, 'daftarAlat'])
            ->name('alat.index');

        // Form ajukan alat
        Route::get('alat/ajukan', [App\Http\Controllers\PeminjamanController::class, 'create'])
            ->name('alat.ajukan');

        // Simpan peminjaman
        Route::post('alat/store', [App\Http\Controllers\PeminjamanController::class, 'store'])
            ->name('alat.store');

        // Riwayat peminjaman → menampilkan daftar peminjaman user
        Route::get('riwayat', [App\Http\Controllers\PeminjamanController::class, 'index'])
            ->name('riwayat.index');

        // Batalkan peminjaman Pending
        Route::delete('alat/batalkan/{id}', [App\Http\Controllers\PeminjamanController::class, 'batalkan'])
            ->name('alat.batalkan');

        // Bayar denda
        Route::post('alat/bayar-denda/{id}', [App\Http\Controllers\PeminjamanController::class, 'bayarDenda'])
            ->name('alat.bayarDenda');
    });

/*
|--------------------------------------------------------------------------
| PROFILE ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

/*
|--------------------------------------------------------------------------
| ROLE CHECK (debug)
|--------------------------------------------------------------------------
*/
Route::get('/cek-role', function () {
    return auth()->user()->role;
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';