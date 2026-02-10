@extends('layouts.app')
@section('title','Register')

@section('content')
<div class="max-w-md mx-auto bg-gray-800 p-6 rounded shadow">
    <h1 class="text-2xl font-bold text-red-700 mb-4">Register</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-2">
            <label class="block mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full px-2 py-1 rounded text-black" required autofocus>
        </div>
        <div class="mb-2">
            <label class="block mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full px-2 py-1 rounded text-black" required>
        </div>
        <div class="mb-2">
            <label class="block mb-1">Password</label>
            <input type="password" name="password" class="w-full px-2 py-1 rounded text-black" required>
        </div>
        <div class="mb-2">
            <label class="block mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full px-2 py-1 rounded text-black" required>
        </div>
        <div class="mb-2">
            <label class="block mb-1">Role</label>
            <select name="role" class="w-full px-2 py-1 rounded text-black" required>
                <option value="peminjam">Peminjam</option>
                <option value="petugas">Petugas</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button type="submit" class="bg-red-700 px-4 py-2 rounded hover:bg-red-800 w-full">Register</button>
    </form>
    <p class="mt-4 text-center text-gray-400">Sudah punya akun? <a href="{{ route('login') }}" class="text-red-500 hover:underline">Login</a></p>
</div>
@endsection