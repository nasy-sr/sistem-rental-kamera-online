<?php

namespace App\Http\Controllers;

use App\Models\Jaminan;
use App\Models\Pesanan;
use App\Models\UnitAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// KF05.c-f: Admin Verifikasi Pembayaran & Serah Terima Alat + Jaminan di Toko
class AdminTransaksiController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with(['pengguna', 'pembayaran', 'jaminan', 'pengembalian.inspeksiItems', 'denda'])->latest()->paginate(15);
        return view('admin.transaksi.index', compact('pesanan'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['pengguna', 'items.produk', 'items.unitAlat', 'pembayaran', 'jaminan', 'pengembalian.inspeksiItems', 'denda']);
        return view('admin.transaksi.show', compact('pesanan'));
    }

    public function verifikasiPembayaran(Request $request, Pesanan $pesanan)
    {
        $pembayaran = $pesanan->pembayaran;

        if ($pesanan->status !== 'dibayar') {
            return back()->withErrors(['status' => 'Pesanan belum berstatus dibayar.']);
        }

        if (! $pembayaran || $pembayaran->status !== 'berhasil') {
            return back()->withErrors(['status' => 'Pembayaran belum berhasil atau tidak valid.']);
        }

        $pembayaran->update([
            'diverifikasi_oleh' => $request->user()->id,
            'diverifikasi_pada' => now(),
        ]);

        $pesanan->update(['status' => 'terverifikasi']);

        return back()->with('success', 'Pembayaran terverifikasi. Pesanan siap diambil di toko.');
    }

    public function serahTerima(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->status !== 'terverifikasi') {
            return back()->withErrors(['status' => 'Pesanan harus berstatus terverifikasi sebelum serah terima.']);
        }

        $data = $request->validate([
            'jenis' => ['required', 'in:KTP,Paspor,Motor'],
            'detail_identitas' => ['required', 'string', 'max:255'],
            'deposit_ditahan' => ['required', 'integer', 'min:0'],
            'metode_deposit' => ['required', 'in:tunai,transfer'],
            'catatan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($request, $pesanan, $data) {
            Jaminan::create([
                'pesanan_id' => $pesanan->id,
                'jenis' => $data['jenis'],
                'detail_identitas' => $data['detail_identitas'],
                'deposit_ditahan' => $data['deposit_ditahan'],
                'metode_deposit' => $data['metode_deposit'],
                'catatan' => $data['catatan'] ?? null,
                'dicatat_oleh' => $request->user()->id,
                'waktu_serah' => now(),
                'status_pengembalian' => 'ditahan',
            ]);

            foreach ($pesanan->items as $item) {
                $unit = UnitAlat::where('produk_id', $item->produk_id)
                    ->where('status', 'tersedia')
                    ->lockForUpdate()
                    ->first();

                if ($unit) {
                    $unit->update(['status' => 'disewa']);
                    $item->update(['unit_alat_id' => $unit->id]);
                }
            }

            $pesanan->update(['status' => 'diambil']);
        });

        return back()->with('success', 'Jaminan & deposit dicatat. Alat resmi diserahkan ke penyewa.');
    }
}
