<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MesinController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StokLaundryController;
use App\Models\Mesin;

// Halaman utama
Route::get('/', function () {
    return redirect('/dashboard');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Mesin: daftar
Route::get('/mesin', [MesinController::class, 'index'])
    ->middleware('auth')
    ->name('mesin.index');

// Mesin: tambah, edit, update
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/mesin/create', [MesinController::class, 'create'])->name('mesin.create');
    Route::post('/mesin', [MesinController::class, 'store'])->name('mesin.store');
    Route::get('/mesin/{id}/edit', [MesinController::class, 'edit'])->name('mesin.edit');
    Route::put('/mesin/{id}', [MesinController::class, 'update'])->name('mesin.update');
});

// Mesin: hapus (admin saja)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/mesin/{id}', [MesinController::class, 'destroy'])->name('mesin.destroy');
});

// REST API mesin
Route::get('/api/mesin', function () {
    return response()->json(['data' => Mesin::all()]);
});

// Bahan pembersih (stok): lihat, tambah, edit
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/stok', [StokLaundryController::class, 'index'])->name('stok.index');
    Route::get('/stok/tambah', [StokLaundryController::class, 'create'])->name('stok.create');
    Route::post('/stok', [StokLaundryController::class, 'store'])->name('stok.store');
    Route::get('/stok/{id}/edit', [StokLaundryController::class, 'edit'])->name('stok.edit');
    Route::put('/stok/{id}', [StokLaundryController::class, 'update'])->name('stok.update');
});

// Bahan pembersih: hapus (admin saja)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/stok/{id}', [StokLaundryController::class, 'destroy'])->name('stok.destroy');
});

// Profil pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route autentikasi
require __DIR__.'/auth.php';
