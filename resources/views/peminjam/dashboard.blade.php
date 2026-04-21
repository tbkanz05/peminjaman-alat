@extends('layouts.app')

@section('title', 'Dashboard Peminjam')

@section('header')
    <h1 class="text-xl font-bold">Dashboard Peminjam</h1>
@endsection

@section('content')

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    <div class="bg-blue-700 p-4 rounded shadow">
        <h2 class="text-white font-bold">Total Pengajuan</h2>
        <p class="text-2xl text-white">{{ $totalLoans }}</p>
    </div>

    <div class="bg-yellow-600 p-4 rounded shadow">
        <h2 class="text-white font-bold">Pending</h2>
        <p class="text-2xl text-white">{{ $pendingCount }}</p>
    </div>

    <div class="bg-green-600 p-4 rounded shadow">
        <h2 class="text-white font-bold">Dipinjam</h2>
        <p class="text-2xl text-white">{{ $approvedCount }}</p>
    </div>

</div>

<div class="mb-6">
    <a href="{{ route('peminjam.alat.ajukan') }}"
        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
        Ajukan Alat
    </a>

    <a href="{{ route('peminjam.riwayat.index') }}"
        class="bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded ml-2">
        Lihat Riwayat
    </a>
</div>

<h2 class="text-2xl font-bold mt-8 mb-4">5 Pengajuan Terakhir</h2>

<table class="w-full table-auto border-collapse border border-gray-700 datatable">
    <thead>
        <tr class="bg-gray-800">
            <th class="border border-gray-600 px-4 py-2 text-left">Alat</th>
            <th class="border border-gray-600 px-4 py-2">Tanggal Pinjam</th>
            <th class="border border-gray-600 px-4 py-2">Tanggal Kembali</th>
            <th class="border border-gray-600 px-4 py-2">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($riwayat as $item)
            <tr class="hover:bg-gray-800">
                <td class="border border-gray-600 px-4 py-2">
                    {{ optional($item->alat)->nama_alat ?? '-' }}
                </td>
                <td class="border border-gray-600 px-4 py-2">
                    {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}
                </td>
                <td class="border border-gray-600 px-4 py-2">
                    {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}
                </td>
                <td class="border border-gray-600 px-4 py-2">
                    @if($item->status === 'Pending')
                        <span class="text-yellow-400 font-semibold">Pending</span>
                    @elseif($item->status === 'Dipinjam')
                        <span class="text-green-400 font-semibold">Dipinjam</span>
                    @elseif($item->status === 'Ditolak')
                        <span class="text-red-400 font-semibold">Ditolak</span>
                    @else
                        {{ $item->status }}
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection