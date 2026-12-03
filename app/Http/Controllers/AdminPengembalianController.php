<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use App\Models\InspeksiItem;
use App\Models\Pengembalian;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// KF06: Pengembalian Alat, Inspeksi Kondisi, Perhitungan Denda & Penyelesaian Deposit
class AdminPengembalianController extends Controller
{
    public function proses(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->status !== 'diambil') {
            return back()->withErrors(['status' => 'Hanya pesanan berstatus diambil yang dapat diproses pengembaliannya.']);
        }

        $data = $request->validate([
            'waktu_dikembalikan' => ['required', 'date'],
            'catatan' => ['nullable', 'string'],
            'keringanan' => ['nullable', 'integer', 'min:0'],
            'alasan_keringanan' => ['nullable', 'string'],
            'inspeksi' => ['required', 'array'],
            'inspeksi.*.kondisi' => ['required', 'in:baik,lecet_ringan,rusak_sedang,rusak_berat,hilang'],
            'inspeksi.*.kelengkapan_terpenuhi' => ['nullable', 'boolean'],
            'inspeksi.*.nominal_klaim' => ['nullable', 'integer', 'min:0'],
            'inspeksi.*.catatan' => ['nullable', 'string'],
        ]);

        $waktuKembali = Carbon::parse($data['waktu_dikembalikan']);
        $graceJam = (int) (DB::table('pengaturan')->where('kunci', 'grace_period_jam')->value('nilai') ?? 2);
        $tarifPersen = (int) (DB::table('pengaturan')->where('kunci', 'tarif_denda_persen')->value('nilai') ?? 150);

        $batasKembali = $pesanan->jadwal_kembali->copy()->addHours($graceJam);
        $hariTerlambat = 0;
        if ($waktuKembali->gt($batasKembali)) {
            $jamTelat = $batasKembali->diffInHours($waktuKembali);
            $hariTerlambat = (int) max(1, ceil($jamTelat / 24));
        }

        DB::transaction(function () use ($request, $pesanan, $data, $waktuKembali, $hariTerlambat, $tarifPersen) {
            $pengembalian = Pengembalian::create([
                'pesanan_id' => $pesanan->id,
                'waktu_dikembalikan' => $waktuKembali,
                'hari_terlambat' => $hariTerlambat,
                'diproses_oleh' => $request->user()->id,
                'catatan' => $data['catatan'] ?? null,
            ]);

            $totalTarifHarian = 0;
            $dendaKerusakan = 0;

            foreach ($pesanan->items as $item) {
                $totalTarifHarian += ($item->harga_sewa_per_hari * $item->jumlah);
                $insp = $data['inspeksi'][$item->id] ?? [
                    'kondisi' => 'baik',
                    'kelengkapan_terpenuhi' => true,
                    'nominal_klaim' => 0,
                ];

                $klaim = (int) ($insp['nominal_klaim'] ?? 0);
                $dendaKerusakan += $klaim;

                InspeksiItem::create([
                    'pengembalian_id' => $pengembalian->id,
                    'pesanan_item_id' => $item->id,
                    'kondisi' => $insp['kondisi'],
                    'kelengkapan_terpenuhi' => (bool) ($insp['kelengkapan_terpenuhi'] ?? true),
                    'nominal_klaim' => $klaim,
                    'catatan' => $insp['catatan'] ?? null,
                ]);

                // Perbarui status unit alat sesuai hasil inspeksi
                if ($item->unitAlat) {
                    $statusUnit = match ($insp['kondisi']) {
                        'baik', 'lecet_ringan' => 'tersedia',
                        'rusak_sedang' => 'perawatan',
                        default => 'rusak',
                    };
                    $item->unitAlat->update([
                        'status' => $statusUnit,
                        'kondisi' => $insp['kondisi'],
                    ]);
                }
            }

            // Hitung denda keterlambatan & penyelesaian deposit
            $dendaTerlambat = (int) round($hariTerlambat * $totalTarifHarian * ($tarifPersen / 100));
            $keringanan = (int) ($data['keringanan'] ?? 0);
            $totalDenda = max(0, ($dendaTerlambat + $dendaKerusakan) - $keringanan);

            $depositDitahan = (int) ($pesanan->jaminan?->deposit_ditahan ?? $pesanan->total_deposit);
            $potongDeposit = min($depositDitahan, $totalDenda);
            $sisaDeposit = max(0, $depositDitahan - $potongDeposit);
            $kekurangan = max(0, $totalDenda - $potongDeposit);

            Denda::create([
                'pesanan_id' => $pesanan->id,
                'denda_keterlambatan' => $dendaTerlambat,
                'denda_kerusakan' => $dendaKerusakan,
                'keringanan' => $keringanan,
                'alasan_keringanan' => $data['alasan_keringanan'] ?? null,
                'total_denda' => $totalDenda,
                'potong_deposit' => $potongDeposit,
                'sisa_deposit_dikembalikan' => $sisaDeposit,
                'kekurangan_tagihan' => $kekurangan,
                'status' => $kekurangan > 0 ? 'belum_lunas' : 'lunas',
            ]);

            if ($pesanan->jaminan) {
                $pesanan->jaminan->update([
                    'status_pengembalian' => 'dikembalikan',
                    'dikembalikan_oleh' => $request->user()->id,
                    'waktu_kembali' => now(),
                ]);
            }

            $pesanan->update([
                'status' => $kekurangan > 0 ? 'dikembalikan' : 'selesai',
            ]);
        });

        return back()->with('success', 'Pengembalian & inspeksi alat berhasil diproses.');
    }

    public function lunasiDenda(Pesanan $pesanan)
    {
        $denda = $pesanan->denda;
        if (! $denda || $denda->status === 'lunas') {
            return back()->withErrors(['denda' => 'Tidak ada kekurangan denda yang perlu dilunasi.']);
        }

        $denda->update([
            'kekurangan_tagihan' => 0,
            'status' => 'lunas',
        ]);
        $pesanan->update(['status' => 'selesai']);

        return back()->with('success', 'Kekurangan denda telah dilunasi. Transaksi selesai.');
    }
}
