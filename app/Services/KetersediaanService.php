<?php

namespace App\Services;

use App\Models\PesananItem;
use App\Models\Produk;
use App\Models\UnitAlat;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

// KF03: Layanan Cek Ketersediaan Real-Time & Anti Double Booking
class KetersediaanService
{
    /**
     * Hitung jumlah unit tersedia untuk sebuah produk pada rentang tanggal tertentu.
     * Jika $lock = true, baris unit_alat dikunci (lockForUpdate) di dalam transaksi DB.
     */
    public function hitungStokTersedia(Produk $produk, string$tanggalMulai, string $tanggalSelesai, bool$lock = false): int
    {
        $unitQuery = UnitAlat::where('produk_id',$produk->id)
            ->whereNotIn('status', ['perawatan', 'rusak']);

        if ($lock) {$unitQuery->lockForUpdate();
        }

        $totalUnitAktif =$unitQuery->count();

        if ($totalUnitAktif === 0) {
            return 0;
        }

        // Hitung unit yang sudah terpakai pada rentang tanggal bertabrakan
        $terpakai = PesananItem::where('produk_id',$produk->id)
            ->whereHas('pesanan', function ($q) use ($tanggalMulai, $tanggalSelesai) {$q->where(function ($statusQ) {$statusQ->whereIn('status', ['dibayar', 'terverifikasi', 'diambil'])
                        ->orWhere(function ($holdQ) {$holdQ->where('status', 'menunggu_pembayaran')
                                ->where('hold_berakhir_pada', '>', now());
                        });
                })
                ->where('tanggal_mulai', '<=', $tanggalSelesai)
                ->where('tanggal_selesai', '>=', $tanggalMulai);
            })
            ->sum('jumlah');

        return max(0, $totalUnitAktif - (int)$terpakai);
    }

    /**
     * Validasi aturan tanggal sewa (tidak di masa lalu, selesai >= mulai, maks durasi sesuai pengaturan).
     */
    public function validasiRentangTanggal(string $tanggalMulai, string$tanggalSelesai): array
    {
        $mulai = Carbon::parse($tanggalMulai)->startOfDay();$selesai = Carbon::parse($tanggalSelesai)->startOfDay();$hariIni = now()->startOfDay();

        if ($mulai->lt($hariIni)) {
            return ['valid' => false, 'pesan' => 'Tanggal mulai tidak boleh di masa lalu.'];
        }

        if ($selesai->lt($mulai)) {
            return ['valid' => false, 'pesan' => 'Tanggal selesai harus sama atau setelah tanggal mulai.'];
        }

        $durasi = $mulai->diffInDays($selesai) + 1;
        $maksHari = (int) (DB::table('pengaturan')->where('kunci', 'durasi_sewa_maks_hari')->value('nilai') ?? 14);

        if ($durasi >$maksHari) {
            return ['valid' => false, 'pesan' => "Durasi sewa maksimal adalah {$maksHari} hari."];
        }

        return ['valid' => true, 'durasi_hari' => $durasi];
    }

    /**
     * Ambil daftar tanggal yang penuh (stok = 0) dalam 30 hari ke depan untuk kalender interaktif.
     */
    public function tanggalPenuh(Produk $produk, int$hariKeDepan = 30): array
    {
        $penuh = [];$mulai = now()->startOfDay();

        for ($i = 0; $i <$hariKeDepan; $i++) {$tgl = $mulai->copy()->addDays($i)->toDateString();
            if ($this->hitungStokTersedia($produk, $tgl,$tgl) === 0) {
                $penuh[] =$tgl;
            }
        }

        return $penuh;
    }
}
