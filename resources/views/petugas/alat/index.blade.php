@extends('layouts.app')

@section('title', 'Daftar Alat Petugas')

@section('header')
<h1 class="text-xl font-bold">Daftar Alat</h1>
@endsection

@section('content')

<table class="w-full table-auto border-collapse border border-gray-700 datatable">
    <thead>
        <tr class="bg-gray-800">
            <th class="border border-gray-600 px-4 py-2">Nama Alat</th>
            <th class="border border-gray-600 px-4 py-2">Kategori</th>
            <th class="border border-gray-600 px-4 py-2">Stok</th>
            <th class="border border-gray-600 px-4 py-2">Kondisi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($alats as $alat)
        <tr class="hover:bg-gray-800">
            <td class="border border-gray-600 px-4 py-2">{{ $alat->nama_alat }}</td>
            <td class="border border-gray-600 px-4 py-2">{{ optional($alat->kategori)->nama_kategori ?? '-' }}</td>
            <td class="border border-gray-600 px-4 py-2">{{ $alat->stok }}</td>
            <td class="border border-gray-600 px-4 py-2">{{ $alat->kondisi }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection