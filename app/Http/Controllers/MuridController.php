<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use App\Models\Komentar;
use App\Models\KursusMurid;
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
        $kursusSaya = KursusMurid::with('materi')   // pastikan relasi materi() ada di model KursusMurid
                        ->where('user_id', $user->id)
                        ->latest()
                        ->take(3)
                        ->get();

        // Rekomendasi materi lain
        $rekomendasi = Materi::where('status', 'Published')
                        ->latest()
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
        $query = Materi::where('status', 'Published');

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Materi yang tampil sebagai kursus
        $kursus = $query
            ->select('id', 'judul', 'deskripsi', 'kategori', 'gambar')
            ->orderByDesc('created_at')
            ->paginate(8);

        // ID materi yang sudah diambil murid ini
        $kursusDiambil = KursusMurid::where('user_id', Auth::id())
                            ->pluck('materi_id')
                            ->toArray();

        return view('murid.kursus', compact('kursus', 'kursusDiambil'));
    }

    // ==============================
    // AMBIL KURSUS (AMBIL MATERI)
    // ==============================
    public function ambilKursus($id_materi)
    {
        $user = Auth::user();

        // Pastikan materi-nya ada dan Published
        $materi = Materi::where('status', 'Published')->findOrFail($id_materi);

        // Cek apakah murid sudah pernah ambil materi ini
        $sudahAmbil = KursusMurid::where('user_id', $user->id)
                        ->where('materi_id', $materi->id)
                        ->exists();

        if (! $sudahAmbil) {
            KursusMurid::create([
                'user_id'   => $user->id,
                'materi_id' => $materi->id,
                'status'    => 'Aktif',   // sesuaikan dengan enum di DB
                // 'progress' => 0, // kalau kamu punya kolom progress
            ]);
        }

        return redirect()
            ->route('murid.kursus.detail', $materi->id)
            ->with('success', 'Kursus berhasil diambil!');
    }

    // ==============================
    // DETAIL KURSUS UNTUK MURID (DETAIL MATERI)
    // ==============================
    public function detailKursus($id_materi)
    {
        // load materi + data tutor
        $materi = Materi::with('tutor')
                    ->where('status', 'Published')
                    ->findOrFail($id_materi);
    
        return view('murid.detail', compact('materi'));
    }    
}