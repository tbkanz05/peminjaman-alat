<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        $this->middleware(function ($request, $next) {
            if (auth()->user()->role !== 'admin') {
                abort(403);
            }
            return $next($request);
        });
    }

    // Daftar alat
    public function index()
    {
        $alats = Alat::with('kategori')->get();
        return view('admin.alat.index', compact('alats')); // <-- admin.alat
    }

    // Form tambah alat
    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.alat.create', compact('kategoris')); // <-- admin.alat
    }

    // Simpan alat baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required|string',
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|string',
        ]);

        Alat::create($request->only([
            'nama_alat',
            'kategori_id',
            'stok',
            'kondisi'
        ]));

        return redirect()->route('admin.alat.index')
            ->with('success', 'Alat berhasil ditambahkan');
    }

    // Form edit alat
    public function edit(Alat $alat)
    {
        $kategoris = Kategori::all();
        return view('admin.alat.edit', compact('alat', 'kategoris')); // <-- admin.alat
    }

    // Update alat
    public function update(Request $request, Alat $alat)
    {
        $request->validate([
            'nama_alat' => 'required|string',
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|string',
        ]);

        $alat->update($request->only([
            'nama_alat',
            'kategori_id',
            'stok',
            'kondisi'
        ]));

        return redirect()->route('admin.alat.index')
            ->with('success', 'Alat berhasil diperbarui');
    }

    // Hapus alat
    public function destroy(Alat $alat)
    {
        $alat->delete();

        return redirect()->route('admin.alat.index')
            ->with('success', 'Alat berhasil dihapus');
    }
}