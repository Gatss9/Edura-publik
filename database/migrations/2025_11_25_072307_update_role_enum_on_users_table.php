<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateRoleEnumOnUsersTable extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('murid','tutor','admin','validator') DEFAULT 'murid'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('murid','tutor') DEFAULT 'murid'");
    }
}