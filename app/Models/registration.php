<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'nama',
        'nisn',
        'jenis_kelamin',
        'tanggal_lahir',
        'asal_sekolah',
        'alamat',
        'nama_ortu',
        'no_hp_ortu',
        'status',
    ];
}
