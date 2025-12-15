<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use App\Models\Komentar;
use App\Models\KursusMurid;
use App\Models\Kursus;
use Illuminate\Support\Facades\Auth;

class MuridController extends Controller
{
    // ==============================
    // DASHBOARD MURID
    // ==============================
    public function dashboard()
    {
        $user = Auth::user();

        // Hitung statistik
        $kursusAktif = KursusMurid::where('user_id', $user->id)
                            ->where('status', 'Aktif')   // sesuaikan dengan enum di DB
                            ->count();

        $kursusSelesai = KursusMurid::where('user_id', $user->id)
                            ->where('status', 'Selesai')
                            ->count();

        $totalKomentar = Komentar::where('user_id', $user->id)->count();

        // Kursus (materi) yang diambil murid
        $kursusSaya = KursusMurid::with(['kursus', 'kursus.tutors'])   // pastikan relasi kursus() ada di model KursusMurid
                        ->where('user_id', $user->id)
                        ->wherenotNull('id_kursus')
                        ->latest()
                        ->take(3)
                        ->get();

        // Rekomendasi Kursus lain
        $rekomendasi = Kursus::latest()
                        ->take(3)
                        ->get();

        return view('murid.dashboard', compact(
            'user',
            'kursusAktif',
            'kursusSelesai',
            'totalKomentar',
            'kursusSaya',
            'rekomendasi'
        ));
    }

    // ==============================
    // HALAMAN DAFTAR KURSUS (MATERI)
    // ==============================
    public function kursus(Request $request)
    {
        $query = Kursus::query();

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kursus', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Materi yang tampil sebagai kursus
        $kursus = $query
            ->select('id_kursus', 'nama_kursus', 'deskripsi', 'kategori') //ada gambar awalnya
            ->orderByDesc('created_at')
            ->paginate(8);

        // ID kursus yang sudah diambil murid ini
        $kursusDiambil = KursusMurid::where('user_id', Auth::id())
                            ->whereNotNull('id_kursus')
                            ->pluck('id_kursus')
                            ->toArray();

        return view('murid.kursus', compact('kursus', 'kursusDiambil'));
    }

    // ==============================
    // AMBIL KURSUS (MATERI)
    // ==============================
    public function ambilKursus($id_kursus)
    {
        $user = Auth::user();

        // Pastikan materi-nya ada dan Published
        $kursus = Kursus::findOrFail($id_kursus);

        // Cek apakah murid sudah pernah ambil materi ini
        $sudahAmbil = KursusMurid::where('user_id', $user->id)
                        ->where('id_kursus', $kursus->id_kursus)
                        ->exists();

        if (! $sudahAmbil) {
            KursusMurid::create([
                'user_id'   => $user->id,
                'id_kursus' => $kursus->id_kursus,
                'status'    => 'Aktif',   // sesuaikan dengan enum di DB
                'progress' => 0, // kalau kamu punya kolom progress
            ]);
        }

        return redirect()
            ->route('murid.kursus.detail', $kursus->id_kursus)
            ->with('success', 'Kursus berhasil diambil!');
    }

    // ==============================
    // DETAIL KURSUS UNTUK MURID (DETAIL MATERI)
    // ==============================
    public function detailKursus($id_kursus)
    {
        $kursus = Kursus::with(['materi' => function ($q) {
            $q->where('status', 'Published')->orderBy('created_at', 'asc');
        }])
        
        ->findOrFail($id_kursus);




    //(opsional) proteksi: murid harus sudah ambil kursus
   $enrolled = KursusMurid::where('user_id', Auth::id())
        ->where('id_kursus', $kursus->id_kursus)
        ->exists();
        
        abort_unless($enrolled, 403);
        return view('murid.detail_kursus', compact('kursus'));
    }  

    public function detailMateri($id_materi)
{
    $materi = Materi::with('tutor')
        ->where('status', 'Published')
        ->findOrFail($id_materi);

    // proteksi: murid harus sudah ambil kursus dari materi ini
    $enrolled = KursusMurid::where('user_id', Auth::id())
        ->where('id_kursus', $materi->id_kursus)
        ->whereIn('status', ['Aktif', 'Selesai'])
        ->exists();

    abort_unless($enrolled, 403);

    $komentars = Komentar::with(['user', 'replies.user'])
        ->where('materi_id', $materi->id)
        ->whereNull('parent_id')
        ->latest()
        ->paginate(10);

    return view('murid.detail', compact('materi', 'komentars'));
}


    public function komentarSaya()
    {
        $user = Auth::user();
        $komentarSaya = Komentar::with(['materi', 'parent.user'])
        ->where('user_id', $user->id)
        ->latest()
        ->paginate(10);

        return view('murid.komentarsaya', compact('komentarSaya'));
    }
}