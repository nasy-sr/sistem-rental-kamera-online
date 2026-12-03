@extends('layouts.app')
@section('title', 'Beranda - Rental Kamera Online')
@section('content')
<div class="bg-slate-900 text-white rounded-xl p-8 mb-8">
    <h1 class="text-3xl font-bold mb-2">Sewa Kamera & Peralatan Produksi</h1>
    <p class="text-slate-300 mb-4">Cek ketersediaan real-time, pesan online, ambil di toko dengan mudah.</p>
    <form action="{{ route('katalog.index') }}" method="GET" class="flex gap-2 max-w-xl">
        <input type="text" name="q" placeholder="Cari kamera, lensa, drone, lighting..." class="flex-1 rounded px-4 py-2 text-slate-900">
        <button class="bg-indigo-600 hover:bg-indigo-700 px-5 py-2 rounded font-semibold">Cari</button>
    </form>
</div>

<h2 class="text-xl font-bold mb-3">Direktori Kategori</h2>
<div class="grid grid-cols-2 md:grid-cols-6 gap-3 mb-8">
    @foreach($kategoriUtama as $kat)
        <a href="{{ route('katalog.direktori', $kat->slug) }}" class="bg-white p-4 rounded-lg shadow-sm border hover:border-indigo-500 text-center font-semibold">
            {{ $kat->nama }}
        </a>
    @endforeach
</div>

<h2 class="text-xl font-bold mb-3">Produk Terbaru</h2>
<div class="grid md:grid-cols-3 gap-5">
    @foreach($produkTerbaru as $item)
        <div class="bg-white rounded-lg shadow border overflow-hidden flex flex-col">
            @unless(session('mode_teks'))
                @if($item->gambarUtama())
                    <img src="{{ '/' . ltrim($item->gambarUtama(), '/') }}" alt="{{ $item->nama }}" class="w-full h-44 object-cover">
                @endif
            @endunless
            <div class="p-4 flex-1 flex flex-col">
                <span class="text-xs text-indigo-600 font-semibold">{{ $item->kategori->nama }} • {{ $item->merek->nama }}</span>
                <h3 class="font-bold text-lg">{{ $item->nama }}</h3>
                <p class="text-xs text-slate-500 mb-2">{{ $item->tipe }}</p>
                <p class="text-sm text-slate-600 mb-3">{{ $item->spesifikasi }}</p>
                <div class="mt-auto flex justify-between items-center pt-2 border-t">
                    <span class="font-bold text-indigo-700">Rp {{ number_format($item->harga_sewa_per_hari, 0, ',', '.') }}/hari</span>
                    <a href="{{ route('katalog.show', $item->slug) }}" class="text-sm bg-slate-900 text-white px-3 py-1 rounded">Detail</a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
