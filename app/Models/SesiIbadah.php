<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiIbadah extends Model
{
    // ⬅️ INI WAJIB
    protected $table = 'sesi_ibadahs';

    protected $fillable = ['jadwal_ibadah_id','nama_sesi','jam_mulai'];

    public function jadwal()
    {
        return $this->belongsTo(JadwalIbadah::class,'jadwal_ibadah_id');
    }
}
