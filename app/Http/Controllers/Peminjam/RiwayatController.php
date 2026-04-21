<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:peminjam']);
    }

    /**
     * Daftar riwayat peminjaman user
     */
    public function index()
    {
        $riwayat = Peminjaman::with('alat')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('peminjam.riwayat.index', compact('riwayat'));
    }
}