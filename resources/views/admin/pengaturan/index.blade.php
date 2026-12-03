@extends('layouts.app')
@section('title', 'Admin - Pengaturan Sistem')
@section('content')
<h1 class="text-2xl font-bold mb-4">Pengaturan Sistem</h1>
<form method="POST" action="{{ route('admin.pengaturan.update') }}" class="bg-white p-6 rounded-lg shadow space-y-4 max-w-2xl">
    @csrf @method('PUT')
    @foreach($pengaturan as $p)
        <div>
            <label class="block text-sm font-semibold">{{ $p->kunci }}</label>
            <p class="text-xs text-slate-500 mb-1">{{ $p->keterangan }}</p>
            <input type="text" name="nilai[{{ $p->kunci }}]" value="{{ $p->nilai }}" class="w-full border rounded px-3 py-1.5 text-sm">
        </div>
    @endforeach
    <button class="bg-indigo-600 text-white px-5 py-2 rounded font-semibold text-sm">Simpan Pengaturan</button>
</form>
@endsection
