<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kategoris')->insert([
            ['nama_kategori' => 'Elektronik', 'deskripsi' => 'Alat elektronik', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Pertukangan', 'deskripsi' => 'Alat pertukangan', 'created_at' => now(), 'updated_at' => now()],
            ['nama_kategori' => 'Laboratorium', 'deskripsi' => 'Alat laboratorium', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}