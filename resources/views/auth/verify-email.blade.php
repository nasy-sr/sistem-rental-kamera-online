@extends('layouts.app')
@section('title', 'Verifikasi Email')
@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-xl font-bold mb-2">Verifikasi Email Anda</h1>
    <p class="text-sm text-slate-600 mb-4">Kami telah mengirim tautan verifikasi ke email Anda.</p>
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Kirim Ulang Email Verifikasi</button>
    </form>
</div>
@endsection
