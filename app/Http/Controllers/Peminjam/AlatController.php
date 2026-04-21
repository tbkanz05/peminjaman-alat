<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class AlatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Daftar alat + status peminjaman user
    public function index()
    {
        $alats = Alat::with('kategori')->get();

        // Ambil peminjaman user yang belum selesai, keyBy alat_id
        $peminjamans = Peminjaman::where('user_id', Auth::id())
            ->whereIn('status', ['Pending', 'Dipinjam'])
            ->get()
            ->keyBy('alat_id');

        return view('peminjam.alat.index', compact('alats', 'peminjamans'));
    }

    // Riwayat peminjaman lengkap
    public function riwayat()
    {
        $riwayat = Peminjaman::with('alat', 'user')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('peminjam.riwayat.index', compact('riwayat'));
    }
}