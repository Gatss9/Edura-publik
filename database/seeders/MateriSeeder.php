<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MateriSeeder extends Seeder
{
    public function run()
    {
        DB::table('materis')->insert([
            [
                'judul' => 'Pengenalan Pemrograman Web',
                'kategori' => 'Web Development',
                'deskripsi' => 'Dasar-dasar HTML, CSS, dan JavaScript.',
                'user_id' => 1,
                'file' => 'materi_web.pdf', // ← tambahkan ini
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Laravel Dasar',
                'kategori' => 'Framework',
                'deskripsi' => 'MVC, routing, blade template, migration.',
                'user_id' => 1,
                'file' => 'laravel_dasar.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Database & SQL',
                'kategori' => 'Database',
                'deskripsi' => 'Query dasar, relasi, normalisasi.',
                'user_id' => 1,
                'file' => 'database_sql.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'judul' => 'Database & SQL',
                'kategori' => 'Database',
                'deskripsi' => 'Query dasar, relasi, normalisasi.',
                'user_id' => 1,
                'file' => 'database_sql.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}