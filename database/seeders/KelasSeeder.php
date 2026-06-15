<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kelas')->insert([
            [
                'siswa_id' => 1,
                'pengajar_id' => 1,
                'mapel' => 'Matematika',
                'jadwal' => 'Senin 16:00'
            ],
            [
                'siswa_id' => 2,
                'pengajar_id' => 2,
                'mapel' => 'Bahasa Inggris',
                'jadwal' => 'Selasa 15:00'
            ]
        ]);
    }
}