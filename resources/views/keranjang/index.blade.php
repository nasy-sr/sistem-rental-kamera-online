@extends('layouts.app')
@section('title', 'Keranjang Sewa')
@section('content')
<h1 class="text-2xl font-bold mb-4">Keranjang Sewa</h1>

@if(empty($keranjang))
    <div class="bg-white p-8 rounded-lg shadow text-center text-slate-600">
        Keranjang masih kosong. <a href="{{ route('katalog.index') }}" class="text-indigo-600 underline">Cari alat sekarang</a>.
    </div>
@else
    <div class="bg-white rounded-lg shadow overflow-x-auto mb-6">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-100">
                <tr>
                    <th class="p-3">Produk</th>
                    <th class="p-3">Tanggal Sewa</th>
                    <th class="p-3">Jumlah</th>
                    <th class="p-3">Subtotal Sewa</th>
                    <th class="p-3">Deposit</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($keranjang as $key => $item)
                    <tr class="border-t">
                        <td class="p-3 font-semibold">{{ $item['nama'] }}</td>
                        <td class="p-3">{{ $item['tanggal_mulai'] }} s.d. {{ $item['tanggal_selesai'] }} ({{ $item['durasi_hari'] }} hari)</td>
                        <td class="p-3">{{ $item['jumlah'] }} unit</td>
                        <td class="p-3">Rp {{ number_format($item['subtotal_sewa'], 0, ',', '.') }}</td>
                        <td class="p-3">Rp {{ number_format($item['subtotal_deposit'], 0, ',', '.') }}</td>
                        <td class="p-3">
                            <form method="POST" action="{{ route('keranjang.hapus', $key) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bg-white p-6 rounded-lg shadow max-w-lg ml-auto">
        <div class="flex justify-between mb-1"><span>Total Biaya Sewa:</span><strong>Rp {{ number_format($totalSewa, 0, ',', '.') }}</strong></div>
        <div class="flex justify-between mb-4 text-sm text-slate-600"><span>Total Deposit (saat ambil di toko):</span><span>Rp {{ number_format($totalDeposit, 0, ',', '.') }}</span></div>

        @auth
            @if(! auth()->user()->isAdmin())
                <form method="POST" action="{{ route('penyewa.checkout') }}" class="space-y-3 border-t pt-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium mb-1">Jam Ambil di Toko</label>
                            <input type="time" name="jam_ambil" value="09:00" required class="w-full border rounded px-3 py-1.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Jam Kembali di Toko</label>
                            <input type="time" name="jam_kembali" value="17:00" required class="w-full border rounded px-3 py-1.5 text-sm">
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-lg font-semibold">
                        Konfirmasi Pesanan (Hold 60 Menit)
                    </button>
                </form>
            @endif
        @else
            <a href="{{ route('login') }}" class="block text-center bg-indigo-600 text-white py-2.5 rounded-lg font-semibold">Login untuk Checkout</a>
        @endauth
    </div>
@endif
@endsection
