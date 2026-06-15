<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('siswas')->insert([
            [
                'nama' => 'Ahmad Fauzi',
                'kelas_sekolah' => 'XI IPA'
            ],
            [
                'nama' => 'Dewi Lestari',
                'kelas_sekolah' => 'X IPS'
            ],
            [
                'nama' => 'Rizky Pratama',
                'kelas_sekolah' => 'XII IPA'
            ]
        ]);
    }
}
