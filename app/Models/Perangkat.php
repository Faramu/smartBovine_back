<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perangkat extends Model
{
    use HasFactory;

    protected $table = 'perangkat';
    protected $primaryKey = 'id_perangkat';
    public $incrementing = false; // Karena id_perangkat berupa string
    protected $keyType = 'string';

    protected $fillable = [
        'id_perangkat',
        'id_sapi',
        'status_alat',
        'rekam_data',
    ];

    /**
     * Relasi ke tabel Sapi.
     */
    public function sapi()
    {
        return $this->belongsTo(Sapi::class, 'id_sapi', 'id_sapi');
    }
}
