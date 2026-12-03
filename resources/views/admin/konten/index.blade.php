@extends('layouts.app')
@section('title', 'Admin - Konten & Log Audit')
@section('content')
<h1 class="text-2xl font-bold mb-4">Kelola Pengumuman, FAQ & Log Aktivitas Audit</h1>

<div class="grid md:grid-cols-2 gap-6 mb-6">
    <form method="POST" action="{{ route('admin.pengumuman.store') }}" class="bg-white p-4 rounded-lg shadow space-y-3">
        @csrf
        <h2 class="font-bold">Tambah Pengumuman</h2>
        <input type="text" name="judul" placeholder="Judul Pengumuman" required class="w-full border rounded px-3 py-1.5 text-sm">
        <textarea name="isi" placeholder="Isi pengumuman..." required class="w-full border rounded px-3 py-1.5 text-sm"></textarea>
        <button class="bg-indigo-600 text-white px-4 py-1.5 rounded text-sm">Terbitkan</button>
    </form>

    <form method="POST" action="{{ route('admin.faq.store') }}" class="bg-white p-4 rounded-lg shadow space-y-3">
        @csrf
        <h2 class="font-bold">Tambah FAQ</h2>
        <input type="text" name="pertanyaan" placeholder="Pertanyaan" required class="w-full border rounded px-3 py-1.5 text-sm">
        <textarea name="jawaban" placeholder="Jawaban..." required class="w-full border rounded px-3 py-1.5 text-sm"></textarea>
        <button class="bg-slate-900 text-white px-4 py-1.5 rounded text-sm">Simpan FAQ</button>
    </form>
</div>

<div class="bg-white rounded-lg shadow p-4">
    <h2 class="font-bold mb-3">Log Aktivitas Audit Terbaru (TB15)</h2>
    <table class="w-full text-xs text-left">
        <thead class="bg-slate-100">
            <tr><th class="p-2">Waktu</th><th class="p-2">Pengguna</th><th class="p-2">Aksi</th><th class="p-2">Entitas</th><th class="p-2">IP</th></tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr class="border-t">
                    <td class="p-2">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-2">{{ $log->pengguna?->nama ?? 'Sistem' }}</td>
                    <td class="p-2 font-mono">{{ $log->aksi }}</td>
                    <td class="p-2">{{ $log->entitas }} #{{ $log->entitas_id }}</td>
                    <td class="p-2">{{ $log->ip_address }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-4 text-center text-slate-500">Belum ada catatan log aktivitas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
