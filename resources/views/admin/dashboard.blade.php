@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-2">Dashboard Admin</h1>
    <p class="text-slate-600">Selamat datang, {{ auth()->user()->nama }}. Ringkasan operasional toko akan hadir di fase berikutnya.</p>
</div>
@endsection
