@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-4">Login Sistem Rental Kamera</h1>
    <form method="POST" action="{{ route('login') }}" class="space-y-3">
        @csrf
        <div><label class="block text-sm font-medium">Email</label><input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2"></div>
        <div><label class="block text-sm font-medium">Password</label><input type="password" name="password" required class="w-full border rounded px-3 py-2"></div>
        <div class="flex justify-between items-center text-sm">
            <label><input type="checkbox" name="remember"> Ingat saya</label>
            <a href="{{ route('password.request') }}" class="text-indigo-600 hover:underline">Lupa password?</a>
        </div>
        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded font-semibold hover:bg-indigo-700">Masuk</button>
    </form>
    @if($ssoAktif ?? false)
        <div class="mt-4 pt-4 border-t text-center">
            <a href="#" class="inline-block w-full border py-2 rounded text-sm font-medium hover:bg-slate-50">Masuk dengan Google (SSO)</a>
        </div>
    @endif
</div>
@endsection
