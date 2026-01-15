<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveWaktuFromJadwalIbadahTable extends Migration
{
    public function up()
    {
        Schema::table('jadwal_ibadah', function (Blueprint $table) {
            $table->dropColumn('waktu');
        });
    }

    public function down()
    {
        Schema::table('jadwal_ibadah', function (Blueprint $table) {
            $table->time('waktu');
        });
    }
}
