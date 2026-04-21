<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Universal Dashboard (cek role)
     */
    public function index()
    {
        $role = strtolower(Auth::user()->role);

        if ($role === 'admin') {
            return $this->adminDashboard();
        }

        if ($role === 'petugas') {
            return $this->petugasDashboard();
        }

        if ($role === 'peminjam') {
            return $this->peminjamDashboard();
        }

        abort(403);
    }

    /**
     * ===============================
     * ADMIN DASHBOARD
     * ===============================
     */
    private function adminDashboard()
    {
        $totalAlat = Alat::count();
        $dipinjam = Peminjaman::where('status', 'Dipinjam')->count();
        $terlambat = Peminjaman::where('status', 'Terlambat')->count();
        $totalUser = User::where('role', 'peminjam')->count();

        $recent = Peminjaman::with(['user', 'alat'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalAlat',
            'dipinjam',
            'terlambat',
            'totalUser',
            'recent'
        ));
    }

    /**
     * ===============================
     * PETUGAS DASHBOARD
     * ===============================
     */
    private function petugasDashboard()
    {
        $today = Carbon::today();

        $todayCount = Peminjaman::whereDate('created_at', $today)->count();
        $approvedToday = Peminjaman::whereDate('created_at', $today)
            ->where('status', 'Dipinjam') // ganti dari 'Disetujui'
            ->count();
        $pendingCount = Peminjaman::where('status', 'Pending')->count();
        $returnedToday = Peminjaman::whereDate('tanggal_kembali', $today)
            ->where('status', 'Kembali')
            ->count();

        $latest = Peminjaman::with(['user', 'alat'])
            ->latest()
            ->take(5)
            ->get();

        $totalAlat = Alat::count();
        $activeLoans = Peminjaman::where('status', 'Dipinjam')->count();
        $totalLoans = Peminjaman::count();

        return view('petugas.dashboard', compact(
            'todayCount',
            'approvedToday',
            'pendingCount',
            'returnedToday',
            'latest',
            'totalAlat',
            'activeLoans',
            'totalLoans'
        ));
    }

    /**
     * ===============================
     * PEMINJAM DASHBOARD
     * ===============================
     */
    private function peminjamDashboard()
    {
        $userId = Auth::id();

        $riwayat = Peminjaman::with('alat')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $totalLoans = Peminjaman::where('user_id', $userId)->count();
        $pendingCount = Peminjaman::where('user_id', $userId)
            ->where('status', 'Pending')
            ->count();

        $approvedCount = Peminjaman::where('user_id', $userId)
            ->where('status', 'Dipinjam') // konsisten dengan enum
            ->count();

        return view('peminjam.dashboard', compact(
            'riwayat',
            'totalLoans',
            'pendingCount',
            'approvedCount'
        ));
    }
}