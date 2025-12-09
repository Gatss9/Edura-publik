<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;

class KatalogController extends Controller
{
    // Halaman katalog umum (publik)
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Materi::query()->where('status', 'Published');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $kursus = $query->orderByDesc('created_at')
                        ->paginate(8)
                        ->withQueryString();

        // ⬇ pakai view publik: resources/views/katalog.blade.php
        return view('katalog', compact('kursus'));
    }

    // Detail kursus untuk pengunjung (belum tentu login)
    public function detail($id)
    {
        $materi = Materi::findOrFail($id);

        // ⬇ pakai view publik: resources/views/detail_kursus_public.blade.php
        return view('detail_kursus_public', compact('materi'));
    }
}
