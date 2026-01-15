<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kursis')) {
            Schema::create('kursis', function (Blueprint $table) {
                $table->id();

                $table->foreignId('sesi_ibadah_id')
                      ->constrained('sesi_ibadah')
                      ->cascadeOnDelete();

                $table->string('kode_kursi');
                $table->enum('status', ['available', 'booked'])->default('available');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('kursis');
    }
};
