{{-- resources/views/admin/kategori/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Kategori')

@section('content')
<h1 class="text-2xl font-bold mb-4">Daftar Kategori</h1>

<a href="{{ route('admin.kategori.create') }}" class="bg-red-700 px-4 py-2 rounded hover:bg-red-800">Tambah Kategori</a>

<table class="w-full mt-4 table-auto border-collapse border border-gray-700 datatable">
    <thead>
        <tr class="bg-red-800">
            <th class="border border-gray-600 px-2 py-1">Nama Kategori</th>
            <th class="border border-gray-600 px-2 py-1">Deskripsi</th> <!-- Tambahan -->
            <th class="border border-gray-600 px-2 py-1">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kategoris as $kategori)
        <tr class="hover:bg-gray-800">
            <td class="border border-gray-600 px-2 py-1">{{ $kategori->nama_kategori }}</td>
            <td class="border border-gray-600 px-2 py-1">{{ $kategori->deskripsi ?? '-' }}</td> <!-- Tambahan -->
            <td class="border border-gray-600 px-2 py-1">
                <a href="{{ route('admin.kategori.edit', $kategori) }}" class="bg-blue-600 px-2 py-1 rounded hover:bg-blue-700">Edit</a>
                <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" class="inline-block">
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