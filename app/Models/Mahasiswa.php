<?php

// app/Models/Mahasiswa.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    // Nama tabel yang digunakan
    protected $table = 'mahasiswa';

    // Kolom yang dapat diisi (mass assignment)
    protected $fillable = [
        'nama',
        'nim',
        'jurusan',
    ];
}
