<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKursusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kursus', function (Blueprint $table) {
            $table->id('id_kursus');
            $table->string('nama_kursus');
            $table->text('deskripsi')->nullable();
            $table->date('tgl_dibuat')->default(now());
            $table->enum('kategori', ['Dasar Pemrograman', 'Desain Grafis', 'UI/UX', 'Bahasa Inggris', 'Digital Marketing', 'Microsoft Office', 
            'Data Science','Machine Learning','Public Speaking','Video Editing', 'Keweirausahaan', 'Cyber Security','Cloud Computing', 'Graphic Illustration',
            'Photography','Memasak Makanan Sehat','Fotografi Dasar','Bisnis Online','Data Analysis','Bahasa Jepang' ]);
            $table->string('tingkatan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kursus');
    }
}
