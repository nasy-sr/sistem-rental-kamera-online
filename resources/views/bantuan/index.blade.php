@extends('layouts.app')
@section('title', 'Bantuan, Pengumuman & FAQ')
@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mb-6">
    <h1 class="text-2xl font-bold">Pusat Bantuan & Informasi</h1>
    <a href="https://wa.me/{{ $waCs }}?text=Halo%20Admin%20Rental%20Kamera" target="_blank" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded font-semibold text-sm">
        Hubungi CS WhatsApp 24 Jam
    </a>
</div>

<div class="mb-8">
    <h2 class="text-lg font-bold mb-3">Pengumuman Terbaru</h2>
    @forelse($pengumuman as $p)
        <div class="bg-indigo-50 border border-indigo-200 p-4 rounded-lg mb-3">
            <h3 class="font-bold text-indigo-900">{{ $p->judul }}</h3>
            <p class="text-sm text-slate-700 mt-1">{{ $p->isi }}</p>
        </div>
    @empty
        <p class="text-sm text-slate-500">Belum ada pengumuman aktif.</p>
    @endforelse
</div>

<div>
    <h2 class="text-lg font-bold mb-3">Pertanyaan Umum (FAQ)</h2>
    <div class="space-y-3">
        @forelse($faq as $f)
            <div class="bg-white border rounded-lg p-4 shadow-sm">
                <h3 class="font-bold text-slate-800">{{ $f->pertanyaan }}</h3>
                <p class="text-sm text-slate-600 mt-1">{{ $f->jawaban }}</p>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada FAQ tersedia.</p>
        @endforelse
    </div>
</div>
@endsection
