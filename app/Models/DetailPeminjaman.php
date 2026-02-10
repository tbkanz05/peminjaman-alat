<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    protected $table = 'detail_peminjaman'; // pastikan sesuai nama tabel di DB

    protected $fillable = [
        'peminjaman_id',
        'alat_id',
        'jumlah',
    ];

    // Relasi ke Alat
    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }

    // Relasi ke Peminjaman
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }
}