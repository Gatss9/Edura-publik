<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Materi;
use App\Models\Komentar;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Dashboard Admin (Poin 3 & 8)
    public function index()
    {
        // Data statistik placeholder
        $totalUsers = 1500; 
        $totalTutor = 55;
        $totalSiswa = 1445;
        $totalMateri = 120;
        $materiReview = 8; // Materi Pending Review
        $totalKomentar = 350;

        // Data Chartjs dummy (Poin 8)
        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
        $chartData = [100, 200, 150, 300, 250, 400];

        return view('admin.dashboard_admin', compact(
            'totalUsers', 'totalTutor', 'totalSiswa', 'totalMateri', 'materiReview', 'totalKomentar', 'chartLabels', 'chartData'
        ));
    }

    // Kelola Pengguna (Poin 3)
    public function kelolaPengguna()
    {
        // Data dummy untuk tabel (ganti dengan User::all() di implementasi nyata)
        $users = collect([
            (object)['id' => 1, 'name' => 'Admin Utama', 'email' => 'admin@edura.com', 'role' => 'admin'],
            (object)['id' => 2, 'name' => 'Budi Santoso', 'email' => 'budi@tutor.com', 'role' => 'tutor'],
            (object)['id' => 3, 'name' => 'Rina Wijaya', 'email' => 'rina@murid.com', 'role' => 'murid'],
            (object)['id' => 4, 'name' => 'Joko Susilo', 'email' => 'joko@tutor.com', 'role' => 'tutor', 'status' => 'Banned'],
        ]);
        return view('admin.kelola_pengguna', compact('users'));
    }
    
    // Review Materi (Poin 3 & 7)
    public function reviewMateri()
    {
        // Data dummy untuk materi pending
        $pendingMateri = collect([
            (object)['id' => 101, 'judul' => 'Pengenalan Python Tingkat Lanjut', 'tutor' => 'Budi Santoso', 'tanggal_upload' => '2025-11-09', 'file_type' => 'video'],
            (object)['id' => 102, 'judul' => 'Grammar Bahasa Inggris A2', 'tutor' => 'Maya Sari', 'tanggal_upload' => '2025-11-08', 'file_type' => 'pdf'],
        ]);
        return view('admin.review_materi', compact('pendingMateri'));
    }
}