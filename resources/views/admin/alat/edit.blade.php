@extends('layouts.app')
@section('title','Edit Alat')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Alat</h1>

<form action="{{ route('admin.alat.update', $alat) }}" method="POST" class="bg-gray-800 p-4 rounded">
    @csrf
    @method('PUT')
    <div class="mb-2">
        <label class="block mb-1">Nama Alat</label>
        <input type="text" name="nama_alat" value="{{ $alat->nama_alat }}" class="w-full px-2 py-1 rounded text-black" required>
    </div>
    <div class="mb-2">
        <label class="block mb-1">Kategori</label>
        <select name="kategori_id" class="w-full px-2 py-1 rounded text-black" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}" @if($alat->kategori_id == $kategori->id) selected @endif>{{ $kategori->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-2">
        <label class="block mb-1">Stok</label>
        <input type="number" name="stok" value="{{ $alat->stok }}" class="w-full px-2 py-1 rounded text-black" required>
    </div>
    <div class="mb-2">
        <label class="block mb-1">Kondisi</label>
        <input type="text" name="kondisi" value="{{ $alat->kondisi }}" class="w-full px-2 py-1 rounded text-black" required>
    </div>
    <button type="submit" class="bg-red-700 px-4 py-2 rounded hover:bg-red-800">Update</button>
</form>
@endsection