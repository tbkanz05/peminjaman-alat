@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('header')
    Dashboard Petugas
@endsection

@section('content')

<div class="space-y-6">

    <!-- RINGKASAN HARI INI -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

        <div class="bg-gray-800 p-6 rounded-xl shadow">
            <p class="text-gray-400 text-sm">Peminjaman Hari Ini</p>
            <h2 class="text-3xl font-bold mt-2">{{ $todayCount }}</h2>
        </div>

        <div class="bg-gray-800 p-6 rounded-xl shadow">
            <p class="text-gray-400 text-sm">Disetujui Hari Ini</p>
            <h2 class="text-3xl font-bold text-green-400 mt-2">{{ $approvedToday }}</h2>
        </div>

        <div class="bg-gray-800 p-6 rounded-xl shadow">
            <p class="text-gray-400 text-sm">Pending</p>
            <h2 class="text-3xl font-bold text-yellow-400 mt-2">{{ $pendingCount }}</h2>
        </div>

        <div class="bg-gray-800 p-6 rounded-xl shadow">
            <p class="text-gray-400 text-sm">Dikembalikan Hari Ini</p>
            <h2 class="text-3xl font-bold text-blue-400 mt-2">{{ $returnedToday }}</h2>
        </div>

    </div>

    <!-- AKTIVITAS TERBARU -->
    <div class="bg-gray-800 p-6 rounded-xl shadow">
        <h2 class="text-xl font-semibold mb-4">Aktivitas Terbaru</h2>

        <div class="space-y-4">
            @foreach($latest as $item)
                <div class="flex justify-between items-center border-b border-gray-700 pb-3">
                    <div>
                        <p class="font-semibold">{{ $item->user?->name ?? '-' }}</p>
                        <p class="text-sm text-gray-400">
                            Meminjam {{ $item->alat?->nama_alat ?? '-' }}
                        </p>
                    </div>

                    @php
                        $status = strtolower($item->status ?? '');
                        $statusColor = match($status) {
                            'pending' => 'bg-yellow-500',
                            'disetujui' => 'bg-green-600',
                            default => 'bg-blue-600',
                        };
                    @endphp

                    <span class="px-3 py-1 rounded text-sm {{ $statusColor }}">
                        {{ ucfirst($status) }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- RINGKASAN CEPAT -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-gray-800 p-6 rounded-xl shadow">
            <p class="text-gray-400 text-sm">Total Alat</p>
            <h2 class="text-3xl font-bold mt-2">{{ $totalAlat }}</h2>
        </div>

        <div class="bg-gray-800 p-6 rounded-xl shadow">
            <p class="text-gray-400 text-sm">Total Peminjaman Aktif</p>
            <h2 class="text-3xl font-bold mt-2">{{ $activeLoans }}</h2>
        </div>

        <div class="bg-gray-800 p-6 rounded-xl shadow">
            <p class="text-gray-400 text-sm">Total Semua Peminjaman</p>
            <h2 class="text-3xl font-bold mt-2">{{ $totalLoans }}</h2>
        </div>

    </div>

</div>

@endsection