@extends('layouts.app')
@section('title', 'Proses Transaksi ' . $pesanan->kode_booking)
@section('content')
<div class="bg-white p-6 rounded-lg shadow space-y-5">
    <div class="flex justify-between items-center border-b pb-3">
        <div>
            <h1 class="text-xl font-bold font-mono">{{ $pesanan->kode_booking }}</h1>
            <p class="text-sm text-slate-600">Penyewa: {{ $pesanan->pengguna->nama }} ({{$pesanan->pengguna->no_hp }})</p>
        </div>
        <span class="px-3 py-1 rounded bg-indigo-100 text-indigo-800 font-semibold text-sm">{{ $pesanan->status }}</span>
    </div>

    @if($pesanan->status === 'dibayar')
        <div class="p-4 rounded bg-emerald-50 border border-emerald-300 flex justify-between items-center">
            <div class="text-sm">Pembayaran via <strong>{{ $pesanan->pembayaran->metode }}</strong> ({{$pesanan->pembayaran->kode_bayar }}) sudah masuk.</div>
            <form method="POST" action="{{ route('admin.transaksi.verifikasi', $pesanan) }}">
                @csrf
                <button class="bg-emerald-600 text-white px-4 py-2 rounded font-semibold text-sm">Verifikasi Pembayaran</button>
            </form>
        </div>
    @endif

    @if($pesanan->status === 'terverifikasi')
        <form method="POST" action="{{ route('admin.transaksi.serah-terima', $pesanan) }}" class="p-4 rounded bg-indigo-50 border border-indigo-200 space-y-3">
            @csrf
            <h2 class="font-bold text-sm">Pencatatan Jaminan & Serah Terima Alat di Toko</h2>
            <div class="grid md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium mb-1">Jenis Jaminan</label>
                    <select name="jenis" class="w-full border rounded px-3 py-1.5 text-sm bg-white">
                        <option value="KTP">KTP</option>
                        <option value="Paspor">Paspor</option>
                        <option value="Motor">Motor / STNK</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Nomor / Detail Identitas</label>
                    <input type="text" name="detail_identitas" required placeholder="NIK / No. Paspor / Plat" class="w-full border rounded px-3 py-1.5 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Deposit Ditahan (Rp)</label>
                    <input type="number" name="deposit_ditahan" value="{{ $pesanan->total_deposit }}" required class="w-full border rounded px-3 py-1.5 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Metode Deposit</label>
                    <select name="metode_deposit" class="w-full border rounded px-3 py-1.5 text-sm bg-white">
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer</option>
                    </select>
                </div>
            </div>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded font-semibold text-sm">Catat Jaminan & Serahkan Alat</button>
        </form>
    @endif
</div>
@endsection
