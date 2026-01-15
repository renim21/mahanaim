<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up()
{
    Schema::table('jemaats', function (Blueprint $table) {
        $table->string('pindah_dari')->nullable();
        $table->string('pindah_ke')->nullable();
    });
}

public function down()
{
    Schema::table('jemaats', function (Blueprint $table) {
        $table->dropColumn(['pindah_dari','pindah_ke']);
    });
}

