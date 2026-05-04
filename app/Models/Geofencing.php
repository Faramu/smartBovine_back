<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Geofencing extends Model
{
    use HasFactory;

    protected $table = 'geofencing';
    protected $primaryKey = 'id_pagar';

    protected $fillable = [
        'nama_area',
        'latitude',
        'longitude',
        'radius'
    ];
}
