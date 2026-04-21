@extends('layouts.app')
@section('title','Data Alat')

@section('content')
<h1 class="text-2xl font-bold mb-4">Data Alat</h1>
<a href="{{ route('admin.alat.create') }}" class="bg-red-700 px-4 py-2 rounded hover:bg-red-800">Tambah Alat</a>

<table class="w-full mt-4 table-auto border-collapse border border-gray-700 datatable">
    <thead>
        <tr class="bg-red-800">
            <th class="border border-gray-600 px-2 py-1">Nama Alat</th>
            <th class="border border-gray-600 px-2 py-1">Kategori</th>
            <th class="border border-gray-600 px-2 py-1">Stok</th>
            <th class="border border-gray-600 px-2 py-1">Kondisi</th>
            <th class="border border-gray-600 px-2 py-1">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($alats as $alat)
        <tr class="hover:bg-gray-800">
            <td class="border border-gray-600 px-2 py-1">{{ $alat->nama_alat }}</td>
            <td class="border border-gray-600 px-2 py-1">{{ $alat->kategori->nama_kategori }}</td>
            <td class="border border-gray-600 px-2 py-1">{{ $alat->stok }}</td>
            <td class="border border-gray-600 px-2 py-1">{{ $alat->kondisi }}</td>
            <td class="border border-gray-600 px-2 py-1">
                <a href="{{ route('admin.alat.edit', $alat) }}" class="bg-blue-600 px-2 py-1 rounded hover:bg-blue-700">Edit</a>
                <form action="{{ route('admin.alat.destroy', $alat) }}" method="POST" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 px-2 py-1 rounded hover:bg-red-700">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection