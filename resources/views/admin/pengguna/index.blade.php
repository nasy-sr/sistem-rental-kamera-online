@extends('layouts.app')
@section('title', 'Admin - Kelola Pengguna')
@section('content')
<h1 class="text-2xl font-bold mb-4">Manajemen Pengguna & Approval Data Kritis</h1>

@if($permintaan->isNotEmpty())
    <div class="bg-amber-50 border border-amber-300 rounded-lg p-4 mb-6">
        <h2 class="font-bold text-sm mb-3">Permintaan Perubahan Data Kritis (Menunggu Persetujuan)</h2>
        <div class="space-y-2">
            @foreach($permintaan as $req)
                <div class="bg-white p-3 rounded border flex flex-wrap justify-between items-center gap-3 text-sm">
                    <div>
                        <strong>{{ $req->pengguna->nama }}</strong> ingin mengubah <strong>{{ $req->field }}</strong> menjadi <code>{{ $req->nilai_baru }}</code> (Alasan: {{ $req->alasan }})
                    </div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('admin.permintaan.proses', $req) }}">
                            @csrf <input type="hidden" name="aksi" value="disetujui">
                            <button class="bg-emerald-600 text-white px-3 py-1 rounded text-xs">Setujui</button>
                        </form>
                        <form method="POST" action="{{ route('admin.permintaan.proses', $req) }}">
                            @csrf <input type="hidden" name="aksi" value="ditolak">
                            <button class="bg-red-600 text-white px-3 py-1 rounded text-xs">Tolak</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-100">
            <tr><th class="p-3">Nama</th><th class="p-3">Email</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($pengguna as $u)
                <tr class="border-t">
                    <td class="p-3 font-medium">{{ $u->nama }}</td>
                    <td class="p-3">{{ $u->email }}</td>
                    <td class="p-3">{{ $u->status }}</td>
                    <td class="p-3">
                        <form method="POST" action="{{ route('admin.pengguna.toggle', $u) }}" class="flex gap-2">
                            @csrf
                            @if($u->isAktif())
                                <input type="text" name="alasan_blokir" placeholder="Alasan blokir" required class="border rounded px-2 py-1 text-xs">
                                <button class="bg-red-600 text-white px-3 py-1 rounded text-xs">Blokir</button>
                            @else
                                <button class="bg-emerald-600 text-white px-3 py-1 rounded text-xs">Aktifkan</button>
                            @endif
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $pengguna->links() }}</div>
@endsection
