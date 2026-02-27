<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    Protected $table = 'siswa';

    protected $fillable = [
        'nama',
        'umur',
        'nilai'
    ];
}
