<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MesinController;
use App\Http\Controllers\StokLaundryController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PesananController;

// HALAMAN UTAMA
Route::get('/', function () {
    return redirect('/dashboard');
});

// DASHBOARD
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// MESIN & PERALATAN
Route::get('/mesin', [MesinController::class, 'index'])
    ->middleware('auth')
    ->name('mesin.index');

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/mesin/create', [MesinController::class, 'create'])
        ->name('mesin.create');

    Route::post('/mesin', [MesinController::class, 'store'])
        ->name('mesin.store');

    Route::get('/mesin/{id}/edit', [MesinController::class, 'edit'])
        ->name('mesin.edit');

    Route::put('/mesin/{id}', [MesinController::class, 'update'])
        ->name('mesin.update');
});

// HAPUS MESIN (ADMIN)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/mesin/{id}', [MesinController::class, 'destroy'])
        ->name('mesin.destroy');
});

// API MESIN
Route::get('/api/mesin', [MesinController::class, 'apiIndex']);

// BAHAN PEMBERSIH
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/stok', [StokLaundryController::class, 'index'])
        ->name('stok.index');

    Route::get('/stok/tambah', [StokLaundryController::class, 'create'])
        ->name('stok.create');

    Route::post('/stok', [StokLaundryController::class, 'store'])
        ->name('stok.store');

    Route::get('/stok/{id}/edit', [StokLaundryController::class, 'edit'])
        ->name('stok.edit');

    Route::put('/stok/{id}', [StokLaundryController::class, 'update'])
        ->name('stok.update');
});

// HAPUS BAHAN PEMBERSIH (ADMIN)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/stok/{id}', [StokLaundryController::class, 'destroy'])
        ->name('stok.destroy');
});

// LAYANAN & TARIF
Route::middleware('auth')->group(function () {
    Route::controller(LayananController::class)
        ->prefix('layanan')
        ->name('layanan.')
        ->group(function () {
            Route::get('/', 'index')
                ->name('index')
                ->middleware('can:layanan.lihat');

            Route::post('/', 'store')
                ->name('store')
                ->middleware('can:layanan.tambah');

            Route::get('/{layanan}/edit', 'edit')
                ->name('edit')
                ->middleware('can:layanan.edit');

            Route::put('/{layanan}', 'update')
                ->name('update')
                ->middleware('can:layanan.edit');

            Route::delete('/{layanan}', 'destroy')
                ->name('destroy')
                ->middleware('can:layanan.hapus');
        });
});

// PESANAN
Route::middleware('auth')->group(function () {
    Route::controller(PesananController::class)
        ->prefix('pesanan')
        ->name('pesanan.')
        ->group(function () {
            Route::get('/', 'index')
                ->name('index')
                ->middleware('can:pesanan.lihat');

            Route::post('/', 'store')
                ->name('store')
                ->middleware('can:pesanan.tambah');

            Route::get('/{pesanan}/edit', 'edit')
                ->name('edit')
                ->middleware('can:pesanan.edit');

            Route::put('/{pesanan}', 'update')
                ->name('update')
                ->middleware('can:pesanan.edit');

            Route::delete('/{pesanan}', 'destroy')
                ->name('destroy')
                ->middleware('can:pesanan.hapus');
        });
});

// PROFIL
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// ROUTE BIODATA PELANGGAN
require __DIR__.'/pelanggan.php';

// AUTENTIKASI
require __DIR__.'/auth.php';
