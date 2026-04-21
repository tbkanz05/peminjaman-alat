<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LatePeminjamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::where('role', '!=', 'admin')->first();
        $alat = \App\Models\Alat::first();

        if ($user && $alat) {
            \App\Models\Peminjaman::create([
                'user_id' => $user->id,
                'alat_id' => $alat->id,
                'jumlah' => 1,
                'tanggal_pinjam' => now()->subDays(10),
                'tanggal_kembali' => now()->subDays(3),
                'status' => 'Dipinjam',
            ]);
        }
    }
}
