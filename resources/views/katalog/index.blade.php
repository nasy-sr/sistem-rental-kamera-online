@extends('layouts.app')
@section('title', 'Katalog & Pencarian Alat')
@section('content')
<h1 class="text-2xl font-bold mb-4">Katalog Peralatan</h1>

<form method="GET" action="{{ route('katalog.index') }}" class="bg-white p-4 rounded-lg shadow mb-6 grid md:grid-cols-6 gap-3">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Kata kunci..." class="border rounded px-3 py-2">
    <select name="kategori_id" class="border rounded px-3 py-2">
        <option value="">Semua Kategori</option>
        @foreach($kategori as $k)
            <option value="{{ $k->id }}" @selected(request('kategori_id') == $k->id)>{{ $k->nama }}</option>
        @endforeach
    </select>
    <select name="merek_id" class="border rounded px-3 py-2">
        <option value="">Semua Merek</option>
        @foreach($merek as $m)
            <option value="{{ $m->id }}" @selected(request('merek_id') == $m->id)>{{ $m->nama }}</option>
        @endforeach
    </select>
    <input type="number" name="harga_min" value="{{ request('harga_min') }}" placeholder="Harga Min" class="border rounded px-3 py-2">
    <input type="number" name="harga_max" value="{{ request('harga_max') }}" placeholder="Harga Maks" class="border rounded px-3 py-2">
    <select name="urut" class="border rounded px-3 py-2">
        <option value="">Terbaru</option>
        <option value="harga_asc" @selected(request('urut') == 'harga_asc')>Harga Terendah</option>
        <option value="harga_desc" @selected(request('urut') == 'harga_desc')>Harga Tertinggi</option>
        <option value="populer" @selected(request('urut') == 'populer')>Populer</option>
    </select>
    <div class="md:col-span-6 flex gap-2">
        <button class="bg-indigo-600 text-white px-4 py-2 rounded font-semibold">Terapkan Filter</button>
        <a href="{{ route('katalog.index') }}" class="border px-4 py-2 rounded">Reset</a>
    </div>
</form>

@if($produk->isEmpty())
    <div class="bg-amber-50 border border-amber-300 text-amber-900 p-6 rounded-lg text-center">
        Tidak ada produk yang cocok dengan pencarian atau filter Anda.
    </div>
@else
    <div class="grid md:grid-cols-3 gap-5">
        @foreach($produk as $item)
            <div class="bg-white rounded-lg shadow border overflow-hidden flex flex-col">
                @unless(session('mode_teks'))
                    @if($item->gambarUtama())
                        <img src="{{ '/' . ltrim($item->gambarUtama(), '/') }}" alt="{{ $item->nama }}" class="w-full h-44 object-cover">
                    @endif
                @endunless
                <div class="p-4 flex-1 flex flex-col">
                    <span class="text-xs text-indigo-600 font-semibold">{{ $item->kategori->nama }} • {{ $item->merek->nama }}</span>
                    <h3 class="font-bold text-lg">{{ $item->nama }}</h3>
                    <p class="text-xs text-slate-500 mb-1">{{ $item->tipe }}</p>
                    <p class="text-sm text-slate-600 mb-3">{{ \Illuminate\Support\Str::limit($item->spesifikasi, 80) }}</p>
                    <div class="mt-auto flex justify-between items-center pt-2 border-t">
                        <span class="font-bold text-indigo-700">Rp {{ number_format($item->harga_sewa_per_hari, 0, ',', '.') }}/hari</span>
                        <a href="{{ route('katalog.show', $item->slug) }}" class="text-sm bg-slate-900 text-white px-3 py-1 rounded">Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $produk->links() }}</div>
@endif
@endsection
