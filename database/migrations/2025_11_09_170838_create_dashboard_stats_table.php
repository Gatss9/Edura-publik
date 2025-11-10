<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDashboardStatsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dashboard_stats', function (Blueprint $table) {
            $table->id();
            $table->integer('total_users')->default(0);
            $table->integer('total_materi')->default(0);
            $table->integer('total_komentar')->default(0);
            $table->integer('total_aktivitas')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('dashboard_stats');
    }
}
