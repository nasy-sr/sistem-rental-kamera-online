@extends('layouts.app')
@section('title', 'Pendaftaran Anggota')
@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-4">Pendaftaran Anggota</h1>
    <form method="POST" action="{{ route('register') }}" class="space-y-3">
        @csrf
        <div><label class="block text-sm font-medium">Nama Lengkap</label><input type="text" name="nama" value="{{ old('nama') }}" required class="w-full border rounded px-3 py-2"></div>
        <div><label class="block text-sm font-medium">Email (Username)</label><input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2"></div>
        <div><label class="block text-sm font-medium">No. HP</label><input type="text" name="no_hp" value="{{ old('no_hp') }}" required class="w-full border rounded px-3 py-2"></div>
        <div><label class="block text-sm font-medium">Alamat</label><textarea name="alamat" required class="w-full border rounded px-3 py-2">{{ old('alamat') }}</textarea></div>
        <div><label class="block text-sm font-medium">Password (min. 6 karakter, huruf & angka)</label><input type="password" name="password" required class="w-full border rounded px-3 py-2"></div>
        <div><label class="block text-sm font-medium">Konfirmasi Password</label><input type="password" name="password_confirmation" required class="w-full border rounded px-3 py-2"></div>
        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded font-semibold hover:bg-indigo-700">Daftar</button>
    </form>
</div>
@endsection
