<?php 

use App\Http\Controllers\ProfileController; 
// kita mau pake sesuatu yang udah dibuat
// app/http/controllers lokasi tempat controller ada
//profile controller nama controler
use App\Http\Controllers\MesinController; // sama aja
use Illuminate\Support\Facades\Route; //kita bisa pake fitur route dari laravel

// Halaman utama: menampilkan daftar mesin
Route::get('/', [MesinController::class, 'index']) //index tu buat menampilan daftar mesin (view)
//route::get() -> laravel ngatur apa yg terjadi kalo user buka webnya
// / alamat halaman utama
// MesinController::class, incex -> laravel diarahkan ke fungsi index yg ada di mesin cpntroller
    ->name('mesin.index'); // route itu dikasi nama mesin.index dupaya bisa ke route itu dengan namanya

// Menampilkan form tambah mesin
Route::get('/mesin/create', [MesinController::class, 'create'])
    ->name('mesin.create');

// Menyimpan data mesin baru
Route::post('/mesin', [MesinController::class, 'store'])
// route mengarahkan permintaan ke penyimpnanan fungsi store () di mesin controller
// pake route:: post karna form mengirim data untuk diproses dan disimpan bukan cm ditampilkan
    ->name('mesin.store');

// Menampilkan form edit mesin
Route::get('/mesin/{id}/edit', [MesinController::class, 'edit'])
    ->name('mesin.edit');

// Memperbarui data mesin
Route::put('/mesin/{id}', [MesinController::class, 'update'])
    ->name('mesin.update');

// Menghapus data mesin
Route::delete('/mesin/{id}', [MesinController::class, 'destroy'])
// route delete buat permintaan penghapusan
// destroy -> fungsi controller yang mengurus proses penghapusan
    ->name('mesin.destroy');

// Halaman dashboard
Route::get('/dashboard', function () { 
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route profil pengguna
Route::middleware('auth')->group(function () {
    // group -> beberapa route dikelompokkan supaya bisa pake aturan yang sama
    //middleware('auth') -> pengguna harus udah login
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Route autentikasi Laravel
require __DIR__.'/auth.php'; //php membaca file auth.php (berisi login, logout dll)
