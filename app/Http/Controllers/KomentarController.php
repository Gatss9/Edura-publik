<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Komentar;
use App\Models\Materi;
use Illuminate\Support\Facades\DB;


class KomentarController extends Controller
{
      public function store(Request $request, $id_materi)
    {
        $request->validate([
            'komentar' => ['required', 'string', 'min:1', 'max:1000'],
        ]);

        $materi = Materi::findOrFail($id_materi);

        // Murid harus terdaftar di materi ini
        $enrolled = DB::table('kursus_murid')
            ->where('user_id', auth()->id())
            ->where('id_kursus', $materi->id_kursus)
            ->whereIn('status', ['Aktif', 'Selesai'])
            ->exists();

        if (!$enrolled) {
            return back()->withErrors(['komentar' => 'Kamu tidak terdaftar di materi ini.'])->withInput();
        }

        Komentar::create([
            'materi_id' => $materi->id,
            'user_id'   => auth()->id(),
            'parent_id' => null, // komentar utama
            'komentar'  => $request->komentar,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim.');
    }

    public function reply(Request $request, $id_komentar)
    {
        $request->validate([
            'komentar' => ['required', 'string', 'min:1', 'max:1000'],
        ]);

        $parent = Komentar::with('materi')->findOrFail($id_komentar);

        // Murid harus terdaftar di materi parent komentar
        $enrolled = DB::table('kursus_murid')
            ->where('user_id', auth()->id())
            ->where('id_kursus', $parent->materi->id_kursus)
            ->whereIn('status', ['Aktif', 'Selesai'])
            ->exists();

        if (!$enrolled) {
            return back()->withErrors(['komentar' => 'Kamu tidak terdaftar di materi ini.'])->withInput();
        }

        Komentar::create([
            'materi_id' => $parent->materi_id,
            'user_id'   => auth()->id(),
            'parent_id' => $parent->id, // ini reply
            'komentar'  => $request->komentar,
        ]);

        return back()->with('success', 'Balasan terkirim.');
    }
    
}
