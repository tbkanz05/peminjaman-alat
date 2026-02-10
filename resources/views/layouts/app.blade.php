<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-white min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 shadow-lg flex flex-col">
        <div class="p-6 text-center font-bold text-xl border-b border-gray-700">
            Peminjaman Alat
        </div>
        <nav class="flex-1 mt-6">
            <a href="{{ route('dashboard') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors">Dashboard</a>
            <a href="{{ route('alat.index') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors">Daftar Alat</a>
            <a href="{{ route('kategori.index') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors">Kategori</a>
            <a href="{{ route('users.index') }}" class="block py-3 px-6 hover:bg-gray-700 transition-colors">User</a>
        </nav>

        <!-- Logout -->
        <form action="{{ route('logout') }}" method="POST" class="p-6 border-t border-gray-700">
            @csrf
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                Logout
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <header class="bg-gray-800 p-4 shadow flex items-center justify-between">
            @yield('header')
        </header>

        <main class="flex-1 container mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <!-- Notifikasi sukses -->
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

</body>
</html>