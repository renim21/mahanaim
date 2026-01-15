<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Booking extends Model
{
    protected $fillable = [
        'kode_booking',
        'user_id',
        'sesi_ibadah_id',
        'kursi_id',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sesiIbadah()
    {
        return $this->belongsTo(SesiIbadah::class);
    }

    public function kursi()
    {
        return $this->belongsTo(Kursi::class);
    }
}
