<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bukus')->insert([

                'judul' => 'Pemrograman PHP untuk Pemula',
                'pengarang' => 'Andi Susanto',
                'penerbit' => 'Elex Media Komputindo',
                'tahun_terbit' => 2020,
                'harga' => 75000.00,
                'created_at' => now(),
                'updated_at' => now(),

        ]);

    }
}
