<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKursusTutorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    { 
    
        Schema::create('kursus_tutor', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_kursus');
        $table->unsignedBigInteger('tutor_id');
        $table->timestamps();

        $table->foreign('id_kursus')->references('id_kursus')->on('kursus')->cascadeOnDelete();
        $table->foreign('tutor_id')->references('id')->on('users')->cascadeOnDelete();

        $table->unique(['id_kursus', 'tutor_id']);
    });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kursus_tutor');
    }
}
