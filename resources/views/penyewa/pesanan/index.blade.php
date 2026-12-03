@extends('layouts.app')
@section('title', 'Riwayat Pesanan Saya')
@section('content')
<h1 class="text-2xl font-bold mb-4">Pesanan Saya</h1>
<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-100">
            <tr>
                <th class="p-3">Kode Booking</th>
                <th class="p-3">Tanggal Sewa</th>
                <th class="p-3">Total Sewa</th>
                <th class="p-3">Status</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanan as $p)
                <tr class="border-t">
                    <td class="p-3 font-mono font-bold">{{ $p->kode_booking }}</td>
                    <td class="p-3">{{ $p->tanggal_mulai->format('d/m/Y') }} - {{ $p->tanggal_selesai->format('d/m/Y') }}</td>
                    <td class="p-3">Rp {{ number_format($p->total_biaya_sewa, 0, ',', '.') }}</td>
                    <td class="p-3"><span class="px-2 py-0.5 rounded bg-slate-200 text-xs font-semibold">{{ $p->status }}</span></td>
                    <td class="p-3"><a href="{{ route('penyewa.pesanan.show', $p) }}" class="text-indigo-600 hover:underline">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-6 text-center text-slate-500">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $pesanan->links() }}</div>
@endsection
