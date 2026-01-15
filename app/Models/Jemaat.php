<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jemaat extends Model
{
    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'email',
        'no_hp',
        'alamat',
        'tanggal_lahir',
        'status_pernikahan',
        'tanggal_pernikahan',
        'pindah_dari',
        'pindah_ke'
    ];
}
