@extends('layouts.app')
@section('title', 'Proses Transaksi ' . $pesanan->kode_booking)
@section('content')
<div class="bg-white p-6 rounded-lg shadow space-y-5">
    <div class="flex justify-between items-center border-b pb-3">
        <div>
            <h1 class="text-xl font-bold font-mono">{{ $pesanan->kode_booking }}</h1>
            <p class="text-sm text-slate-600">Penyewa: {{ $pesanan->pengguna->nama }} ({{ $pesanan->pengguna->no_hp }})</p>
        </div>
        <span class="px-3 py-1 rounded bg-indigo-100 text-indigo-800 font-semibold text-sm">{{ $pesanan->status }}</span>
    </div>

    @if($pesanan->status === 'dibayar')
        <div class="p-4 rounded bg-emerald-50 border border-emerald-300 flex justify-between items-center">
            <div class="text-sm">Pembayaran via <strong>{{ $pesanan->pembayaran->metode }}</strong> ({{ $pesanan->pembayaran->kode_bayar }}) sudah masuk.</div>
            <form method="POST" action="{{ route('admin.transaksi.verifikasi', $pesanan) }}">
                @csrf
                <button class="bg-emerald-600 text-white px-4 py-2 rounded font-semibold text-sm">Verifikasi Pembayaran</button>
            </form>
        </div>
    @endif

    @if($pesanan->status === 'terverifikasi')
        <form method="POST" action="{{ route('admin.transaksi.serah-terima', $pesanan) }}" class="p-4 rounded bg-indigo-50 border border-indigo-200 space-y-3">
            @csrf
            <h2 class="font-bold text-sm">Pencatatan Jaminan & Serah Terima Alat di Toko</h2>
            <div class="grid md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium mb-1">Jenis Jaminan</label>
                    <select name="jenis" class="w-full border rounded px-3 py-1.5 text-sm bg-white">
                        <option value="KTP">KTP</option>
                        <option value="Paspor">Paspor</option>
                        <option value="Motor">Motor / STNK</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Nomor / Detail Identitas</label>
                    <input type="text" name="detail_identitas" required class="w-full border rounded px-3 py-1.5 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Deposit Ditahan (Rp)</label>
                    <input type="number" name="deposit_ditahan" value="{{ $pesanan->total_deposit }}" required class="w-full border rounded px-3 py-1.5 text-sm bg-white">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Metode Deposit</label>
                    <select name="metode_deposit" class="w-full border rounded px-3 py-1.5 text-sm bg-white">
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer</option>
                    </select>
                </div>
            </div>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded font-semibold text-sm">Catat Jaminan & Serahkan Alat</button>
        </form>
    @endif

    @if($pesanan->status === 'diambil')
        <form method="POST" action="{{ route('admin.transaksi.pengembalian', $pesanan) }}" class="p-4 rounded bg-amber-50 border border-amber-300 space-y-4">
            @csrf
            <h2 class="font-bold text-sm">Proses Pengembalian & Inspeksi Alat (KF06)</h2>
            <div>
                <label class="block text-xs font-medium mb-1">Waktu Dikembalikan</label>
                <input type="datetime-local" name="waktu_dikembalikan" value="{{ now()->format('Y-m-d\TH:i') }}" required class="border rounded px-3 py-1.5 text-sm bg-white">
            </div>

            @foreach($pesanan->items as $item)
                <div class="p-3 bg-white rounded border space-y-2">
                    <div class="font-semibold text-sm">{{ $item->produk->nama }} ({{ $item->unitAlat?->kode_unit ?? 'Unit' }})</div>
                    <div class="grid md:grid-cols-3 gap-2">
                        <select name="inspeksi[{{ $item->id }}][kondisi]" class="border rounded px-2 py-1 text-sm">
                            <option value="baik">Baik</option>
                            <option value="lecet_ringan">Lecet Ringan</option>
                            <option value="rusak_sedang">Rusak Sedang</option>
                            <option value="rusak_berat">Rusak Berat</option>
                            <option value="hilang">Hilang</option>
                        </select>
                        <input type="number" name="inspeksi[{{ $item->id }}][nominal_klaim]" value="0" min="0" placeholder="Klaim Kerusakan (Rp)" class="border rounded px-2 py-1 text-sm">
                        <input type="text" name="inspeksi[{{ $item->id }}][catatan]" placeholder="Catatan inspeksi..." class="border rounded px-2 py-1 text-sm">
                    </div>
                </div>
            @endforeach

            <div class="grid md:grid-cols-2 gap-3">
                <input type="number" name="keringanan" value="0" min="0" placeholder="Keringanan Denda (Rp)" class="border rounded px-3 py-1.5 text-sm bg-white">
                <input type="text" name="alasan_keringanan" placeholder="Alasan keringanan (opsional)" class="border rounded px-3 py-1.5 text-sm bg-white">
            </div>
            <button class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded font-semibold text-sm">Selesaikan Pengembalian & Hitung Denda</button>
        </form>
    @endif

    @if($pesanan->denda)
        <div class="p-4 rounded bg-slate-50 border space-y-1 text-sm">
            <h2 class="font-bold">Ringkasan Pengembalian & Denda</h2>
            <p>Hari Terlambat: <strong>{{ $pesanan->pengembalian?->hari_terlambat ?? 0 }} hari</strong></p>
            <p>Denda Keterlambatan: Rp {{ number_format($pesanan->denda->denda_keterlambatan, 0, ',', '.') }} | Denda Kerusakan: Rp {{ number_format($pesanan->denda->denda_kerusakan, 0, ',', '.') }}</p>
            <p>Total Denda: <strong>Rp {{ number_format($pesanan->denda->total_denda, 0, ',', '.') }}</strong> | Potong Deposit: Rp {{ number_format($pesanan->denda->potong_deposit, 0, ',', '.') }}</p>
            <p>Sisa Deposit Dikembalikan: <strong>Rp {{ number_format($pesanan->denda->sisa_deposit_dikembalikan, 0, ',', '.') }}</strong> | Kekurangan Tagihan: <strong class="text-red-600">Rp {{ number_format($pesanan->denda->kekurangan_tagihan, 0, ',', '.') }}</strong></p>
            @if($pesanan->denda->status === 'belum_lunas')
                <form method="POST" action="{{ route('admin.transaksi.lunasi-denda', $pesanan) }}" class="pt-2">
                    @csrf
                    <button class="bg-emerald-600 text-white px-4 py-1.5 rounded text-xs font-semibold">Tandai Kekurangan Denda Lunas</button>
                </form>
            @endif
        </div>
    @endif
</div>
@endsection
