<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sesi_ibadah')) {
            Schema::create('sesi_ibadah', function (Blueprint $table) {
                $table->id();
                $table->foreignId('jadwal_ibadah_id')->constrained()->cascadeOnDelete();
                $table->string('nama_sesi');
                $table->time('jam_mulai');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_ibadah');
    }
};
