<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KomentarSeeder extends Seeder
{
    public function run()
    {
        DB::table('komentars')->insert([
            [
                'user_id' => 1,
                'materi_id' => 1,
                'komentar' => 'Materinya sangat mudah dipahami!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'materi_id' => 1,
                'komentar' => 'Tolong jelaskan contoh studi kasus.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 3,
                'materi_id' => 2,
                'komentar' => 'Sangat membantu untuk ujian besok!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}