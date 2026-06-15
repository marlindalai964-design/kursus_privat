<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswas';

    // Kolom 'kelas_sekolah' diganti menjadi 'kelas' agar sinkron dengan database
    protected $fillable = [
        'nama',
        'kelas',
    ];
}