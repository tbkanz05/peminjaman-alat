<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlatSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('alats')->insert([
            [
                'nama_alat' => 'Obeng',
                'kategori_id' => 2,
                'stok' => 10,
                'kondisi' => 'Baik',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_alat' => 'Multimeter',
                'kategori_id' => 1,
                'stok' => 5,
                'kondisi' => 'Baik',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_alat' => 'Tabung Reaksi',
                'kategori_id' => 3,
                'stok' => 20,
                'kondisi' => 'Rusak Ringan',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}