<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pembayarans')->insert([
            [
                'siswa_id' => 1,
                'nominal' => 500000,
                'status' => 'Lunas'
            ],
            [
                'siswa_id' => 2,
                'nominal' => 450000,
                'status' => 'Belum Lunas'
            ]
        ]);
    }
}
