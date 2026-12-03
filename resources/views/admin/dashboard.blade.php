@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Dashboard Operasional Admin</h1>
    <a href="{{ route('admin.laporan.csv') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded text-sm font-semibold">
        Export Laporan CSV
    </a>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-4 rounded-lg shadow border">
        <div class="text-xs text-slate-500">Total Penyewa</div>
        <div class="text-2xl font-bold">{{ $metrik['total_pengguna'] }}</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow border">
        <div class="text-xs text-slate-500">Unit Tersedia / Disewa</div>
        <div class="text-2xl font-bold">{{ $metrik['unit_tersedia'] }} / {{ $metrik['unit_disewa'] }}</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow border">
        <div class="text-xs text-slate-500">Pendapatan Sewa</div>
        <div class="text-xl font-bold text-indigo-700">Rp {{ number_format($metrik['pendapatan_sewa'], 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow border">
        <div class="text-xs text-slate-500">Total Denda</div>
        <div class="text-xl font-bold text-amber-700">Rp {{ number_format($metrik['total_denda'], 0, ',', '.') }}</div>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-4">
    <h2 class="font-bold mb-3">5 Pesanan Terbaru</h2>
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-100">
            <tr><th class="p-2">Kode</th><th class="p-2">Penyewa</th><th class="p-2">Status</th><th class="p-2">Total</th></tr>
        </thead>
        <tbody>
            @forelse($pesananTerbaru as $p)
                <tr class="border-t">
                    <td class="p-2 font-mono"><a href="{{ route('admin.transaksi.show', $p) }}" class="text-indigo-600 underline">{{ $p->kode_booking }}</a></td>
                    <td class="p-2">{{ $p->pengguna->nama }}</td>
                    <td class="p-2">{{ $p->status }}</td>
                    <td class="p-2">Rp {{ number_format($p->total_biaya_sewa, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-4 text-center text-slate-500">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
