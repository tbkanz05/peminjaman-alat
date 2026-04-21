<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Alat;

class AlatController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:petugas']);
    }

    // Daftar alat
    public function index()
    {
        $alats = Alat::with('kategori')->get();
        return view('petugas.alat.index', compact('alats'));
    }
}
