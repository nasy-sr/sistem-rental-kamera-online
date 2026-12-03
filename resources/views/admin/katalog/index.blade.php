@extends('layouts.app')
@section('title', 'Admin - Kelola Katalog & Inventaris')
@section('content')
<h1 class="text-2xl font-bold mb-4">Kelola Kategori, Katalog & Inventaris</h1>
<div class="grid md:grid-cols-2 gap-6 mb-6">
    <form method="POST" action="{{ route('admin.kategori.store') }}" class="bg-white p-4 rounded-lg shadow space-y-3">
        @csrf
        <h2 class="font-bold">Tambah Kategori</h2>
        <input type="text" name="nama" placeholder="Nama Kategori" required class="w-full border rounded px-3 py-2">
        <select name="parent_id" class="w-full border rounded px-3 py-2">
            <option value="">Kategori Utama (Tanpa Induk)</option>
            @foreach($kategori as $k)
                <option value="{{ $k->id }}">{{ $k->nama }}</option>
            @endforeach
        </select>
        <button class="bg-slate-900 text-white px-4 py-2 rounded text-sm">Simpan Kategori</button>
    </form>
    <form method="POST" action="{{ route('admin.produk.store') }}" class="bg-white p-4 rounded-lg shadow space-y-2">
        @csrf
        <h2 class="font-bold">Tambah Produk Baru</h2>
        <input type="text" name="nama" placeholder="Nama Produk" required class="w-full border rounded px-3 py-1.5">
        <div class="grid grid-cols-2 gap-2">
            <select name="kategori_id" required class="border rounded px-2 py-1.5">
                @foreach($kategori as $k)
                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                @endforeach
            </select>
            <select name="merek_id" required class="border rounded px-2 py-1.5">
                @foreach($merek as $m)
                    <option value="{{ $m->id }}">{{ $m->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-2">
            <input type="number" name="harga_sewa_per_hari" placeholder="Harga/hari" required class="border rounded px-2 py-1.5">
            <input type="number" name="deposit" placeholder="Deposit" required class="border rounded px-2 py-1.5">
        </div>
        <button class="bg-indigo-600 text-white px-4 py-2 rounded text-sm">Simpan Produk</button>
    </form>
</div>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-100">
            <tr>
                <th class="p-3">Produk</th>
                <th class="p-3">Kategori</th>
                <th class="p-3">Harga/Hari</th>
                <th class="p-3">Unit Tersedia</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produk as $p)
                <tr class="border-t">
                    <td class="p-3 font-medium">{{ $p->nama }}</td>
                    <td class="p-3">{{ $p->kategori->nama }}</td>
                    <td class="p-3">Rp {{ number_format($p->harga_sewa_per_hari, 0, ',', '.') }}</td>
                    <td class="p-3">{{ $p->stokTersedia() }} / {{ $p->unitAlat->count() }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $produk->links() }}</div>
@endsection
