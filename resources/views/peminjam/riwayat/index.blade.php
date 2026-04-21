@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('header')
<h1 class="text-xl font-bold">Riwayat Peminjaman</h1>
@endsection

@section('content')
<table class="w-full table-auto border-collapse border border-gray-700 datatable">
    <thead>
        <tr class="bg-gray-800">
            <th class="border border-gray-600 px-4 py-2">Nama Alat</th>
            <th class="border border-gray-600 px-4 py-2">Jumlah</th>
            <th class="border border-gray-600 px-4 py-2">Tanggal Pinjam</th>
            <th class="border border-gray-600 px-4 py-2">Tanggal Kembali</th>
            <th class="border border-gray-600 px-4 py-2">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($riwayat as $item)
        <tr class="hover:bg-gray-800">
            <td class="border border-gray-600 px-4 py-2">{{ optional($item->alat)->nama_alat ?? '-' }}</td>
            <td class="border border-gray-600 px-4 py-2">{{ $item->jumlah }}</td>
            <td class="border border-gray-600 px-4 py-2">{{ $item->tanggal_pinjam }}</td>
            <td class="border border-gray-600 px-4 py-2">{{ $item->tanggal_kembali }}</td>
            <td class="border border-gray-600 px-4 py-2">{{ $item->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection