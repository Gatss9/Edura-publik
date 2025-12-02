<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Materi;
use App\Models\Komentar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AdminController extends Controller
{
    // Dashboard Admin (Poin 3 & 8)
    public function index()
    {
        // Statistik nyata
        $totalUsers = User::count();
        $totalTutor = User::where('role', 'tutor')->count();
        $totalSiswa = User::where('role', 'murid')->count();
        $totalKomentar = Komentar::count();

        // Materi
        $totalMateriPublish = Materi::where('status', 'Publish')->count();
        
        // (Tidak dipakai lagi di admin)
        // $materiReview = Materi::where('status', 'Pending')->count();

        // Chart dummy
        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
        $chartData = [100, 200, 150, 300, 250, 400];

        return view('admin.dashboard_admin', compact(
            'totalUsers',
            'totalTutor',
            'totalSiswa',
            'totalKomentar',
            'totalMateriPublish',
            'chartLabels',
            'chartData'
        ));
    }

    // Kelola Pengguna (Poin 3)
    public function kelolaPengguna()
    {
        $users = User::all();
        return view('admin.kelola_pengguna', compact('users'));
    }

    // Review Materi (Poin 3 & 7)
   // Review Materi (Poin 3 & 7)
    public function reviewMateri()
    {
        // Ambil semua materi dengan status "Pending" dari database
        $pendingMateri = Materi::with('tutor')
            ->where('status', 'Pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.review_materi', compact('pendingMateri'));
    }

    // Kelola Komentar (Poin 3)
    public function kelolaKomentar()
    {
        $komentar = Komentar::with('user')->get();
        return view('admin.komentar', compact('komentar'));
    }

}