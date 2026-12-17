<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\KategoriAsetController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PerawatanController;
use App\Http\Controllers\ProfileController;

Route::view('/', 'welcome')->name('home');

// Arahkan setiap role ke dashboard yang sesuai.
Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'Admin' => redirect()->route('dashboard.admin'),
        'Peminjam' => redirect()->route('dashboard.peminjam'),
        default => abort(403),
    };
})->middleware('auth')->name('dashboard');

Route::view('/admin/dashboard', 'dashboard')
    ->middleware(['auth', 'role:Admin'])
    ->name('dashboard.admin');

Route::view('/peminjam/dashboard', 'dashboard')
    ->middleware(['auth', 'role:Peminjam'])
    ->name('dashboard.peminjam');

// Profil pengguna
Route::middleware(['auth', 'role:Admin,Peminjam'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Menu khusus ADMIN
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::resource('kategori', KategoriAsetController::class);
    Route::resource('lokasi', LokasiController::class);
    Route::resource('aset', AsetController::class)->except(['index', 'show']);
    Route::resource('perawatan', PerawatanController::class);

    Route::patch('/peminjaman/{peminjaman}/setujui',
        [PeminjamanController::class, 'setujui']
    )->name('peminjaman.setujui');

    Route::patch('/peminjaman/{peminjaman}/tolak',
        [PeminjamanController::class, 'tolak']
    )->name('peminjaman.tolak');
});

Route::resource('aset', AsetController::class)
    ->only(['index', 'show'])
    ->middleware(['auth', 'role:Admin,Peminjam']);

// Daftar peminjaman dapat dilihat admin serta pemilik pengajuan.
Route::middleware(['auth', 'role:Admin,Peminjam'])->group(function () {
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])
        ->name('peminjaman.index');
});

Route::middleware(['auth', 'role:Peminjam'])->group(function () {
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])
        ->name('peminjaman.create');

    Route::post('/peminjaman', [PeminjamanController::class, 'store'])
        ->name('peminjaman.store');
});

// Static routes are registered before the dynamic {peminjaman} route.
Route::middleware(['auth', 'role:Admin,Peminjam'])->group(function () {
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])
        ->name('peminjaman.show');

    Route::patch('/peminjaman/{peminjaman}/kembalikan',
        [PeminjamanController::class, 'kembalikan']
    )->name('peminjaman.kembalikan');
});

require __DIR__.'/auth.php';
