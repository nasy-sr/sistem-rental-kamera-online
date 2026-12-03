@extends('layouts.app')
@section('title', 'Dashboard Penyewa')
@section('content')
<div class="bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-2">Dashboard Penyewa</h1>
    <p class="text-slate-600">Selamat datang, {{ auth()->user()->nama }}. Pesanan aktif, riwayat sewa, dan rincian denda akan tampil di sini.</p>
</div>
@endsection
