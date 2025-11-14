<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

Route::view('/tentang', 'tentang')->name('tentang');
Route::view('/kontak', 'kontak')->name('kontak');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');

/*
|--------------------------------------------------------------------------
| Auth Pages (Guest Only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    // ✅ Perbaikan: route login GET -> login.form
    Route::view('/login', 'login')->name('login.form');

    // ✅ Perbaikan: route register GET -> register.form
    Route::view('/register', 'register')->name('register.form');

    Route::view('/lupa-password', 'lupa-password')->name('password.request');

    // ✅ Perbaikan: route POST /login -> login (tidak bentrok dengan GET)
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    // ✅ Perbaikan: route POST register -> register.exec
    Route::post('/register', [AuthController::class, 'register'])->name('register.exec');
});

/*
|--------------------------------------------------------------------------
| Authenticated Users Only
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Murid
    Route::middleware('role:murid')->group(function () {

        Route::get('/dashboard/murid', function () {
            return view('murid.dashboard_murid');
        })->name('dashboard.murid');

        //halaman kursus murid
        Route::get('/dashboard/murid/kursus', [KatalogController::class, 'murid'])
            ->name('murid.kursus');
    });

    // Dashboard Tutor
    Route::middleware('role:tutor')->prefix('tutor')->group(function () {
        Route::get('/dashboard', [TutorController::class, 'index'])->name('dashboard.tutor');
        Route::get('/upload', [TutorController::class, 'upload'])->name('tutor.upload');
        Route::get('/materi', [TutorController::class, 'materi'])->name('tutor.materi');
        Route::get('/komentar', [TutorController::class, 'komentar'])->name('tutor.komentar');
        Route::post('/materi/store', [MateriController::class, 'store'])->name('materi.store');
        Route::get('/materi/{id}/edit', [MateriController::class, 'edit'])->name('tutor.materi.edit');
        Route::put('/materi/{id}', [MateriController::class, 'update'])->name('tutor.materi.update');
    });

    // Dashboard Admin
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard.admin');
        Route::get('/pengguna', [AdminController::class, 'kelolaPengguna'])->name('admin.pengguna');
        Route::get('/review-materi', [AdminController::class, 'reviewMateri'])->name('admin.review');
    });
});
