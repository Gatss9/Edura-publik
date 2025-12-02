<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use Illuminate\Support\Facades\Auth;

class ValidatorController extends Controller
{
    /**
     * Dashboard Validator
     */
    public function dashboard()
    {
        // Statistik kecil
        $pending   = Materi::where('status', 'Pending')->count();
        $disetujui = Materi::where('status', 'Published')->count();
        $ditolak   = Materi::where('status', 'Rejected')->count();

        // Ambil 5 pending terbaru
        $pendingMateri = Materi::where('status', 'Pending')
            ->with('tutor')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('validator.dashboard', compact(
            'pending',
            'disetujui',
            'ditolak',
            'pendingMateri'
        ));
    }

    /**
     * Daftar materi pending
     */
    public function pending()
    {
        $pendingMateri = Materi::where('status', 'Pending')
            ->with('tutor')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('validator.pending', compact('pendingMateri'));
    }

    /**
     * Halaman preview materi
     */
    public function preview($id)
    {
        $materi = Materi::with('tutor')->findOrFail($id);

        return view('validator.preview', compact('materi'));
    }

    /**
     * Validator menyetujui materi
     */
    public function setujui($id)
    {
        $materi = Materi::findOrFail($id);

        $materi->update([
            'status'        => 'Published',
            'alasan_tolak'  => null,
            'validator_id'  => Auth::id(),
        ]);

        return redirect()->route('validator.pending')
            ->with('success', 'Materi berhasil disetujui & dipublikasikan.');
    }

    /**
     * Validator menolak materi
     */
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'alasan' => 'required|string|min:5'
        ]);

        $materi = Materi::findOrFail($id);

        $materi->update([
            'status'        => 'Rejected',
            'alasan_tolak'  => $request->alasan,
            'validator_id'  => Auth::id(),
        ]);

        return redirect()->route('validator.pending')
            ->with('danger', 'Materi berhasil ditolak.');
    }

    /**
     * Riwayat validasi
     */
    public function riwayat()
    {
        $riwayat = Materi::whereIn('status', ['Published', 'Rejected'])
            ->with('tutor')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('validator.riwayat', compact('riwayat'));
    }

    public function detail($id)
    {
        $materi = Materi::with('tutor')->findOrFail($id);

        return view('validator.detail', compact('materi'));
    }
}