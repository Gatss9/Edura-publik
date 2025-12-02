<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Materi;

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
            'file_materi' => 'required|mimes:pdf,mp4,mkv,pptx,docx|max:102400'
        ]);

        $fileName = time().'_'.$request->file_materi->getClientOriginalName();
        $request->file_materi->move(public_path('materi'), $fileName);

        Materi::create([
            'user_id'   => auth()->id(),
            'judul'     => $request->judul,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'file'      => $fileName,
            'status'    => 'Pending'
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
            'status'      => 'required|in:Pending,Published,Rejected',
            'file_materi' => 'nullable|mimes:pdf,mp4,mkv|max:102400',
        ]);

        $data = [
            'judul'     => $request->judul,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'status' => ucfirst($request->status),
        ];

        if ($request->hasFile('file_materi')) {
            if ($materi->file && file_exists(public_path('materi/'.$materi->file))) {
                @unlink(public_path('materi/'.$materi->file));
            }

            $base = time().'_'.Str::slug(pathinfo($request->file_materi->getClientOriginalName(), PATHINFO_FILENAME));
            $ext  = $request->file_materi->getClientOriginalExtension();
            $final = $base.'.'.$ext;

            $request->file_materi->move(public_path('materi'), $final);
            $data['file'] = $final;
        }

        $materi->update($data);

        return redirect()->route('tutor.materi')->with('status', 'Materi berhasil diperbarui!');
    }
}