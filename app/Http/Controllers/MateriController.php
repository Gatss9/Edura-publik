<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi; // pastikan model dibuat

class MateriController extends Controller
{
    public function dashboard()
    {
        $materi   = Materi::orderBy('created_at', 'desc')->paginate(5);
        $komentar = []; // nanti bisa diisi dari database

        return view('dashboard_tutor', compact('materi', 'komentar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'kategori'    => 'required|string',
            'deskripsi'   => 'nullable|string',
            'file_materi' => 'required|mimes:pdf,mp4,mkv|max:102400',
        ]);

        $fileName = time() . '_' . $request->file_materi->getClientOriginalName();
        $request->file_materi->move(public_path('materi'), $fileName);

        Materi::create([
            'judul'     => $request->judul,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'file'      => $fileName,
            'status'    => 'pending',
            'user_id'   => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Materi berhasil diupload!');
    }
}