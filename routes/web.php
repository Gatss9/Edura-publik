<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ValidatorController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\KomentarController;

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
Route::get('/katalog/{id}', [KatalogController::class, 'detail'])->name('katalog.detail');

/*
|--------------------------------------------------------------------------
| Auth Pages (Guest Only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login.form');
    Route::view('/register', 'register')->name('register.form');
    Route::view('/lupa-password', 'lupa-password')->name('password.request');

    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/register', [AuthController::class, 'register'])->name('register.exec');
});

/*
|--------------------------------------------------------------------------
| Authenticated Users Only
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
    |---------------------- MURID ----------------------
    */
    Route::middleware('role:murid')->prefix('murid')->group(function () {

        // Dashboard murid
        Route::get('/dashboard', [MuridController::class, 'dashboard'])
            ->name('dashboard.murid');

        // Daftar kursus (katalog versi murid)
        Route::get('/kursus', [MuridController::class, 'kursus'])
            ->name('murid.kursus');

        // Ambil kursus (ambil materi)
        Route::post('/kursus/{id_kursus}/ambil', [MuridController::class, 'ambilKursus'])
            ->name('murid.kursus.ambil');

        // Detail / halaman belajar kursus (materi)
        Route::get('/kursus/{id_kursus}', [MuridController::class, 'detailKursus'])
            ->name('murid.kursus.detail');

        // halaman belajar materi (baru)
        Route::get('/materi/{id_materi}', [MuridController::class, 'detailMateri'])
            ->name('murid.materi.detail');    

        //Bisa Komentarr materii cuyyyy + Replyyy
        Route::post('/materi/{id_materi}/komentar', [KomentarController::class, 'store'])
            ->name('murid.materi.komentar.store');

        Route::post('/komentar/{id_komentar}/reply', [KomentarController::class, 'reply'])
            ->name('murid.komentar.reply');

        // Halaman komentar saya    
        Route::get('/komentar-saya', [MuridController::class, 'komentarSaya'])
            ->name('murid.komentar.saya');
    });

    /*
    |---------------------- TUTOR ----------------------
    */
    Route::middleware('role:tutor')->prefix('tutor')->group(function () {
        Route::get('/dashboard', [TutorController::class, 'index'])->name('dashboard.tutor');
        Route::get('/upload', [TutorController::class, 'upload'])->name('tutor.upload');
        Route::get('/materi', [TutorController::class, 'materi'])->name('tutor.materi');
        Route::get('/komentar', [TutorController::class, 'komentar'])->name('tutor.komentar');
    
        // ⬇️ PENTING: pakai TutorController, bukan MateriController
        Route::post('/materi/store', [TutorController::class, 'store'])->name('materi.store');
    
        Route::get('/materi/{id}/edit', [MateriController::class, 'edit'])->name('tutor.materi.edit');
        Route::put('/materi/{id}', [MateriController::class, 'update'])->name('tutor.materi.update');
        Route::get('/komentar/{id}/balas', [TutorController::class, 'balas'])->name('tutor.balas');
        Route::post('/komentar/{id}/balas', [TutorController::class, 'kirimBalasan'])->name('tutor.kirimBalasan');
    
        Route::get('/tutor', [AdminController::class, 'tutorIndex'])->name('admin.tutor.index');
        Route::get('/tutor/{tutor}/kursus', [AdminController::class, 'tutorKursusForm'])->name('admin.tutor.kursus.form');
        Route::post('/tutor/{tutor}/kursus', [AdminController::class, 'tutorKursusSave'])->name('admin.tutor.kursus.save');

    });    

    /*
    |---------------------- ADMIN ----------------------
    */
    /*
    |---------------------- ADMIN ----------------------
    */
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard.admin');

        Route::get('/pengguna', [AdminController::class, 'kelolaPengguna'])->name('admin.pengguna');
        Route::get('/pengguna/tambah', [AdminController::class, 'formTambahPengguna'])->name('admin.pengguna.create');
        Route::post('/pengguna', [AdminController::class, 'simpanPengguna'])->name('admin.pengguna.store');
        Route::get('/pengguna/{user}/edit', [AdminController::class, 'formEditPengguna'])->name('admin.pengguna.edit');
        Route::put('/pengguna/{user}', [AdminController::class, 'updatePengguna'])->name('admin.pengguna.update');
        Route::delete('/pengguna/{user}', [AdminController::class, 'hapusPengguna'])->name('admin.pengguna.destroy');
        Route::patch('/pengguna/{user}/toggle-ban', [AdminController::class, 'toggleBan'])->name('admin.pengguna.toggleBan');

        Route::get('/review-materi', [AdminController::class, 'reviewMateri'])->name('admin.review');
        Route::get('/komentar', [AdminController::class, 'kelolaKomentar'])->name('admin.komentar');

        // DIUBAH
        Route::get('/tutor', [AdminController::class, 'tutorIndex'])->name('admin.tutor.index');
        Route::get('/tutor/{tutor}/kursus', [AdminController::class, 'tutorKursusForm'])->name('admin.tutor.kursus.form');
        Route::post('/tutor/{tutor}/kursus', [AdminController::class, 'tutorKursusSave'])->name('admin.tutor.kursus.save');

        // KURSUS
        Route::get('/kursus', [AdminController::class, 'kursusIndex'])->name('admin.kursus.index');
        Route::get('/kursus/tambah', [AdminController::class, 'kursusCreate'])->name('admin.kursus.create');
        Route::post('/kursus', [AdminController::class, 'kursusStore'])->name('admin.kursus.store');



    });

    /*
    |---------------------- VALIDATOR ----------------------
    */
    Route::middleware('role:validator')->prefix('validator')->group(function () {
        Route::get('/dashboard', [ValidatorController::class, 'dashboard'])->name('validator.dashboard');
        Route::get('/pending', [ValidatorController::class, 'pending'])->name('validator.pending');
        Route::get('/preview/{id}', [ValidatorController::class, 'preview'])->name('validator.preview');
        Route::post('/setujui/{id}', [ValidatorController::class, 'setujui'])->name('validator.setujui');
        Route::post('/tolak/{id}', [ValidatorController::class, 'tolak'])->name('validator.tolak');
        Route::get('/riwayat', [ValidatorController::class, 'riwayat'])->name('validator.riwayat');
        Route::get('/detail/{id}', [ValidatorController::class, 'detail'])->name('validator.detail');
    });

});