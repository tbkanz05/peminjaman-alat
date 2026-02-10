@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-3xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="bg-red-700 p-4 rounded shadow">
        <h2 class="text-white font-bold">Total Alat</h2>
        <p class="text-2xl">{{ $totalAlat }}</p>
    </div>

    <div class="bg-yellow-600 p-4 rounded shadow">
        <h2 class="text-white font-bold">Sedang Dipinjam</h2>
        <p class="text-2xl">{{ $dipinjam }}</p>
    </div>

    <div class="bg-orange-500 p-4 rounded shadow">
        <h2 class="text-white font-bold">Terlambat</h2>
        <p class="text-2xl">{{ $terlambat }}</p>
    </div>

    <div class="bg-green-700 p-4 rounded shadow">
        <h2 class="text-white font-bold">Total User</h2>
        <p class="text-2xl">{{ $totalUser }}</p>
    </div>
</div>

<h2 class="text-2xl font-bold mt-8 mb-4">5 Aktivitas Terbaru</h2>

<table class="w-full table-auto border-collapse border border-gray-700">
    <thead>
        <tr class="bg-gray-800">
            <th class="border border-gray-600 px-2 py-1">Peminjam</th>
            <th class="border border-gray-600 px-2 py-1">Alat</th>
            <th class="border border-gray-600 px-2 py-1">Jumlah</th>
            <th class="border border-gray-600 px-2 py-1">Tanggal Pinjam</th>
            <th class="border border-gray-600 px-2 py-1">Tanggal Kembali</th>
            <th class="border border-gray-600 px-2 py-1">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($recent as $peminjaman)
        <tr class="hover:bg-gray-800">
            <td class="border border-gray-600 px-2 py-1">{{ $peminjaman->nama_peminjam ?? ($peminjaman->user->name ?? '-') }}</td>
            <td class="border border-gray-600 px-2 py-1">{{ $peminjaman->alat->nama_alat ?? '-' }}</td>
            <td class="border border-gray-600 px-2 py-1">{{ $peminjaman->jumlah ?? '-' }}</td>
            <td class="border border-gray-600 px-2 py-1">{{ $peminjaman->tanggal_pinjam }}</td>
            <td class="border border-gray-600 px-2 py-1">{{ $peminjaman->tanggal_kembali }}</td>
            <td class="border border-gray-600 px-2 py-1">{{ $peminjaman->status }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="border border-gray-600 px-2 py-1 text-center">Belum ada aktivitas</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection