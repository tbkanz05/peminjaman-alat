@extends('layouts.app')
@section('title','Ajukan Alat')

@section('content')
<div class="bg-gray-900 min-h-screen p-6 text-gray-100">
    <h1 class="text-2xl font-bold mb-6">Form Ajukan Alat</h1>

    @if ($errors->any())
        <div class="bg-red-600 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('peminjam.alat.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Pilih Alat -->
        <div>
            <label class="block font-semibold mb-1">Pilih Alat</label>
            <select name="alat_id" id="alat-select" class="w-full p-2 rounded border border-gray-700 bg-gray-800 text-gray-100" required>
                <option value="">-- Pilih Alat --</option>
                @foreach($alat as $a)
                    <option value="{{ $a->id }}"
                            data-kategori="{{ $a->kategori->nama_kategori }}"
                            data-stok="{{ $a->stok }}">
                        {{ $a->nama_alat }} (Stok: {{ $a->stok }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Kategori -->
        <div>
            <label class="block font-semibold mb-1">Kategori</label>
            <input type="text" id="kategori" class="w-full p-2 rounded border border-gray-700 bg-gray-800 text-gray-100" disabled>
        </div>

        <!-- Jumlah -->
        <div>
            <label class="block font-semibold mb-1">Jumlah</label>
            <input type="number" name="jumlah" id="jumlah" min="1" class="w-full p-2 rounded border border-gray-700 bg-gray-800 text-gray-100" required>
            <small id="max-stok" class="text-gray-400"></small>
        </div>

        <!-- Tanggal Pinjam -->
        <div>
            <label class="block font-semibold mb-1">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" class="w-full p-2 rounded border border-gray-700 bg-gray-800 text-gray-100" required>
        </div>

        <!-- Tanggal Kembali -->
        <div>
            <label class="block font-semibold mb-1">Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" class="w-full p-2 rounded border border-gray-700 bg-gray-800 text-gray-100" required>
        </div>

        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded font-semibold">
            Ajukan
        </button>
    </form>
</div>

<style>
/* Hilangkan spinner panah di input number */
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {-webkit-appearance:none;margin:0;}
input[type=number]{-moz-appearance:textfield;}
</style>

<script>
const alatSelect = document.getElementById('alat-select');
const kategoriInput = document.getElementById('kategori');
const jumlahInput = document.getElementById('jumlah');
const maxStokLabel = document.getElementById('max-stok');

alatSelect.addEventListener('change', function() {
    const selected = alatSelect.options[alatSelect.selectedIndex];
    const kategori = selected.dataset.kategori || '';
    const stok = selected.dataset.stok || '';

    kategoriInput.value = kategori;
    jumlahInput.max = stok;
    maxStokLabel.textContent = stok ? `Maksimal ${stok}` : '';
});
</script>
@endsection