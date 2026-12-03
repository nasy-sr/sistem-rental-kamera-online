<?php

namespace Tests\Feature;

use App\Models\Jaminan;
use App\Models\Kategori;
use App\Models\Merek;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Models\UnitAlat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PengembalianKf06Test extends TestCase
{
    use RefreshDatabase;

    public function test_kf06_pengembalian_terlambat_rusak_potong_deposit_dan_pelunasan(): void
    {
        $kat = Kategori::create(['nama' => 'Kamera', 'slug' => 'kamera']);
        $merek = Merek::create(['nama' => 'Sony', 'slug' => 'sony']);
        $produk = Produk::create([
            'kategori_id' => $kat->id, 'merek_id' => $merek->id,
            'nama' => 'Sony A7 IV', 'slug' => 'sony-a7-iv',
            'harga_sewa_per_hari' => 200000, 'deposit' => 500000, 'aktif' => true,
        ]);
        $unit = UnitAlat::create(['produk_id' => $produk->id, 'kode_unit' => 'U-01', 'status' => 'disewa']);

        $penyewa = User::create([
            'nama' => 'Penyewa', 'email' => 'p@test.com',
            'password' => Hash::make('Pass123'), 'role' => 'penyewa', 'status' => 'aktif',
        ]);
        $admin = User::create([
            'nama' => 'Admin', 'email' => 'a@test.com',
            'password' => Hash::make('Pass123'), 'role' => 'admin', 'status' => 'aktif',
        ]);

        $jadwalKembali = now()->subDays(1)->setTime(17, 0);
        $pesanan = Pesanan::create([
            'kode_booking' => 'BK-RET-01',
            'pengguna_id' => $penyewa->id,
            'tanggal_mulai' => now()->subDays(2)->toDateString(),
            'tanggal_selesai' => now()->subDays(1)->toDateString(),
            'durasi_hari' => 2,
            'jadwal_ambil' => now()->subDays(2),
            'jadwal_kembali' => $jadwalKembali,
            'total_biaya_sewa' => 400000,
            'total_deposit' => 500000,
            'status' => 'diambil',
        ]);

        $item = PesananItem::create([
            'pesanan_id' => $pesanan->id, 'produk_id' => $produk->id, 'unit_alat_id' => $unit->id,
            'jumlah' => 1, 'harga_sewa_per_hari' => 200000, 'deposit_per_unit' => 500000,
            'subtotal_sewa' => 400000, 'subtotal_deposit' => 500000,
        ]);

        Jaminan::create([
            'pesanan_id' => $pesanan->id, 'jenis' => 'KTP', 'detail_identitas' => '620201001',
            'deposit_ditahan' => 500000, 'metode_deposit' => 'tunai', 'dicatat_oleh' => $admin->id,
            'status_pengembalian' => 'ditahan',
        ]);

        // Dikembalikan 1 hari terlambat (denda 150% x 200.000 = 300.000) + klaim rusak sedang 400.000 = 700.000
        // Potong deposit 500.000 -> kekurangan tagihan 200.000
        $this->actingAs($admin)->post("/admin/transaksi/{$pesanan->id}/pengembalian", [
            'waktu_dikembalikan' => $jadwalKembali->copy()->addHours(26)->toDateTimeString(),
            'inspeksi' => [
                $item->id => [
                    'kondisi' => 'rusak_sedang',
                    'kelengkapan_terpenuhi' => true,
                    'nominal_klaim' => 400000,
                    'catatan' => 'Lensa tergores',
                ],
            ],
        ])->assertSessionHas('success');

        $this->assertEquals('dikembalikan', $pesanan->fresh()->status);
        $this->assertEquals('perawatan', $unit->fresh()->status);
        $this->assertDatabaseHas('denda', [
            'pesanan_id' => $pesanan->id,
            'denda_keterlambatan' => 300000,
            'denda_kerusakan' => 400000,
            'total_denda' => 700000,
            'potong_deposit' => 500000,
            'kekurangan_tagihan' => 200000,
            'status' => 'belum_lunas',
        ]);

        // Admin tandai kekurangan denda lunas -> status pesanan menjadi selesai
        $this->actingAs($admin)->post("/admin/transaksi/{$pesanan->id}/lunasi-denda")
            ->assertSessionHas('success');
        $this->assertEquals('selesai', $pesanan->fresh()->status);
        $this->assertDatabaseHas('denda', ['pesanan_id' => $pesanan->id, 'status' => 'lunas', 'kekurangan_tagihan' => 0]);
    }
}
