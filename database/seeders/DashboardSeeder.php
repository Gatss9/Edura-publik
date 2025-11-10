<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DashboardSeeder extends Seeder
{
    public function run()
    {
        DB::table('dashboard_stats')->insert([
            [
                'total_users' => 53,
                'total_materi' => 12,
                'total_komentar' => 78,
                'total_aktivitas' => 27,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}