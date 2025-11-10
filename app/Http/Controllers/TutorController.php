<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TutorController extends Controller
{
    // ============================
    // ✅ Dashboard Tutor (FULL)
    // ============================
    public function index()
    {
        // Statistik utama
        $totalMateri      = 12;
        $totalSiswa       = 55;
        $totalKomentar    = 12;
        $materiPending    = 2;

        // Statistik tambahan (rekomendasi)
        $ratingTutor      = 4.8; // Skor rata-rata dari siswa
        $followers        = 150; // jumlah siswa mengikuti tutor
        $materiDisetujui  = 10;  // materi yang sudah disetujui admin

        // Notifikasi tutor
        $notifikasi = collect([
            (object) ['pesan' => '2 materi Anda sedang direview admin.'],
            (object) ['pesan' => 'Ada komentar baru pada materi "Dasar PHP Laravel".'],
            (object) ['pesan' => 'Jangan lupa upload materi minggu ini.'],
        ]);

        // Materi terpopuler
        $popularMateri = collect([
            (object)['judul' => 'Dasar PHP Laravel', 'views' => 120],
            (object)['judul' => 'Bootstrap UI/UX',     'views' => 98],
            (object)['judul' => 'Git & GitHub Dasar',  'views' => 76],
        ]);

        // Komentar terbaru siswa
        $komentarTerbaru = collect([
            (object)[
                'nama_siswa' => 'Budi',
                'materi'     => 'Dasar PHP Laravel',
                'komentar'   => 'Penjelasan bagus!',
                'waktu'      => '2 jam lalu'
            ],
            (object)[
                'nama_siswa' => 'Ani',
                'materi'     => 'Bootstrap UI/UX',
                'komentar'   => 'Video sangat jelas!',
                'waktu'      => '6 jam lalu'
            ],
            (object)[
                'nama_siswa' => 'Rizky',
                'materi'     => 'Git & GitHub Dasar',
                'komentar'   => 'Keren bang, sangat membantu!',
                'waktu'      => '1 hari lalu'
            ]
        ]);

        // Grafik aktivitas 7 hari
        $chartLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $chartData   = [2, 1, 3, 0, 4, 1, 2]; // jumlah materi/aktivitas

        return view('tutor.dashboard_tutor', compact(
            'totalMateri',
            'totalSiswa',
            'totalKomentar',
            'materiPending',
            'ratingTutor',
            'followers',
            'materiDisetujui',
            'notifikasi',
            'popularMateri',
            'komentarTerbaru',
            'chartLabels',
            'chartData'
        ));
    }

    // ============================
    // ✅ Halaman Upload Materi
    // ============================
    public function upload()
    {
        return view('tutor.upload_materi');
    }

    // ============================
    // ✅ Halaman Daftar Materi
    // ============================
    public function materi()
    {
        $materiList = collect([
            (object)[
                'id'             => 1,
                'nama_materi'    => 'Pengenalan HTML',
                'kategori'       => 'Pemrograman',
                'status'         => 'Published',
                'tanggal_upload' => '2025-11-01'
            ],
            (object)[
                'id'             => 2,
                'nama_materi'    => 'Dasar CSS3',
                'kategori'       => 'Desain Grafis',
                'status'         => 'Pending',
                'tanggal_upload' => '2025-11-09'
            ]
        ]);

        return view('tutor.daftar_materi', compact('materiList'));
    }

    // ============================
    // ✅ Halaman Komentar Siswa
    // ============================
    public function komentar()
    {
        $komentar = collect([
            (object)[
                'nama_siswa' => 'Rina',
                'materi'     => 'Pengenalan HTML',
                'komentar'   => 'Ada materi lanjutan?',
                'created_at' => now()->subDay(1)
            ],
            (object)[
                'nama_siswa' => 'Joko',
                'materi'     => 'Dasar CSS3',
                'komentar'   => 'Sangat membantu!',
                'created_at' => now()->subHours(5)
            ],
        ]);

        return view('tutor.komentar', compact('komentar'));
    }
}