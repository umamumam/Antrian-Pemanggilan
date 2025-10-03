<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    protected $fillable = [
        'tanggal',
        'no_antrian',
        'jenis_layanan',
        'status'
    ];

    protected $casts = [
        'tanggal' => 'datetime'
    ];
}
