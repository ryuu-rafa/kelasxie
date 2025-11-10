<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('siswas')->insert([
            [
                'nama' => 'Markus',
                'kelas' => 'XIE',
                'jurusan' => 'RPL',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Suhartono',
                'kelas' => 'XIB',
                'jurusan' => 'DKV',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Irwan',
                'kelas' => 'XIE',
                'jurusan' => 'RPL',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
