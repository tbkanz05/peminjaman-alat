@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('header')
    <h1 class="text-xl font-bold">Dashboard Admin</h1>
@endsection

@section('content')

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

        <div class="bg-blue-700 p-4 rounded shadow">
            <h2 class="text-white font-bold">Total Alat</h2>
            <p class="text-2xl">{{ $totalAlat }}</p>
        </div>

        <div class="bg-yellow-600 p-4 rounded shadow">
            <h2 class="text-white font-bold">Sedang Dipinjam</h2>
            <p class="text-2xl">{{ $dipinjam }}</p>
        </div>

        <div class="bg-red-600 p-4 rounded shadow">
            <h2 class="text-white font-bold">Terlambat</h2>
            <p class="text-2xl">{{ $terlambat }}</p>
        </div>

        <div class="bg-green-600 p-4 rounded shadow">
            <h2 class="text-white font-bold">Total User</h2>
            <p class="text-2xl">{{ $totalUser }}</p>
        </div>

    </div>

    <h2 class="text-2xl font-bold mt-8 mb-4">5 Peminjaman Terbaru</h2>

    <table class="w-full table-auto border-collapse border border-gray-700 datatable">
        <thead>
            <tr class="bg-gray-800">
                <th class="border border-gray-600 px-2 py-1">User</th>
                <th class="border border-gray-600 px-2 py-1">Alat</th>
                <th class="border border-gray-600 px-2 py-1">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recent as $item)
                <tr class="hover:bg-gray-800">
                    <td class="border border-gray-600 px-2 py-1">
                        {{ optional($item->user)->name ?? '-' }}
                    </td>
                    <td class="border border-gray-600 px-2 py-1">
                        {{ optional($item->alat)->nama_alat ?? '-' }}
                    </td>
                    <td class="border border-gray-600 px-2 py-1">
                        {{ $item->status }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection