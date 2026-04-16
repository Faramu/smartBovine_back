<?php
// app/Models/LokasiSapi1.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiSapi1 extends Model
{
    protected $table = 'lokasi_sapi_1';

    protected $fillable = [
        'device',
        'latitude',
        'longitude',
        'kmph',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'kmph' => 'float',
    ];
}