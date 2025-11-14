<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Materi; // WAJIB: Import Model Materi

class TutorController extends Controller
{
    // ============================
    // ✅ Dashboard Tutor (FULL)
    // ============================
    public function index()
    {
        // Statistik utama (Gunakan data dummy atau ganti dengan query database)
        $totalMateri      =  Materi::count();
        $totalSiswa       = 55;
        $totalKomentar    = 12;
        $materiPending    = Materi::where('user_id', Auth::id())->where('status', 'Pending')->count();;

        // Statistik tambahan (rekomendasi)
        $ratingTutor      = 4.8;
        $followers        = 150;
        $materiDisetujui  = Materi::where('user_id', Auth::id())->where('status', 'Published')->count();;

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
        $chartData   = [2, 1, 3, 0, 4, 1, 2];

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
    // ✅ Halaman Daftar Materi (DIPERBAIKI)
    // ============================
    public function materi(Request $request)
    {
        // 1. Ambil ID tutor yang sedang login
        $tutorId = Auth::id();

        // 2. Tentukan Query Dasar (materi hanya milik tutor ini)
        $materiBaseQuery = Materi::where('user_id', $tutorId);
        // Diasumsikan kolom user_id di tabel 'materis' menyimpan ID tutor.

        // ============================================
        // 3. HITUNG STATISTIK (Menggunakan Database Count)
        // ============================================
        // Menghitung total materi
        $total = $materiBaseQuery->count();

        // Menghitung status lainnya (memerlukan query terpisah)
        $published = Materi::where('user_id', $tutorId)->where('status', 'Published')->count();
        $pending   = Materi::where('user_id', $tutorId)->where('status', 'Pending')->count();
        $rejected  = Materi::where('user_id', $tutorId)->where('status', 'Rejected')->count();


        // ============================================
        // 4. AMBIL DATA UNTUK TABEL DENGAN PAGINATION
        // ============================================
        // Ambil data untuk tabel dengan pagination dan urutan terbaru di atas
        $materiList = $materiBaseQuery->orderBy('created_at', 'desc')->paginate(10);
        // Catatan: $materiBaseQuery di atas sudah mencakup filtering user_id.


        // ============================================
        // 5. KIRIMKAN SEMUA VARIABEL KE VIEW
        // ============================================
        return view('tutor.daftar_materi', compact(
            'materiList', 
            'total',
            'published',
            'pending',
            'rejected'
        ));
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