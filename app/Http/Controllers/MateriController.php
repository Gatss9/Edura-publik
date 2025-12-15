<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Materi;
use App\Models\Komentar;

class MateriController extends Controller
{
    public function dashboard()
    {
        // Ambil data dari model Materi
        $materiList = Materi::orderByDesc('created_at')->paginate(10);
    
        // Hitung statistik global
        $total     = Materi::count();
        $published = Materi::where('status', 'Published')->count();
        $pending   = Materi::where('status', 'Pending')->count();
        $rejected  = Materi::where('status', 'Rejected')->count();
    
        // Kirim semuanya ke view
        return view('tutor.daftar_materi', compact(
            'materiList',
            'total',
            'published',
            'pending',
            'rejected'
        ));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|max:255',
            'kategori'    => 'required',
            'deskripsi'   => 'nullable|string',
            'file_materi' => 'required|mimes:pdf,mp4,mkv,pptx,docx|max:102400',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Simpan file materi
        $fileName = time().'_'.$request->file_materi->getClientOriginalName();
        $request->file_materi->move(public_path('materi'), $fileName);

        // Simpan gambar (jika ada)
        $gambarName = null;
        if ($request->hasFile('gambar')) {
            $gambarName = time().'_thumb_'.$request->gambar->getClientOriginalName();
            $request->gambar->move(public_path('materi/gambar'), $gambarName);
        }

        Materi::create([
            'user_id'   => auth()->id(),
            'judul'     => $request->judul,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'file'      => $fileName,
            'gambar'    => $gambarName,   // <-- simpan nama file gambar
            'status'    => 'Pending',
        ]);

        return redirect()->route('tutor.materi')
                        ->with('status', 'Materi berhasil diupload dan menunggu validasi!');
    }

    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        return view('tutor.materi_edit', compact('materi'));
    }

    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $request->validate([
            'judul'       => 'required|string|max:255',
            'kategori'    => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            //'status'      => 'required|in:Pending,Published,Rejected',
            'file_materi' => 'nullable|mimes:pdf,mp4,mkv,pptx,docx|max:102400',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'judul'     => $request->judul,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
           // 'status'    => ucfirst($request->status),
        ];

        // Update file materi (kalau di-upload baru)
        if ($request->hasFile('file_materi')) {
            // Hapus file lama kalau ada
            if ($materi->file && file_exists(public_path('materi/'.$materi->file))) {
                @unlink(public_path('materi/'.$materi->file));
            }

            $base  = time().'_'.Str::slug(pathinfo($request->file_materi->getClientOriginalName(), PATHINFO_FILENAME));
            $ext   = $request->file_materi->getClientOriginalExtension();
            $final = $base.'.'.$ext;

            $request->file_materi->move(public_path('materi'), $final);
            $data['file'] = $final;
        }

        // Update gambar (kalau di-upload baru)
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama kalau ada
            if ($materi->gambar && file_exists(public_path('materi/gambar/'.$materi->gambar))) {
                @unlink(public_path('materi/gambar/'.$materi->gambar));
            }

            $baseGambar  = time().'_thumb_'.Str::slug(pathinfo($request->gambar->getClientOriginalName(), PATHINFO_FILENAME));
            $extGambar   = $request->gambar->getClientOriginalExtension();
            $finalGambar = $baseGambar.'.'.$extGambar;

            $request->gambar->move(public_path('materi/gambar'), $finalGambar);
            $data['gambar'] = $finalGambar;
        }

        $materi->update($data);

        return redirect()->route('tutor.materi')->with('status', 'Materi berhasil diperbarui!');
    } 
    
    public function show($id)
    {
        $materi = Materi::findOrFail($id);
        
        // Ambil komentar flat (tanpa balasan)
        $komentars = Komentar::with('user')
        ->where('materi_id', $materi->id)
        ->whereNull('parent_id')   // penting: no replies
        ->latest()
        ->paginate(10);
        
        return view('materi.show', compact('materi', 'komentars'));
    }
}