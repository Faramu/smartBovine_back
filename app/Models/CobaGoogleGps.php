<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CobaGoogleGps extends Model
{
    use HasFactory;
        protected $table = 'coba_google_gps'; // Kasih tau ini nama tabelnya
    protected $fillable = ['device_name', 'latitude', 'longitude', 'keterangan'];
}
