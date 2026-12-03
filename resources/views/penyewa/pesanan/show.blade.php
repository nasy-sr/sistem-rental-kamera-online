@extends('layouts.app')
@section('title', 'Detail Pesanan ' . $pesanan->kode_booking)
@section('content')
<div class="bg-white p-6 rounded-lg shadow space-y-5">
    <div class="flex justify-between items-start border-b pb-4">
        <div>
            <h1 class="text-2xl font-bold font-mono">{{ $pesanan->kode_booking }}</h1>
            <p class="text-sm text-slate-600">Jadwal Ambil: {{ $pesanan->jadwal_ambil->format('d M Y H:i') }} \vert{} Kembali: {{$pesanan->jadwal_kembali->format('d M Y H:i') }}</p>
        </div>
        <span class="px-3 py-1 rounded bg-indigo-100 text-indigo-800 font-semibold text-sm">{{ $pesanan->status }}</span>
    </div>

    @if($pesanan->status === 'menunggu_pembayaran')
        <div class="p-4 rounded bg-amber-50 border border-amber-300 space-y-3">
            <div class="text-sm text-amber-900">
                Batas waktu pembayaran (Hold): <strong>{{ $pesanan->hold_berakhir_pada?->format('d M Y H:i') }}</strong>
            </div>

            @if(! $pesanan->pembayaran)
                <form method="POST" action="{{ route('penyewa.pembayaran.buat', $pesanan) }}" class="flex flex-wrap gap-2 items-center">
                    @csrf
                    <select name="metode" class="border rounded px-3 py-1.5 text-sm bg-white">
                        <option value="VA_BCA">Virtual Account BCA</option>
                        <option value="VA_BRI">Virtual Account BRI</option>
                        <option value="QRIS">QRIS</option>
                        <option value="TRANSFER_MANUAL">Transfer Bank</option>
                    </select>
                    <button class="bg-indigo-600 text-white px-4 py-1.5 rounded text-sm font-semibold">Buat Kode Bayar</button>
                </form>
            @else
                <div class="bg-white p-3 rounded border text-sm flex flex-wrap justify-between items-center gap-3">
                    <div>
                        <div>Metode: <strong>{{ $pesanan->pembayaran->metode }}</strong> | Kode: <strong class="font-mono">{{ $pesanan->pembayaran->kode_bayar }}</strong></div>
                        <div>Nominal: <strong>Rp {{ number_format($pesanan->pembayaran->nominal, 0, ',', '.') }}</strong></div>
                    </div>
                    <form method="POST" action="{{ route('penyewa.pembayaran.simulasi', $pesanan->pembayaran) }}">
                        @csrf
                        <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded font-semibold text-sm">
                            Simulasikan Bayar Sukses
                        </button>
                    </form>
                </div>
            @endif
        </div>
    @endif

    <table class="w-full text-sm text-left border">
        <thead class="bg-slate-50">
            <tr><th class="p-2">Alat</th><th class="p-2">Jumlah</th><th class="p-2">Subtotal Sewa</th><th class="p-2">Deposit</th></tr>
        </thead>
        <tbody>
            @foreach($pesanan->items as$item)
                <tr class="border-t">
                    <td class="p-2 font-medium">{{ $item->produk->nama }}</td>
                    <td class="p-2">{{ $item->jumlah }} unit</td>
                    <td class="p-2">Rp {{ number_format($item->subtotal_sewa, 0, ',', '.') }}</td>
                    <td class="p-2">Rp {{ number_format($item->subtotal_deposit, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($pesanan->jaminan)
        <div class="p-4 rounded bg-slate-50 border text-sm">
            <h3 class="font-bold mb-1">Data Jaminan & Deposit (Di Toko)</h3>
            <p>Jenis: <strong>{{ $pesanan->jaminan->jenis }}</strong> ({{$pesanan->jaminan->detail_identitas }}) | Deposit Ditahan: <strong>Rp {{ number_format($pesanan->jaminan->deposit_ditahan, 0, ',', '.') }}</strong> ({{$pesanan->jaminan->status_pengembalian }})</p>
        </div>
    @endif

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
