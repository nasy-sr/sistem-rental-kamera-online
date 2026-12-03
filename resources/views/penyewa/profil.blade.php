@extends('layouts.app')
@section('title', 'Profil Anggota')
@section('content')
<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-bold mb-4">Ubah Profil</h2>
        <form method="POST" action="{{ route('penyewa.profil.update') }}" class="space-y-3">
            @csrf @method('PUT')
            <div><label class="block text-sm">Email (ubah lewat persetujuan Admin)</label><input type="text" value="{{ $user->email }}" disabled class="w-full border rounded px-3 py-2 bg-slate-100"></div>
            <div><label class="block text-sm">Nama</label><input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required class="w-full border rounded px-3 py-2"></div>
            <div><label class="block text-sm">No. HP</label><input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" required class="w-full border rounded px-3 py-2"></div>
            <div><label class="block text-sm">Alamat</label><textarea name="alamat" required class="w-full border rounded px-3 py-2">{{ old('alamat', $user->alamat) }}</textarea></div>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Simpan Perubahan</button>
        </form>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-lg font-bold mb-4">Permintaan Ubah Data Kritis</h2>
        <form method="POST" action="{{ route('penyewa.profil.kritis') }}" class="space-y-3">
            @csrf
            <div><label class="block text-sm">Data yang Diubah</label><select name="field" class="w-full border rounded px-3 py-2"><option value="email">Email</option><option value="identitas">Identitas (KTP/Paspor)</option></select></div>
            <div><label class="block text-sm">Nilai Baru</label><input type="text" name="nilai_baru" required class="w-full border rounded px-3 py-2"></div>
            <div><label class="block text-sm">Alasan</label><textarea name="alasan" required class="w-full border rounded px-3 py-2"></textarea></div>
            <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded">Ajukan ke Admin</button>
        </form>
    </div>
</div>
@endsection
