@extends('layouts.app')

@section('title', 'Daftar Alat')

@section('header')
<h1 class="text-xl font-bold">Daftar Alat</h1>
@endsection

@section('content')
<div class="mb-6">
    <a href="{{ route('peminjam.riwayat.index') }}"
       class="bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded ml-2">
       Lihat Riwayat
    </a>
</div>

<table class="w-full table-auto border-collapse border border-gray-700 datatable">
    <thead>
        <tr class="bg-gray-800">
            <th class="border border-gray-600 px-4 py-2 text-left">Alat</th>
            <th class="border border-gray-600 px-4 py-2">Tanggal Pinjam</th>
            <th class="border border-gray-600 px-4 py-2">Tanggal Kembali</th>
            <th class="border border-gray-600 px-4 py-2">Status</th>
            <th class="border border-gray-600 px-4 py-2">Denda</th>
            <th class="border border-gray-600 px-4 py-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($riwayat as $item)
            <tr class="hover:bg-gray-800" id="row-{{ $item->id }}">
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
                <td class="border border-gray-600 px-4 py-2 text-center">
                    @if($item->denda > 0)
                        <div>Rp {{ number_format($item->denda, 0, ',', '.') }}</div>
                        @if($item->status_denda === 'belum_bayar')
                            <span class="text-red-400 text-xs font-semibold">Belum Bayar</span>
                        @elseif($item->status_denda === 'menunggu_konfirmasi')
                            <span class="text-yellow-400 text-xs font-semibold">Menunggu Konfirmasi</span>
                        @elseif($item->status_denda === 'lunas')
                            <span class="text-green-400 text-xs font-semibold">Lunas</span>
                        @endif
                    @else
                        -
                    @endif
                </td>
                <td class="border border-gray-600 px-4 py-2 text-center">
                    @if($item->status === 'Pending')
                        <button class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded font-semibold batalkan-btn"
                                data-id="{{ $item->id }}">
                            Batalkan
                        </button>
                    @elseif($item->denda > 0 && $item->status_denda === 'belum_bayar')
                        <form action="{{ route('peminjam.alat.bayarDenda', $item->id) }}" method="POST"
                              onsubmit="return confirm('Yakin sudah membayar denda?')">
                            @csrf
                            <button type="submit"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded font-semibold text-sm">
                                Bayar Denda
                            </button>
                        </form>
                    @elseif($item->status_denda === 'menunggu_konfirmasi')
                        <span class="text-yellow-400 text-xs font-semibold">Menunggu Konfirmasi</span>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.batalkan-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            if (!confirm('Yakin ingin batalkan peminjaman?')) return;

            const id = this.dataset.id;
            fetch('/peminjam/alat/batalkan/' + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const row = document.getElementById('row-' + id);
                    if (row) row.remove();
                    alert('Peminjaman berhasil dibatalkan');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Terjadi kesalahan');
            });
        });
    });
});
</script>
@endsection