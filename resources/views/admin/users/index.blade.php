{{-- resources/views/admin/users/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar User')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Daftar User</h1>

    <a href="{{ route('admin.users.create') }}" class="bg-red-700 px-4 py-2 rounded hover:bg-red-800">Tambah User</a>

    <table class="w-full mt-4 table-auto border-collapse border border-gray-700 datatable">
        <thead>
            <tr class="bg-red-800">
                <th class="border border-gray-600 px-2 py-1">Nama</th>
                <th class="border border-gray-600 px-2 py-1">Email</th>
                <th class="border border-gray-600 px-2 py-1">Role</th>
                <th class="border border-gray-600 px-2 py-1">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr class="hover:bg-gray-800">
                    <td class="border border-gray-600 px-2 py-1">{{ $user->name }}</td>
                    <td class="border border-gray-600 px-2 py-1">{{ $user->email }}</td>
                    <td class="border border-gray-600 px-2 py-1">{{ $user->role }}</td>
                    <td class="border border-gray-600 px-2 py-1">
                        <a href="{{ route('admin.users.edit', $user) }}"
                            class="bg-blue-600 px-2 py-1 rounded hover:bg-blue-700">Edit</a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 px-2 py-1 rounded hover:bg-red-700">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection