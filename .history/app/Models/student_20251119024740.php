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
        'kelas',        // ini yang baru, teks
        'tanggal_lahir',
        'tahun_masuk',
        'alamat',
        'nama_ortu',
        'no_hp_ortu',
        // kelas_id tetap ada di tabel tapi kita tidak pakai di form
    ];
}
