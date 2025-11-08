<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/lupa-password', function () {
    return view('lupa-password');
});

Route::get('/register', function () {
    return view('register');
});

use App\Http\Controllers\KatalogController;

Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/kontak', function () {
    return view('kontak');
});

use App\Http\Controllers\AuthController;

// Form GET (view kamu sendiri)
Route::view('/login', 'login')->name('login');
Route::view('/register', 'register')->name('register.form');

// Aksi POST (diproses controller di atas)
Route::post('/login',    [AuthController::class, 'login'])->name('login.do');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

// Contoh halaman setelah login
Route::middleware('auth')->group(function () {
    Route::get('/home', function () {
        return view('home');
    })->name('home');

    Route::get('/me', [AuthController::class, 'me'])->name('me');
});
