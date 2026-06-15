<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    // Jika nama tabelmu di database bernama 'pembayaran'
    protected $table = 'pembayaran'; 

    // Jika nama tabelmu mengikuti bawaan Laravel ('transaksis'), silakan ganti atau hapus baris $table di atas.
}