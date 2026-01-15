<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kursi extends Model
{
    protected $table = 'kursis';

    protected $fillable = [
        'sesi_ibadah_id',
        'kode_kursi',
        'status'
    ];

    public function sesi()
    {
        return $this->belongsTo(SesiIbadah::class, 'sesi_ibadah_id');
    }
}
