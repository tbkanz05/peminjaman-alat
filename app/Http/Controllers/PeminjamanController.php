<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        // Hanya petugas/admin bisa approve
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if (!in_array($user->role, ['admin', 'petugas', 'peminjam'])) {
                abort(403);
            }
            return $next($request);
        });
    }

    // Halaman dashboard peminjaman
    public function dashboard()
    {
        // Ambil semua peminjaman terbaru
        $peminjamans = Peminjaman::with(['user', 'alat'])
            ->latest()
            ->get();

        return view('admin.peminjaman.dashboard', compact('peminjamans'));
    }

    // Form peminjaman baru (peminjam)
    public function create()
    {
        return view('admin.peminjaman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        Peminjaman::create([
            'user_id' => auth()->id(),
            'alat_id' => $request->alat_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'Dipinjam',
        ]);

        return redirect()->route('peminjaman.dashboard')
            ->with('success', 'Peminjaman berhasil dibuat');
    }

    // Approve peminjaman (petugas/admin)
    public function setujui($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->status = 'Disetujui';
        $peminjaman->save();

        return redirect()->route('peminjaman.dashboard')
            ->with('success', 'Peminjaman disetujui');
    }

    // Laporan peminjaman
    public function laporan()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])->get();
        return view('admin.peminjaman.laporan', compact('peminjamans'));
    }
}