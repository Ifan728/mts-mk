<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';

    protected $fillable = [
        'nis',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'kelas_id',
        'tahun_masuk',
        'nama_ortu',
        'no_hp_ortu',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'kelas_id');
    }
}
