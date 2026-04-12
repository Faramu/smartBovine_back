<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class Peternak extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'peternaks';
    protected $primaryKey = 'id_peternak';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}
