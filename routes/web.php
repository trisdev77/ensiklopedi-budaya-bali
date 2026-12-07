
<?php

use App\Http\Controllers\HanggaraController;
use App\Http\Controllers\GekyaController;
use App\Http\Controllers\TrisnaController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Halaman biodata anggota kelompok
Route::get('/hanggara', [HanggaraController::class, 'index'])
    ->name('profiles.hanggara');

Route::get('/gekya', [GekyaController::class, 'index'])
    ->name('profiles.gekya');

Route::get('/trisna', [TrisnaController::class, 'index'])
    ->name('profiles.trisna');


// ===============================
// ENSIKLOPEDI BUDAYA BALI
// ===============================

// Halaman Beranda Ensiklopedi
Route::get('/ensiklopedia', function () {
    return view('ensiklopedia.index');
})->name('ensiklopedia.index');


// ===============================
// TARI BALI
// ===============================

// Halaman Daftar Tari Bali
Route::get('/ensiklopedia/tari', function () {
    return view('ensiklopedia.tari.index');
})->name('tari.index');

// Halaman Detail Tari Rejang
Route::get('/ensiklopedia/tari/rejang', function () {
    return view('ensiklopedia.tari.rejang');
})->name('tari.rejang');

// Halaman Detail Tari Barong
Route::get('/ensiklopedia/tari/barong', function () {
    return view('ensiklopedia.tari.barong');
})->name('tari.barong');

// Halaman Detail Tari Pendet
Route::get('/ensiklopedia/tari/pendet', function () {
    return view('ensiklopedia.tari.pendet');
})->name('tari.pendet');


// ===============================
// AKSARA BALI
// ===============================

// Halaman Utama Aksara Bali
Route::get('/ensiklopedia/aksara', function () {
    return view('ensiklopedia.aksara.index');
})->name('aksara.index');

// Halaman Pengenalan Aksara Bali
Route::get('/ensiklopedia/aksara/pengenalan', function () {
    return view('ensiklopedia.aksara.pengenalan');
})->name('aksara.pengenalan');

// Halaman Belajar Membaca Aksara Bali
Route::get('/ensiklopedia/aksara/membaca', function () {
    return view('ensiklopedia.aksara.membaca');
})->name('aksara.membaca');

// Halaman Belajar Menulis Aksara Bali
Route::get('/ensiklopedia/aksara/menulis', function () {
    return view('ensiklopedia.aksara.menulis');
})->name('aksara.menulis');


// ===============================
// GAMELAN BALI
// ===============================

// Halaman Gamelan Bali
Route::get('/ensiklopedia/gamelan', function () {
    return view('ensiklopedia.gamelan.index');
})->name('gamelan.index');
