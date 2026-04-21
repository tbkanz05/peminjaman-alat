@extends('layouts.app')

@section('title', 'Laporan Peminjaman')

@section('header')
    Laporan Peminjaman
@endsection

@section('content')

<div class="bg-gray-800 p-6 rounded-xl shadow">

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">Rekap Data Peminjaman</h2>

        <a href="{{ route('petugas.laporan.index') }}?cetak=pdf"
           class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded">
            Cetak Laporan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse datatable">
            <thead>
                <tr class="border-b border-gray-700 text-gray-300">
                    <th class="py-3">Nama</th>
                    <th class="py-3">Alat</th>
                    <th class="py-3">Tanggal Pinjam</th>
                    <th class="py-3">Tanggal Kembali</th>
                    <th class="py-3">Denda</th>
                    <th class="py-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($laporan as $item)
                    <tr class="border-b border-gray-700 hover:bg-gray-700/40">
                        <td class="py-3">{{ $item->user->name ?? '-' }}</td>
                        <td class="py-3">{{ $item->alat->nama_alat ?? '-' }}</td>
                        <td class="py-3">{{ $item->tanggal_pinjam }}</td>
                        <td class="py-3">{{ $item->tanggal_kembali ?? '-' }}</td>
                        <td class="py-3">Rp {{ number_format($item->denda ?? 0, 0, ',', '.') }}</td>
                        <td class="py-3">{{ ucfirst($item->status) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection