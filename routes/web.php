<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

use App\Http\Controllers\KatalogController;

Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');