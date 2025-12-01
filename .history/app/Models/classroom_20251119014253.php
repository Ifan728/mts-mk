<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'nama_kelas',
        'wali_kelas_id',
        'keterangan',
    ];
}
