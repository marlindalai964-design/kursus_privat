<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    // Pastikan string di bawah ini adalah 'transaksi' (bukan yang lain)
    Schema::create('transaksi', function (Blueprint $table) {
        $table->id();
        // kolom lainnya...
        $table->timestamps();
    });
}
};