<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jemaats', function (Blueprint $table) {
            $table->string('pindah_dari')->nullable()->after('alamat');
            $table->string('pindah_ke')->nullable()->after('pindah_dari');
        });
    }

    public function down(): void
    {
        Schema::table('jemaats', function (Blueprint $table) {
            $table->dropColumn(['pindah_dari', 'pindah_ke']);
        });
    }
};
