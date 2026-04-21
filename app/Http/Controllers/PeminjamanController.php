<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ... (existing methods)

    // Proses pengembalian alat (Petugas)
    public function kembalikan(Request $request, $id)
    {
        $request->validate([
            'tanggal_pengembalian' => 'required|date',
            'denda' => 'nullable|integer|min:0',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        // Kembalikan stok alat
        $alat = Alat::findOrFail($peminjaman->alat_id);
        $alat->increment('stok', $peminjaman->jumlah);

        $dendaAmount = $request->denda ?? 0;

        $peminjaman->update([
            'status' => 'Kembali',
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'denda' => $dendaAmount,
            'status_denda' => $dendaAmount > 0 ? 'belum_bayar' : null,
        ]);

        return back()->with('success', 'Alat berhasil dikembalikan');
    }
    public function daftarAlat()
    {
        $riwayat = Peminjaman::with('alat')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

              $alat = Alat::all();

    $pinjam = Peminjaman::where('user_id', Auth::id())->get();

        return view('peminjam.alat.index', compact('riwayat', 'alat', 'pinjam'));
    }

    // Form ajukan alat
    public function create()
    {
        $alat = Alat::with('kategori')->get();
        return view('peminjam.alat.ajukan', compact('alat'));
    }

    // Simpan peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        if ($request->jumlah > $alat->stok) {
            return back()->withErrors(['jumlah' => 'Jumlah melebihi stok yang tersedia']);
        }

        // Kurangi stok saat pengajuan
        $alat->decrement('stok', $request->jumlah);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $request->alat_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'Pending',
        ]);

        return redirect()->route('peminjam.riwayat.index')
            ->with('success', 'Peminjaman berhasil diajukan dan menunggu persetujuan petugas');
    }

    // Riwayat peminjaman user
    public function index()
    {
        $riwayat = Peminjaman::with('alat.kategori')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('peminjam.riwayat.index', compact('riwayat'));
    }

    // Daftar peminjaman untuk petugas (semua pending)
    public function petugasPeminjaman()
    {
        $peminjaman = Peminjaman::with(['user', 'alat.kategori'])
            ->orderByRaw("CASE WHEN status = 'Pending' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('petugas.peminjaman.index', compact('peminjaman'));
    }

    // Laporan peminjaman (petugas)
    // Laporan peminjaman (petugas)
    public function laporan(Request $request)
    {
        $laporan = Peminjaman::with(['user', 'alat'])
            ->orderBy('created_at', 'desc')
            ->get();

        if ($request->has('cetak')) {
            return view('petugas.laporan.cetak', compact('laporan'));
        }

        return view('petugas.laporan.index', compact('laporan'));
    }

    // Setujui peminjaman (petugas)
    public function setujui($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'Dipinjam']);

        return back()->with('success', 'Peminjaman berhasil disetujui');
    }

    // Tolak peminjaman (petugas)
    public function tolak($id)
    {
        $peminjaman = Peminjaman::where('status', 'Pending')->findOrFail($id);

        // Kembalikan stok alat karena ditolak
        $alat = Alat::findOrFail($peminjaman->alat_id);
        $alat->increment('stok', $peminjaman->jumlah);

        $peminjaman->delete();

        return back()->with('success', 'Peminjaman berhasil ditolak');
    }

    // Batalkan peminjaman Pending
    public function batalkan($id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())
            ->where('status', 'Pending')
            ->findOrFail($id);

        // Kembalikan stok alat karena dibatalkan
        $alat = Alat::findOrFail($peminjaman->alat_id);
        $alat->increment('stok', $peminjaman->jumlah);

        $peminjaman->delete();

        return response()->json(['success' => true, 'message' => 'Peminjaman berhasil dibatalkan']);
    }

    // Peminjam mengajukan pembayaran denda
    public function bayarDenda($id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())
            ->where('status_denda', 'belum_bayar')
            ->findOrFail($id);

        $peminjaman->update(['status_denda' => 'menunggu_konfirmasi']);

        return back()->with('success', 'Pembayaran denda telah diajukan, menunggu konfirmasi petugas.');
    }

    // Petugas konfirmasi pembayaran denda (lunas)
    public function konfirmasiDenda($id)
    {
        $peminjaman = Peminjaman::where('status_denda', 'menunggu_konfirmasi')->findOrFail($id);

        $peminjaman->update(['status_denda' => 'lunas']);

        return back()->with('success', 'Pembayaran denda telah dikonfirmasi.');
    }

    // Petugas tolak pembayaran denda
    public function tolakDenda($id)
    {
        $peminjaman = Peminjaman::where('status_denda', 'menunggu_konfirmasi')->findOrFail($id);

        $peminjaman->update(['status_denda' => 'belum_bayar']);

        return back()->with('success', 'Pembayaran denda ditolak, status dikembalikan ke belum bayar.');
    }
}