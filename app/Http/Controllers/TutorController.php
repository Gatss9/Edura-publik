<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Materi;
use App\Models\Komentar;
use App\Models\User;
use App\Models\Kursus;
use Carbon\Carbon;

class TutorController extends Controller
{
    // ============================
    // DASHBOARD
    // ============================
    public function index()
    {
        $tutorId = Auth::id();

        // Statistik
        $totalMateri = Materi::where('user_id', $tutorId)->count();
        $totalSiswa = User::where('role', 'murid')->count();
        $totalKomentar = Komentar::whereHas('materi', function ($q) use ($tutorId) {
            $q->where('user_id', $tutorId);
        })->count();
        $materiPending = Materi::where('user_id', $tutorId)->where('status', 'Pending')->count();

        // Materi disetujui
        $materiDisetujui = Materi::where('user_id', $tutorId)->where('status', 'Published')->count();

        // Ambil komentar TERBARU dari database
        $komentarTerbaru = Komentar::whereHas('materi', function ($q) use ($tutorId) {
            $q->where('user_id', $tutorId);
        })
            ->with(['user', 'materi'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($k) {
                return (object) [
                    'nama_siswa' => $k->user->name,
                    'materi' => $k->materi->judul,
                    'komentar' => $k->komentar,
                    'waktu' => $k->created_at->diffForHumans(),
                ];
            });

        // Fake data lainnya
        $ratingTutor = 4.8;
        $followers = 150;

        $popularMateri = collect([
            (object) ['judul' => 'Dasar PHP Laravel', 'views' => 120],
            (object) ['judul' => 'Bootstrap UI/UX', 'views' => 98],
            (object) ['judul' => 'Git & GitHub Dasar', 'views' => 76],
        ]);

        $notifikasi = collect([
            (object) ['pesan' => '2 materi Anda sedang direview admin.'],
            (object) ['pesan' => 'Ada komentar baru pada materi Anda.'],
        ]);

        // ======================================
        // GRAFIK: JUMLAH MATERI PER HARI (MINGGU INI)
        // ======================================
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY); // Senin
        $endOfWeek = Carbon::now()->endOfWeek(Carbon::SUNDAY);   // Minggu

        // Ambil total materi per tanggal untuk tutor ini, minggu ini
        $materiPerHari = Materi::selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
            ->where('user_id', $tutorId)
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal'); // hasil: ['2025-03-10' => 3, '2025-03-11' => 1, ...]

        // Label tetap Sen–Min
        $chartLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $chartData = [];

        // Isi data sesuai urutan hari
        for ($i = 0; $i < 7; $i++) {
            $tanggal = $startOfWeek->copy()->addDays($i)->toDateString();
            $chartData[] = $materiPerHari[$tanggal] ?? 0;  // kalau tidak ada, isi 0
        }

        return view('tutor.dashboard_tutor', compact(
            'totalMateri',
            'totalSiswa',
            'totalKomentar',
            'materiPending',
            'materiDisetujui',
            'komentarTerbaru',
            'popularMateri',
            'ratingTutor',
            'followers',
            'notifikasi',
            'chartLabels',
            'chartData'
        ));
    }

    // ============================
    // FORM UPLOAD MATERI
    // ============================
    public function upload()
    {
        //return view('tutor.upload_materi');
        $kursus = auth()->user()
            ->kursusDiampu()
            ->orderBy('nama_kursus')
            ->get();

        return view('tutor.upload_materi', compact('kursus'));
    }

    // ============================
    // SIMPAN MATERI (POST)
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            // 'id_kursus'   => ['required', 'exists:kursus,id_kursus'],
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string',
            'level' => 'nullable|string',     // pastikan kolomnya ada jika mau disimpan
            'durasi' => 'nullable|integer',   // pastikan kolomnya ada jika mau disimpan
            'deskripsi' => 'required|string',
            'jenis' => 'nullable|string',    // pastikan kolomnya ada jika mau disimpan
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'file_materi' => 'nullable|mimes:pdf,mp4,pptx,docx,zip|max:153600', // 150 MB
            'youtube_url' => 'nullable|url',
        ]);

        // dd($request->id_kursus);
        // Cek apakah tutor ini mengampu kursus yang dipilih
        // dd($request->all());
        $allowed = auth()->user()->kursusDiampu()
            ->where('kursus.id_kursus', $request->id_kursus)
            ->exists();
        abort_unless($allowed, 403, 'Kamu tidak diizinkan upload ke kursus ini.');


        // Minimal salah satu: file ATAU link YouTube
        if (!$request->hasFile('file_materi') && !$request->filled('youtube_url')) {
            return back()
                ->withErrors(['file_materi' => 'Silakan upload file materi atau isi link YouTube minimal salah satu.'])
                ->withInput();
        }

        // Upload thumbnail
        $pathThumbnail = null;
        if ($request->hasFile('gambar')) {
            $pathThumbnail = $request->file('gambar')->store('materi/thumbnail', 'public');
        }

        // Upload file materi (kalau ada)
        $pathFile = null;
        if ($request->hasFile('file_materi')) {
            $pathFile = $request->file('file_materi')->store('materi/file', 'public');
        }

        // Simpan ke database
        Materi::create([
            'user_id' => Auth::id(),
            'id_kursus' => $request->id_kursus,//Ini untuk relasi kursus
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'file' => $pathFile,              // kolom di tabel: file
            'gambar' => $pathThumbnail,
            'status' => 'Pending',
            'validator_id' => null,
            'alasan_tolak' => null,
            'youtube_url' => $request->youtube_url,  // pastikan sudah ditambahkan di model & migration
            // kalau kamu punya kolom level, durasi, jenis di tabel:
            // 'level'    => $request->level,
            // 'durasi'   => $request->durasi,
            // 'jenis'    => $request->jenis,
        ]);

        // Sesuaikan nama route di bawah dengan route daftar materi kamu
        return redirect()
            ->route('tutor.materi') // ganti jika nama route-nya berbeda
            ->with('success', 'Materi berhasil diupload dan menunggu review admin.');
    }

    // ============================
    // DAFTAR MATERI
    // ============================
    public function materi(Request $request)
    {
        $tutorId = Auth::id();
        $materiBaseQuery = Materi::where('user_id', $tutorId);

        $total = $materiBaseQuery->count();
        $published = (clone $materiBaseQuery)->where('status', 'Published')->count();
        $pending = (clone $materiBaseQuery)->where('status', 'Pending')->count();
        $rejected = (clone $materiBaseQuery)->where('status', 'Rejected')->count();

        $materiList = $materiBaseQuery
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('tutor.daftar_materi', compact(
            'materiList',
            'total',
            'published',
            'pending',
            'rejected'
        ));
    }

    // ============================
    // KOMENTAR SISWA (DARI DATABASE)
    // ============================
    public function komentar()
    {
        // Ambil semua komentar untuk materi milik tutor ini
        $komentar = Komentar::whereHas('materi', function ($q) {
            $q->where('user_id', Auth::id());
        })
            ->whereNull('parent_id')      // hanya komentar utama
            ->with('user', 'materi', 'replies.user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('tutor.komentar', compact('komentar'));
    }

    // ============================
    // HALAMAN BALAS KOMENTAR
    // ============================
    public function balas($id)
    {
        $komentar = Komentar::with('user', 'replies.user', 'materi')->findOrFail($id);

        // Tutor hanya bisa membalas komentar pada materinya sendiri
        if ($komentar->materi->user_id != Auth::id()) {
            abort(403, 'Anda tidak boleh membalas komentar ini.');
        }

        return view('tutor.balas', [
            'komentar' => $komentar,
            'materi' => $komentar->materi
        ]);
    }

    // ============================
    // KIRIM BALASAN
    // ============================
    public function kirimBalasan(Request $request, $id)
    {
        $request->validate([
            'komentar' => 'required|min:3'
        ]);

        $parent = Komentar::with('materi')->findOrFail($id);

        // Pastikan tutor membalas komentar di materinya sendiri
        if ($parent->materi->user_id != Auth::id()) {
            abort(403, 'Tidak bisa membalas komentar ini.');
        }

        Komentar::create([
            'materi_id' => $parent->materi_id,
            'user_id' => Auth::id(),   // tutor
            'parent_id' => $id,
            'komentar' => $request->komentar,
        ]);

        return back()->with('success', 'Balasan berhasil dikirim.');
    }

}