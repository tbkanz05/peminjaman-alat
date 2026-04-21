<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanPeminjam extends Model
{
    use HasFactory;

    // Pakai tabel yang sama
    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',       // siapa yang meminjam
        'alat_id',       // alat yang dipinjam
        'jumlah',        // jumlah pinjam
        'status',        // status peminjaman (ajukan, disetujui, dikembalikan)
        'tanggal_pinjam',
        'tanggal_kembali'
    ];

    // Relasi ke alat
    public function alat()
    {
        return $this->belongsTo(\App\Models\Alat::class, 'alat_id');
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}