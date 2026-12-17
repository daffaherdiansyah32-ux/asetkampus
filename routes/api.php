<?php

use App\Http\Controllers\Api\V1\ApiTokenController;
use App\Http\Controllers\Api\V1\AsetController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::post('/auth/token', [ApiTokenController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('auth.token');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [ApiTokenController::class, 'destroy'])
            ->name('auth.logout');

        Route::get('/dashboard', DashboardController::class)
            ->middleware('role:Admin,Peminjam')
            ->name('dashboard');

        Route::middleware('role:Admin,Peminjam')->group(function () {
            Route::apiResource('aset', AsetController::class)
                ->only(['index', 'show']);

            Route::get('/peminjaman', [PeminjamanController::class, 'index'])
                ->name('peminjaman.index');
        });

        Route::middleware('role:Admin')->group(function () {
            Route::apiResource('aset', AsetController::class)
                ->except(['index', 'show']);

            Route::post('/peminjaman/{peminjaman}/persetujuan', [PeminjamanController::class, 'persetujuan'])
                ->name('peminjaman.persetujuan');

            Route::post('/peminjaman/{peminjaman}/pengembalian', [PeminjamanController::class, 'pengembalian'])
                ->name('peminjaman.pengembalian');
        });

        Route::middleware('role:Peminjam')->group(function () {
            Route::post('/peminjaman', [PeminjamanController::class, 'store'])
                ->name('peminjaman.store');
        });
    });
});
