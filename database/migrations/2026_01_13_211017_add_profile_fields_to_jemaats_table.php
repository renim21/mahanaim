<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jemaats', function (Blueprint $table) {

            if (!Schema::hasColumn('jemaats', 'jenis_kelamin')) {
                $table->enum('jenis_kelamin', ['Laki-laki','Perempuan'])->after('nama');
            }

            if (!Schema::hasColumn('jemaats', 'no_hp')) {
                $table->string('no_hp')->nullable()->after('jenis_kelamin');
            }

            if (!Schema::hasColumn('jemaats', 'alamat')) {
                $table->string('alamat')->nullable()->after('no_hp');
            }

            if (!Schema::hasColumn('jemaats', 'tanggal_lahir')) {
                $table->date('tanggal_lahir')->nullable()->after('alamat');
            }

            if (!Schema::hasColumn('jemaats', 'status_pernikahan')) {
                $table->string('status_pernikahan')->nullable()->after('tanggal_lahir');
            }

            if (!Schema::hasColumn('jemaats', 'tanggal_pernikahan')) {
                $table->date('tanggal_pernikahan')->nullable()->after('status_pernikahan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('jemaats', function (Blueprint $table) {

            if (Schema::hasColumn('jemaats', 'tanggal_pernikahan')) {
                $table->dropColumn('tanggal_pernikahan');
            }

            if (Schema::hasColumn('jemaats', 'status_pernikahan')) {
                $table->dropColumn('status_pernikahan');
            }

            if (Schema::hasColumn('jemaats', 'tanggal_lahir')) {
                $table->dropColumn('tanggal_lahir');
            }

            if (Schema::hasColumn('jemaats', 'alamat')) {
                $table->dropColumn('alamat');
            }

            if (Schema::hasColumn('jemaats', 'no_hp')) {
                $table->dropColumn('no_hp');
            }

            if (Schema::hasColumn('jemaats', 'jenis_kelamin')) {
                $table->dropColumn('jenis_kelamin');
            }
        });
    }
};
