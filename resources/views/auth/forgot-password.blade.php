@extends('layouts.app')
@section('title', 'Lupa Password')
@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-4">Reset Password</h1>
    <form method="POST" action="{{ route('password.email') }}" class="space-y-3">
        @csrf
        <div><label class="block text-sm font-medium">Email Terdaftar</label><input type="email" name="email" required class="w-full border rounded px-3 py-2"></div>
        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded font-semibold">Kirim Tautan Reset</button>
    </form>
</div>
@endsection
