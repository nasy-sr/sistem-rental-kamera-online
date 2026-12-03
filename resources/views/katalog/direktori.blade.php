@extends('layouts.app')
@section('title', 'Kategori ' . $kategoriAktif->nama)
@section('content')
<h1 class="text-2xl font-bold mb-2">Kategori: {{ $kategoriAktif->nama }}</h1>
@if($kategoriAktif->children->isNotEmpty())
    <div class="flex gap-2 mb-5">
        @foreach($kategoriAktif->children as $sub)
            <a href="{{ route('katalog.direktori', $sub->slug) }}" class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded text-sm font-medium">{{ $sub->nama }}</a>
        @endforeach
    </div>
@endif

@if($produk->isEmpty())
    <div class="bg-amber-50 border border-amber-300 text-amber-900 p-6 rounded-lg text-center">
        Belum ada produk pada kategori ini.
    </div>
@else
    <div class="grid md:grid-cols-3 gap-5">
        @foreach($produk as $item)
            <div class="bg-white rounded-lg shadow border p-4 flex flex-col">
                @unless(session('mode_teks'))
                    @if($item->gambarUtama())
                        <img src="{{ asset($item->gambarUtama()) }}" alt="{{ $item->nama }}" class="w-full h-40 object-cover rounded mb-3">
                    @endif
                @endunless
                <h3 class="font-bold">{{ $item->nama }}</h3>
                <p class="text-xs text-slate-500">{{ $item->merek->nama }} • {{ $item->tipe }}</p>
                <p class="font-bold text-indigo-700 mt-2">Rp {{ number_format($item->harga_sewa_per_hari, 0, ',', '.') }}/hari</p>
                <a href="{{ route('katalog.show', $item->slug) }}" class="mt-3 text-center bg-slate-900 text-white py-1.5 rounded text-sm">Lihat Detail</a>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $produk->links() }}</div>
@endif
@endsection
