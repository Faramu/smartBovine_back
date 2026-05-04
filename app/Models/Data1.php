<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Data1 extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara manual karena defaultnya Laravel mencari 'data1s'
    protected $table = 'data1';

    // Kolom mana saja yang boleh diisi
    protected $fillable = [
        'id_perangkat',
        'suhu',
        'suhu_lingkungan',
        'acc_x',
        'acc_y',
        'acc_z'
    ];
}
