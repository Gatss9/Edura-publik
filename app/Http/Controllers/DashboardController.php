<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Materi;
use App\Models\Komentar;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalTutor = User::where('role', 'tutor')->count();
        $totalMateri = Materi::count();
        $totalKomentar = Komentar::count();

        return view('dashboard', compact(
            'totalUsers',
            'totalTutor',
            'totalMateri',
            'totalKomentar'
        ));
    }
}