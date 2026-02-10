<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'nama_peminjam',
        'no_hp',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke detail peminjaman
    public function detail()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }

    // Relasi ke alat melalui detail peminjaman
    public function alat()
    {
        return $this->hasOneThrough(
            Alat::class,
            DetailPeminjaman::class,
            'peminjaman_id', // FK detail ke peminjaman
            'id',            // PK alat
            'id',            // PK peminjaman
            'alat_id'        // FK detail ke alat
        );
    }
}