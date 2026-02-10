<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalAlat = Alat::count();
        $dipinjam = Peminjaman::where('status', 'Dipinjam')->count();
        $terlambat = Peminjaman::where('status', 'Terlambat')->count();
        $totalUser = DB::table('users')->count();
        $recent = Peminjaman::with(['user', 'alat'])->latest()->take(5)->get();

        // Panggil view di folder admin
        return view('admin.dashboard', compact('totalAlat', 'dipinjam', 'terlambat', 'totalUser', 'recent'));
    }
}