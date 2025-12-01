<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $table = 'teachers';

    protected $fillable = [
        'user_id',
        'nama',
        'nip',
        'jenis_kelamin',
        'pendidikan_terakhir',
        'mata_pelajaran_utama',
        'no_hp',
        'alamat',
        'foto',
    ];
}
