<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan</title>
    <style>
        @page {
            size: auto;
            margin: 0mm;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12px;
            color: #000;
            margin: 3cm;
            background-color: #fff;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            position: relative;
        }
        .logo-placeholder {
            position: absolute;
            left: 10px;
            top: 5px;
            width: 70px;
            height: 70px;
            /* Placeholder for an actual logo image */
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 10px;
            text-align: center;
        }
        .header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            font-size: 13px;
        }
        .title {
            text-align: center;
            margin: 30px 0;
            text-transform: uppercase;
            font-weight: bold;
            font-size: 16px;
            text-decoration: underline;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            vertical-align: middle;
        }
        th {
            background-color: #f0f0f0; /* Simple gray for header */
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
        }
        .text-center {
            text-align: center;
        }
        .signature-section {
            margin-top: 50px;
            float: right;
            text-align: center;
            width: 250px;
        }
        .signature-section p {
            margin: 5px 0;
        }
        .signature-line {
            margin-top: 70px;
            border-bottom: 1px solid #000;
            display: inline-block;
            width: 100%;
        }
        .no-print {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.9);
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .btn {
            background-color: #007bff;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin-left: 5px;
        }
        .btn-back {
            background-color: #6c757d;
        }
        .btn:hover {
            opacity: 0.9;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0; /* Reset margins for print */
                padding: 0;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print">
        <button onclick="window.history.back()" class="btn btn-back">Kembali</button>
        <button onclick="window.print()" class="btn">Cetak Laporan</button>
    </div>
    
    <!-- Kop Surat -->
    <div class="header">
        <!-- Optional: Uncomment below strictly if you have a logo image -->
        <!-- <img src="{{ asset('img/logo.png') }}" class="logo-placeholder" alt="Logo"> -->
        
        <h2>SMK 1 Ciomas Kabupaten Bogor</h2>
        <p style="font-size: 14px; font-weight: bold;">Teknik Komputer dan Jaringan</p>
        <p>Jl. Raya Laladon, Kel. Laladon, Kec. Ciomas, Kab. Bogor - Jawa Barat</p>
        <p>Telp: (0251) 863xxxx | Email: info@smkn1ciomas.sch.id</p>
    </div>


        <div class="title">
            Laporan Data Peminjaman Alat
        </div>

        <p style="margin-bottom: 15px;">
            <strong>Tanggal Cetak:</strong> {{ date('d F Y') }} <br>
            <strong>Periode:</strong> Semua Data
        </p>

        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Nama Peminjam</th>
                    <th width="15%">Nama Alat</th>
                    <th width="10%">Jumlah</th>
                    <th width="15%">Tgl. Pinjam</th>
                    <th width="15%">Tgl. Kembali</th>
                    <th width="15%">Denda</th>
                    <th width="10%">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td>{{ $item->alat->nama_alat ?? '-' }}</td>
                        <td class="text-center">{{ $item->jumlah }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}</td>
                        <td class="text-center">Rp {{ number_format($item->denda ?? 0, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <span style="font-weight: bold; color: {{ $item->status == 'Dipinjam' ? '#000' : '#000' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center" style="padding: 20px;">Tidak ada data peminjaman</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="signature-section">
        <p>Bogor, {{ date('d F Y') }}</p>
        <p>Mengetahui,</p>
        <p>Petugas Peminjaman</p>
        
        <div class="signature-line"></div>
        <p style="font-weight: bold; margin-top: 5px;">{{ Auth::user()->name }}</p>
    </div>

</body>
</html>
