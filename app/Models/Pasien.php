<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $fillable = [
        'nama_pasien',
        'no_rm',
        'alamat',
        'no_hp'
    ];
}

