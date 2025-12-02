<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddValidatorColumnsToMaterisTable extends Migration
{
    public function up()
    {
        Schema::table('materis', function (Blueprint $table) {
            $table->unsignedBigInteger('validator_id')->nullable()->after('user_id');
            $table->text('alasan_tolak')->nullable()->after('status');
        });
    }

    public function down()
    {
        Schema::table('materis', function (Blueprint $table) {
            $table->dropColumn(['validator_id', 'alasan_tolak']);
        });
    }
}