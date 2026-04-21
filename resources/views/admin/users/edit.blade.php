{{-- resources/views/admin/users/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit User</h1>

<form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-4 bg-gray-800 p-4 rounded">
    @csrf
    @method('PUT')

    <div>
        <label class="block mb-1">Nama</label>
        <input type="text" name="name" class="w-full p-2 rounded text-black" value="{{ old('name', $user->name) }}">
        @error('name') <p class="text-red-500">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Email</label>
        <input type="email" name="email" class="w-full p-2 rounded text-black" value="{{ old('email', $user->email) }}">
        @error('email') <p class="text-red-500">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Password (kosongkan jika tidak ingin diubah)</label>
        <input type="password" name="password" class="w-full p-2 rounded text-black">
        @error('password') <p class="text-red-500">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block mb-1">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="w-full p-2 rounded text-black">
    </div>

    <div>
        <label class="block mb-1">Role</label>
        <select name="role" class="w-full p-2 rounded text-black">
            <option value="admin" {{ old('role', $user->role)=='admin'?'selected':'' }}>Admin</option>
            <option value="petugas" {{ old('role', $user->role)=='petugas'?'selected':'' }}>Petugas</option>
            <option value="peminjam" {{ old('role', $user->role)=='peminjam'?'selected':'' }}>Peminjam</option>
        </select>
        @error('role') <p class="text-red-500">{{ $message }}</p> @enderror
    </div>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection