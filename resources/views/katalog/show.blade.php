@extends('layouts.app')
@section('title', $produk->nama)
@section('content')
<div class="bg-white rounded-xl shadow border p-6 grid md:grid-cols-2 gap-6">
    <div>
        @unless(session('mode_teks'))
            @if($produk->gambarUtama())
                <img src="{{ '/' . ltrim($produk->gambarUtama(), '/') }}" alt="{{ $produk->nama }}" class="w-full rounded-lg border">
            @endif
        @else
            <div class="p-6 border rounded bg-slate-100 text-sm text-slate-600">[Mode Teks Aktif – Gambar disembunyikan]</div>
        @endunless
    </div>
    <div>
        <span class="text-xs uppercase tracking-wide text-indigo-600 font-bold">{{ $produk->kategori->nama }} • {{ $produk->merek->nama }}</span>
        <h1 class="text-2xl font-bold mt-1">{{ $produk->nama }}</h1>
        <p class="text-sm text-slate-500 mb-4">Tipe: {{ $produk->tipe }}</p>

        <div class="bg-slate-50 p-4 rounded-lg mb-4 space-y-1">
            <div class="text-xl font-bold text-indigo-700">Rp {{ number_format($produk->harga_sewa_per_hari, 0, ',', '.') }} / hari</div>
            <div class="text-sm text-slate-600">Deposit (dibawa saat ambil di toko): <strong>Rp {{ number_format($produk->deposit, 0, ',', '.') }}</strong></div>
            <div class="text-sm">
                Status Ketersediaan:
                @if($stokTersedia > 0)
                    <span class="text-emerald-700 font-semibold">Tersedia ({{ $stokTersedia }} unit)</span>
                @else
                    <span class="text-red-600 font-semibold">Tidak tersedia</span>
                @endif
            </div>
        </div>

        <h2 class="font-bold text-sm mb-1">Spesifikasi Rinci</h2>
        <p class="text-sm text-slate-700 mb-3">{{ $produk->spesifikasi }}</p>

        <h2 class="font-bold text-sm mb-1">Kelengkapan Paket</h2>
        <p class="text-sm text-slate-700 mb-5">{{ $produk->kelengkapan_paket }}</p>

        @if($stokTersedia > 0)
            <button type="button" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-lg font-semibold">
                Sewa / Pesan (Kalender hadir di Fase 3)
            </button>
        @else
            <button type="button" disabled class="w-full bg-slate-300 text-slate-500 py-2.5 rounded-lg font-semibold cursor-not-allowed">
                Tidak Tersedia
            </button>
        @endif
    </div>
</div>
@endsection
