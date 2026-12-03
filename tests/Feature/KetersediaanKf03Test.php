<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Merek;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Models\UnitAlat;
use App\Models\User;
use App\Services\KetersediaanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KetersediaanKf03Test extends TestCase
{
    use RefreshDatabase;

    private function buatProdukDenganUnit(int $jumlahUnit = 2): array
    {
        $kat = Kategori::create(['nama' => 'Kamera', 'slug' => 'kamera']);
        $merek = Merek::create(['nama' => 'Sony', 'slug' => 'sony']);
        $produk = Produk::create([
            'kategori_id' => $kat->id,
            'merek_id' => $merek->id,
            'nama' => 'Sony A7 IV',
            'slug' => 'sony-a7-iv',
            'harga_sewa_per_hari' => 300000,
            'deposit' => 1000000,
            'aktif' => true,
        ]);

        for ($i = 1; $i <= $jumlahUnit; $i++) {
            UnitAlat::create([
                'produk_id' => $produk->id,
                'kode_unit' => "U-0{$i}",
                'status' => 'tersedia',
            ]);
        }

        $user = User::create([
            'nama' => 'Penyewa',
            'email' => 'sewa@test.com',
            'password' => Hash::make('Pass123'),
            'role' => 'penyewa',
            'status' => 'aktif',
        ]);

        return [$produk, $user];
    }

    public function test_kf03_cek_ketersediaan_realtime_dan_anti_double_booking(): void
    {
        [$produk, $user] = $this->buatProdukDenganUnit(2);
        $besok = now()->addDay()->toDateString();
        $lusa = now()->addDays(2)->toDateString();

        // Awalnya 2 unit tersedia
        $this->getJson("/produk/{$produk->id}/cek-ketersediaan?tanggal_mulai={$besok}&tanggal_selesai={$lusa}&jumlah=2")
            ->assertOk()
            ->assertJson(['tersedia' => true, 'stok_tersedia' => 2, 'durasi_hari' => 2, 'subtotal_sewa' => 1200000]);

        // Buat 1 pesanan aktif (status dibayar) yang memakai 2 unit pada tanggal sama
        $pesanan = Pesanan::create([
            'kode_booking' => 'BK-001',
            'pengguna_id' => $user->id,
            'tanggal_mulai' => $besok,
            'tanggal_selesai' => $lusa,
            'durasi_hari' => 2,
            'jadwal_ambil' => now()->addDay(),
            'jadwal_kembali' => now()->addDays(2),
            'total_biaya_sewa' => 1200000,
            'total_deposit' => 2000000,
            'status' => 'dibayar',
        ]);

        PesananItem::create([
            'pesanan_id' => $pesanan->id,
            'produk_id' => $produk->id,
            'jumlah' => 2,
            'harga_sewa_per_hari' => 300000,
            'deposit_per_unit' => 1000000,
            'subtotal_sewa' => 1200000,
            'subtotal_deposit' => 2000000,
        ]);

        // Pada tanggal bertabrakan, stok harus 0 (anti double booking)
        $this->getJson("/produk/{$produk->id}/cek-ketersediaan?tanggal_mulai={$besok}&tanggal_selesai={$lusa}&jumlah=1")
            ->assertOk()
            ->assertJson(['tersedia' => false, 'stok_tersedia' => 0]);

        // Pada tanggal lain (H+5 s.d. H+6), 2 unit tetap tersedia
        $h5 = now()->addDays(5)->toDateString();
        $h6 = now()->addDays(6)->toDateString();
        $this->getJson("/produk/{$produk->id}/cek-ketersediaan?tanggal_mulai={$h5}&tanggal_selesai={$h6}&jumlah=2")
            ->assertOk()
            ->assertJson(['tersedia' => true, 'stok_tersedia' => 2]);
    }

    public function test_kf03_hold_kedaluwarsa_tidak_memblokir_stok_dan_validasi_tanggal(): void
    {
        [$produk, $user] = $this->buatProdukDenganUnit(1);
        $besok = now()->addDay()->toDateString();

        // Pesanan menunggu_pembayaran yang hold-nya sudah lewat 5 menit lalu
        $pesanan = Pesanan::create([
            'kode_booking' => 'BK-EXP',
            'pengguna_id' => $user->id,
            'tanggal_mulai' => $besok,
            'tanggal_selesai' => $besok,
            'durasi_hari' => 1,
            'jadwal_ambil' => now()->addDay(),
            'jadwal_kembali' => now()->addDay(),
            'total_biaya_sewa' => 300000,
            'total_deposit' => 1000000,
            'status' => 'menunggu_pembayaran',
            'hold_berakhir_pada' => now()->subMinutes(5),
        ]);

        PesananItem::create([
            'pesanan_id' => $pesanan->id,
            'produk_id' => $produk->id,
            'jumlah' => 1,
            'harga_sewa_per_hari' => 300000,
            'deposit_per_unit' => 1000000,
            'subtotal_sewa' => 300000,
            'subtotal_deposit' => 1000000,
        ]);

        // Stok harus tetap 1 karena hold sudah kedaluwarsa (uji juga lockForUpdate dalam transaksi)
        $stok = DB::transaction(fn () => app(KetersediaanService::class)->hitungStokTersedia($produk, $besok, $besok, true));
        $this->assertEquals(1, $stok);

        // Tanggal masa lalu harus ditolak (422)
        $kemarin = now()->subDay()->toDateString();
        $this->getJson("/produk/{$produk->id}/cek-ketersediaan?tanggal_mulai={$kemarin}&tanggal_selesai={$besok}")
            ->assertStatus(422);
    }
}
