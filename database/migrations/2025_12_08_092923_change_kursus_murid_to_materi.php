<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // 1. Bikin id_kursus boleh NULL (supaya tidak wajib diisi lagi)
        DB::statement('ALTER TABLE `kursus_murid` MODIFY `id_kursus` BIGINT(20) UNSIGNED NULL');

        // 2. Tambah kolom materi_id + foreign key ke tabel materi
        Schema::table('kursus_murid', function (Blueprint $table) {
            if (!Schema::hasColumn('kursus_murid', 'materi_id')) {
                $table->unsignedBigInteger('materi_id')->nullable()->after('user_id');

                $table->foreign('materi_id')
                      ->references('id')->on('materis')
                      ->onDelete('cascade');
            }
        });
    }

    public function down()
    {
        // rollback: hapus FK & kolom materi_id, balikin id_kursus jadi NOT NULL lagi
        Schema::table('kursus_murid', function (Blueprint $table) {
            if (Schema::hasColumn('kursus_murid', 'materi_id')) {
                $table->dropForeign(['materi_id']);
                $table->dropColumn('materi_id');
            }
        });

        DB::statement('ALTER TABLE `kursus_murid` MODIFY `id_kursus` BIGINT(20) UNSIGNED NOT NULL');
    }
};
