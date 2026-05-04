<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sapi extends Model
{
    use HasFactory;

    protected $table = 'sapi';
    protected $primaryKey = 'id_sapi';

    protected $fillable = [
        'nama_sapi',
        'jenis_kelamin',
        'jenis_sapi',
        'umur_bulan',
        'berat_kg',
    ];

    /**
     * Daftar jenis sapi yang tersedia (untuk validasi & dropdown).
     */
    public static function jenisSapiOptions(): array
    {
        return [
            'Limosin',
            'Simmental',
            'Brahman',
            'Bali',
            'Madura',
            'PO',
            'Angus',
            'Hereford',
            'Brahman Cross',
            'Aceh',
        ];
    }
}
