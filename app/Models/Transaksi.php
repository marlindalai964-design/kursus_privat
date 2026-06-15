<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;

    // Menentukan nama tabel di database
    protected $table = 'transaksis';

    // MEMBUKA IZIN AKSES KOLOM (Mengatasi MassAssignmentException)
    protected $fillable = [
        'nama_siswa',
        'nominal',
        'status',
    ];
}