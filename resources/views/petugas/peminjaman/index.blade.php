@extends('layouts.app')
@section('title', 'Data Peminjaman')

@section('header')
    <h1 class="text-xl font-bold">Permintaan Peminjaman</h1>
@endsection

@section('content')

<table class="w-full table-auto border-collapse border border-gray-700 datatable">
    <thead>
        <tr class="bg-gray-800">
            <th class="border border-gray-600 px-4 py-2">No</th>
            <th class="border border-gray-600 px-4 py-2 text-left">Peminjam</th>
            <th class="border border-gray-600 px-4 py-2 text-left">Alat</th>
            <th class="border border-gray-600 px-4 py-2">Jumlah</th>
            <th class="border border-gray-600 px-4 py-2">Tanggal Pinjam</th>
            <th class="border border-gray-600 px-4 py-2">Tanggal Kembali</th>
            <th class="border border-gray-600 px-4 py-2">Denda</th>
            <th class="border border-gray-600 px-4 py-2">Status</th>
            <th class="border border-gray-600 px-4 py-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($peminjaman as $index => $pinjam)
            <tr class="hover:bg-gray-800">
                <td class="border border-gray-600 px-4 py-2 text-center">{{ $index + 1 }}</td>
                <td class="border border-gray-600 px-4 py-2">{{ $pinjam->user->name ?? '-' }}</td>
                <td class="border border-gray-600 px-4 py-2">{{ $pinjam->alat->nama_alat ?? '-' }}</td>
                <td class="border border-gray-600 px-4 py-2 text-center">{{ $pinjam->jumlah }}</td>
                <td class="border border-gray-600 px-4 py-2 text-center">
                    {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d-m-Y') }}
                </td>
                <td class="border border-gray-600 px-4 py-2 text-center">
                    {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d-m-Y') }}
                </td>
                <td class="border border-gray-600 px-4 py-2 text-center">
                    @if($pinjam->denda > 0)
                        <div>Rp {{ number_format($pinjam->denda, 0, ',', '.') }}</div>
                        @if($pinjam->status_denda === 'belum_bayar')
                            <span class="text-red-400 text-xs font-semibold">Belum Bayar</span>
                        @elseif($pinjam->status_denda === 'menunggu_konfirmasi')
                            <span class="text-yellow-400 text-xs font-semibold">Menunggu Konfirmasi</span>
                        @elseif($pinjam->status_denda === 'lunas')
                            <span class="text-green-400 text-xs font-semibold">Lunas</span>
                        @endif
                    @else
                        -
                    @endif
                </td>
                <td class="border border-gray-600 px-4 py-2 text-center">
                    @if($pinjam->status === 'Pending')
                        <span class="text-yellow-400 font-semibold">Pending</span>
                    @elseif($pinjam->status === 'Dipinjam')
                        <span class="text-green-400 font-semibold">Dipinjam</span>
                    @elseif($pinjam->status === 'Kembali')
                        <span class="text-blue-400 font-semibold">Kembali</span>
                    @elseif($pinjam->status === 'Terlambat')
                        <span class="text-red-400 font-semibold">Terlambat</span>
                    @else
                        {{ $pinjam->status }}
                    @endif
                </td>
                <td class="border border-gray-600 px-4 py-2 text-center">
                    @if($pinjam->status === 'Pending')
                        <div class="flex gap-2 justify-center">
                            <form action="{{ route('petugas.peminjaman.setujui', $pinjam->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded font-semibold text-sm">
                                    Approve
                                </button>
                            </form>
                            <form action="{{ route('petugas.peminjaman.tolak', $pinjam->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menolak peminjaman ini?')">
                                @csrf
                                <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded font-semibold text-sm">
                                    Decline
                                </button>
                            </form>
                        </div>
                    @elseif($pinjam->status === 'Dipinjam')
                        <button onclick="openModal('{{ $pinjam->id }}', '{{ $pinjam->user->name }}', '{{ $pinjam->alat->nama_alat }}', '{{ $pinjam->tanggal_kembali }}')"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded font-semibold text-sm">
                            Kembalikan
                        </button>
                    @elseif($pinjam->status_denda === 'menunggu_konfirmasi')
                        <div class="flex gap-2 justify-center">
                            <form action="{{ route('petugas.peminjaman.konfirmasiDenda', $pinjam->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded font-semibold text-sm">
                                    Konfirmasi Lunas
                                </button>
                            </form>
                            <form action="{{ route('petugas.peminjaman.tolakDenda', $pinjam->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded font-semibold text-sm">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Modal Kembalikan -->
<div id="modalKembalikan" class="fixed inset-0 bg-black bg-opacity-50 hidden flex justify-center items-center z-50">
    <div class="bg-gray-800 p-6 rounded shadow-lg w-96">
        <h2 class="text-xl font-bold mb-4 text-white">Pengembalian Alat</h2>
        <form id="formKembalikan" method="POST">
            @csrf
            <div class="mb-4">
                <p class="text-gray-300">Peminjam: <span id="modalPeminjam" class="font-bold"></span></p>
                <p class="text-gray-300">Alat: <span id="modalAlat" class="font-bold"></span></p>
                <p class="text-gray-300">Tgl Kembali Seharusnya: <span id="modalTglKembali" class="font-bold text-red-400"></span></p>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Tanggal Pengembalian</label>
                <input type="date" name="tanggal_pengembalian" id="inputTglPengembalian" 
                    value="{{ date('Y-m-d') }}"
                    class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-white" required
                    onchange="hitungDenda()">
            </div>

            <div class="mb-4">
                <label class="block text-gray-300 mb-2">Denda (Rp)</label>
                <input type="number" name="denda" id="inputDenda" value="0"
                    class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-white">
                <small class="text-gray-400">Otomatis dihitung (Rp 1000/hari) jika terlambat.</small>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">Batal</button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentTglKembali = '';

    function openModal(id, peminjam, alat, tglKembali) {
        document.getElementById('modalKembalikan').classList.remove('hidden');
        document.getElementById('formKembalikan').action = "/petugas/peminjaman/kembalikan/" + id;
        
        document.getElementById('modalPeminjam').innerText = peminjam;
        document.getElementById('modalAlat').innerText = alat;
        document.getElementById('modalTglKembali').innerText = tglKembali;
        
        currentTglKembali = tglKembali;
        hitungDenda();
    }

    function closeModal() {
        document.getElementById('modalKembalikan').classList.add('hidden');
    }

    function hitungDenda() {
        const tglPengembalian = new Date(document.getElementById('inputTglPengembalian').value);
        const tglKembali = new Date(currentTglKembali);
        const inputDenda = document.getElementById('inputDenda');

        if (tglPengembalian > tglKembali) {
            const diffTime = Math.abs(tglPengembalian - tglKembali);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
            inputDenda.value = diffDays * 1000; // 1000 per hari
        } else {
            inputDenda.value = 0;
        }
    }
</script>
@endsection