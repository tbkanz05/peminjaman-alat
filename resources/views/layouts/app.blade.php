<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <style>
        /* DataTables Dark Theme */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: #d1d5db !important;
            margin-bottom: 10px;
        }
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background-color: #374151 !important;
            color: #fff !important;
            border: 1px solid #4b5563 !important;
            border-radius: 6px !important;
            padding: 4px 10px !important;
            outline: none !important;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 2px rgba(59,130,246,0.3) !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #d1d5db !important;
            background: transparent !important;
            border: 1px solid #4b5563 !important;
            border-radius: 4px !important;
            margin: 0 2px !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #374151 !important;
            color: #fff !important;
            border-color: #3b82f6 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #3b82f6 !important;
            color: #fff !important;
            border-color: #3b82f6 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            color: #6b7280 !important;
            cursor: default !important;
        }
        table.dataTable thead th {
            border-bottom-color: #4b5563 !important;
        }
        table.dataTable.no-footer {
            border-bottom-color: #4b5563 !important;
        }
        table.dataTable tbody tr {
            background-color: transparent !important;
        }
        table.dataTable tbody tr:hover {
            background-color: rgba(55, 65, 81, 0.5) !important;
        }
        table.dataTable tbody tr.odd {
            background-color: rgba(31, 41, 55, 0.3) !important;
        }
        table.dataTable tbody tr.even {
            background-color: transparent !important;
        }
        .dataTables_wrapper .dataTables_length {
            margin-bottom: 15px;
        }
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 15px;
        }
        .dataTables_empty {
            color: #9ca3af !important;
            text-align: center !important;
            padding: 20px !important;
        }
        table.dataTable thead .sorting:after,
        table.dataTable thead .sorting_asc:after,
        table.dataTable thead .sorting_desc:after {
            opacity: 0.5 !important;
        }
    </style>
</head>

<body class="bg-gray-900 text-white min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 shadow-lg flex flex-col min-h-screen overflow-y-auto">
        <!-- Header Sidebar -->
        <div class="p-6 text-center font-bold text-xl border-b border-gray-700">
            Peminjaman Alat
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 mt-6 space-y-2 flex flex-col">

            @php
                $role = strtolower(auth()->user()->role);
            @endphp

            {{-- ADMIN MENU --}}
            @if($role === 'admin')
                <a href="{{ route('dashboard') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors {{ request()->routeIs('dashboard') ? 'bg-gray-700' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.alat.index') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors {{ request()->routeIs('admin.alat.*') ? 'bg-gray-700' : '' }}">
                    Daftar Alat
                </a>
                <a href="{{ route('admin.kategori.index') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors {{ request()->routeIs('admin.kategori.*') ? 'bg-gray-700' : '' }}">
                    Kategori
                </a>
                <a href="{{ route('admin.users.index') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-gray-700' : '' }}">
                    User
                </a>
            @endif

            {{-- PETUGAS MENU --}}
            @if($role === 'petugas')
                <a href="{{ route('petugas.dashboard') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors {{ request()->routeIs('petugas.dashboard') ? 'bg-gray-700' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('petugas.alat.index') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors {{ request()->routeIs('petugas.alat.*') ? 'bg-gray-700' : '' }}">
                    Daftar Alat
                </a>
                <a href="{{ route('petugas.peminjaman.index') }}"
                    class="block py-3 px-6 hover:bg-gray-700 transition-colors {{ request()->routeIs('petugas.peminjaman.*') ? 'bg-gray-700' : '' }}">
                    Permintaan Peminjaman
                </a>
                <a href="{{ route('petugas.laporan.index') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors {{ request()->routeIs('petugas.laporan.*') ? 'bg-gray-700' : '' }}">
                    Laporan
                </a>
            @endif

            {{-- PEMINJAM MENU --}}
            @if($role === 'peminjam')
                <a href="{{ route('peminjam.dashboard') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors {{ request()->routeIs('peminjam.dashboard') ? 'bg-gray-700' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('peminjam.alat.index') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors {{ request()->routeIs('peminjam.alat.*') ? 'bg-gray-700' : '' }}">
                    Daftar Alat
                </a>
                <a href="{{ route('peminjam.riwayat.index') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors {{ request()->routeIs('peminjam.riwayat.*') ? 'bg-gray-700' : '' }}">
                    Peminjaman Saya
                </a>
            @endif

            {{-- Logout di Bawah --}}
            <form action="{{ route('logout') }}" method="POST" class="mt-auto p-6 border-t border-gray-700">
                @csrf
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                    Logout
                </button>
            </form>

        </nav>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <header class="bg-gray-800 p-4 shadow flex items-center justify-between">
            @yield('header')
        </header>

        <main class="flex-1 container mx-auto py-6 px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-3 bg-green-600 text-white rounded">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-gray-800 text-white p-4 text-center">
            &copy; {{ date('Y') }} Peminjaman Alat
        </footer>
    </div>

    @yield('scripts')
    <script>
        $(document).ready(function() {
            $('.datatable').each(function() {
                if (!$.fn.DataTable.isDataTable(this)) {
                    $(this).DataTable({
                        "language": {
                            "search": "Cari:",
                            "lengthMenu": "Tampilkan _MENU_ data",
                            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                            "infoEmpty": "Tidak ada data",
                            "infoFiltered": "(disaring dari _MAX_ total data)",
                            "zeroRecords": "Data tidak ditemukan",
                            "emptyTable": "Tidak ada data tersedia",
                            "paginate": {
                                "first": "Awal",
                                "last": "Akhir",
                                "next": "&#8250;",
                                "previous": "&#8249;"
                            }
                        },
                        "pageLength": 10,
                        "ordering": true,
                        "responsive": true
                    });
                }
            });
        });
    </script>
</body>

</html>