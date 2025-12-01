<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $table = 'registrations';

    protected $fillable = [
        'nama',
        'nisn',
        'jenis_kelamin',
        'asal_sekolah',
        'alamat',
        'no_hp',
        'nama_ortu',
        'status',
    ];
}
