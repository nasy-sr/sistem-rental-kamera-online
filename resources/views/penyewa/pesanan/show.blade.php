@extends('layouts.app')
@section('title', 'Detail Pesanan ' . $pesanan->kode_booking)
@section('content')
<div class="bg-white p-6 rounded-lg shadow space-y-4">
    <div class="flex justify-between items-start border-b pb-4">
        <div>
            <h1 class="text-2xl font-bold font-mono">{{ $pesanan->kode_booking }}</h1>
            <p class="text-sm text-slate-600">Jadwal Ambil: {{ $pesanan->jadwal_ambil->format('d M Y H:i') }} | Kembali: {{ $pesanan->jadwal_kembali->format('d M Y H:i') }}</p>
        </div>
        <span class="px-3 py-1 rounded bg-indigo-100 text-indigo-800 font-semibold text-sm">{{ $pesanan->status }}</span>
    </div>

    @if($pesanan->status === 'menunggu_pembayaran' && $pesanan->hold_berakhir_pada)
        <div class="p-3 rounded bg-amber-50 border border-amber-300 text-amber-900 text-sm">
            Batas waktu pembayaran (Hold): <strong>{{ $pesanan->hold_berakhir_pada->format('d M Y H:i') }}</strong>
        </div>
    @endif

    <table class="w-full text-sm text-left border">
        <thead class="bg-slate-50">
            <tr><th class="p-2">Alat</th><th class="p-2">Jumlah</th><th class="p-2">Subtotal Sewa</th><th class="p-2">Deposit</th></tr>
        </thead>
        <tbody>
            @foreach($pesanan->items as $item)
                <tr class="border-t">
                    <td class="p-2 font-medium">{{ $item->produk->nama }}</td>
                    <td class="p-2">{{ $item->jumlah }} unit</td>
                    <td class="p-2">Rp {{ number_format($item->subtotal_sewa, 0, ',', '.') }}</td>
                    <td class="p-2">Rp {{ number_format($item->subtotal_deposit, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="flex justify-between items-center pt-2">
        <div>
            <div class="font-bold">Total Sewa: Rp {{ number_format($pesanan->total_biaya_sewa, 0, ',', '.') }}</div>
            <div class="text-sm text-slate-600">Total Deposit (di toko): Rp {{ number_format($pesanan->total_deposit, 0, ',', '.') }}</div>
        </div>
        @if(in_array($pesanan->status, ['menunggu_pembayaran', 'dibayar']))
            <form method="POST" action="{{ route('penyewa.pesanan.batal', $pesanan) }}">
                @csrf
                <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm">Batalkan Pesanan</button>
            </form>
        @endif
    </div>
</div>
@endsection
