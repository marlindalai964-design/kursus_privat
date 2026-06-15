<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengajarSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pengajars')->insert([
            [
                'nama' => 'Budi Santoso',
                'mapel' => 'Matematika'
            ],
            [
                'nama' => 'Siti Aminah',
                'mapel' => 'Bahasa Inggris'
            ],
            [
                'nama' => 'Andi Wijaya',
                'mapel' => 'Fisika'
            ]
        ]);
    }
}