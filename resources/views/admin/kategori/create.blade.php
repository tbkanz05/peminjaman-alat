@extends('layouts.app')
@section('title','Tambah Kategori')

@section('content')
<h1 class="text-2xl font-bold mb-4">Tambah Kategori</h1>

<form action="{{ route('admin.kategori.store') }}" method="POST" class="bg-gray-800 p-4 rounded">
    @csrf
    <div class="mb-2">
        <label class="block mb-1">Nama Kategori</label>
        <input type="text" name="nama_kategori" class="w-full px-2 py-1 rounded text-black" required>
    </div>
    <div class="mb-2">
        <label class="block mb-1">Deskripsi</label>
        <textarea name="deskripsi" class="w-full px-2 py-1 rounded text-black"></textarea>
    </div>
    <button type="submit" class="bg-red-700 px-4 py-2 rounded hover:bg-red-800">Simpan</button>
</form>
@endsection