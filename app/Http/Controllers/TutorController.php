<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Materi;
use App\Models\Komentar;
use App\Models\User;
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
    $totalMateri      = Materi::where('user_id', $tutorId)->count();
    $totalSiswa       = User::where('role', 'murid')->count();
    $totalKomentar    = Komentar::whereHas('materi', function($q) use ($tutorId) {
                            $q->where('user_id', $tutorId);
                        })->count();
    $materiPending    = Materi::where('user_id', $tutorId)->where('status', 'Pending')->count();

    // Materi disetujui
    $materiDisetujui  = Materi::where('user_id', $tutorId)->where('status', 'Published')->count();

    // Ambil komentar TERBARU dari database
    $komentarTerbaru = Komentar::whereHas('materi', function($q) use ($tutorId) {
                            $q->where('user_id', $tutorId);
                        })
                        ->with(['user', 'materi'])
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get()
                        ->map(function($k) {
                            return (object)[
                                'nama_siswa' => $k->user->name,
                                'materi'     => $k->materi->judul,
                                'komentar'   => $k->komentar,
                                'waktu'      => $k->created_at->diffForHumans(),
                            ];
                        });

    // Fake data lainnya
    $ratingTutor = 4.8;
    $followers   = 150;

    $popularMateri = collect([
        (object)['judul' => 'Dasar PHP Laravel', 'views' => 120],
        (object)['judul' => 'Bootstrap UI/UX',  'views' => 98],
        (object)['judul' => 'Git & GitHub Dasar', 'views' => 76],
    ]);

    $notifikasi = collect([
        (object) ['pesan' => '2 materi Anda sedang direview admin.'],
        (object) ['pesan' => 'Ada komentar baru pada materi Anda.'],
    ]);

    // $chartLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    // $chartData   = [2,1,3,0,4,1,2];
    // ======================================
        // GRAFIK: JUMLAH MATERI PER HARI (MINGGU INI)
        // ======================================
        $startOfWeek = Carbon::now()->startOfWeek(Carbon::MONDAY); // Senin
        $endOfWeek   = Carbon::now()->endOfWeek(Carbon::SUNDAY);   // Minggu

        // Ambil total materi per tanggal untuk tutor ini, minggu ini
        $materiPerHari = Materi::selectRaw('DATE(created_at) as tanggal, COUNT(*) as total')
            ->where('user_id', $tutorId)
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal'); // hasil: ['2025-03-10' => 3, '2025-03-11' => 1, ...]

        // Label tetap Sen–Min
        $chartLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $chartData   = [];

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
    // UPLOAD MATERI
    // ============================
    public function upload()
    {
        return view('tutor.upload_materi');
    }

    // ============================
    // DAFTAR MATERI
    // ============================
    public function materi(Request $request)
    {
        $tutorId = Auth::id();
        $materiBaseQuery = Materi::where('user_id', $tutorId);

        $total     = Materi::where('user_id', $tutorId)->count();
        $published = Materi::where('user_id', $tutorId)->where('status', 'Published')->count();
        $pending   = Materi::where('user_id', $tutorId)->where('status', 'Pending')->count();
        $rejected  = Materi::where('user_id', $tutorId)->where('status', 'Rejected')->count();

        $materiList = Materi::where('user_id', $tutorId)
    ->orderBy('created_at', 'desc')
    ->paginate(10);

        $materiList = $materiBaseQuery->orderBy('created_at', 'desc')->paginate(10);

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
            'materi'   => $komentar->materi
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
            'user_id'   => Auth::id(),   // tutor
            'parent_id' => $id,
            'komentar'  => $request->komentar,
        ]);

        return back()->with('success', 'Balasan berhasil dikirim.');
    }
}