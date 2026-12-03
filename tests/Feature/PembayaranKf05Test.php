<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Merek;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Models\UnitAlat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PembayaranKf05Test extends TestCase
{
    use RefreshDatabase;

    public function test_kf05_alur_bayar_simulator_verifikasi_admin_dan_serah_terima_jaminan(): void
    {
        $kat = Kategori::create(['nama' => 'Kamera', 'slug' => 'kamera']);
        $merek = Merek::create(['nama' => 'Sony', 'slug' => 'sony']);
        $produk = Produk::create([
            'kategori_id' => $kat->id, 'merek_id' => $merek->id,
            'nama' => 'Sony A7 IV', 'slug' => 'sony-a7-iv',
            'harga_sewa_per_hari' => 300000, 'deposit' => 1000000, 'aktif' => true,
        ]);
        $unit = UnitAlat::create(['produk_id' => $produk->id, 'kode_unit' => 'U-01', 'status' => 'tersedia']);

        $penyewa = User::create([
            'nama' => 'Penyewa', 'email' => 'p@test.com',
            'password' => Hash::make('Pass123'), 'role' => 'penyewa', 'status' => 'aktif',
        ]);
        $admin = User::create([
            'nama' => 'Admin', 'email' => 'a@test.com',
            'password' => Hash::make('Pass123'), 'role' => 'admin', 'status' => 'aktif',
        ]);

        $pesanan = Pesanan::create([
            'kode_booking' => 'BK-PAY-01',
            'pengguna_id' => $penyewa->id,
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDays(2)->toDateString(),
            'durasi_hari' => 2,
            'jadwal_ambil' => now()->addDay(),
            'jadwal_kembali' => now()->addDays(2),
            'total_biaya_sewa' => 600000,
            'total_deposit' => 1000000,
            'status' => 'menunggu_pembayaran',
            'hold_berakhir_pada' => now()->addHour(),
        ]);

        PesananItem::create([
            'pesanan_id' => $pesanan->id, 'produk_id' => $produk->id, 'jumlah' => 1,
            'harga_sewa_per_hari' => 300000, 'deposit_per_unit' => 1000000,
            'subtotal_sewa' => 600000, 'subtotal_deposit' => 1000000,
        ]);

        // 1. Penyewa buat tagihan simulator & bayar
        $this->actingAs($penyewa)->post("/penyewa/pesanan/{$pesanan->id}/bayar", ['metode' => 'QRIS'])
            ->assertSessionHas('success');
        $pembayaran = Pembayaran::first();
        $this->assertEquals('menunggu', $pembayaran->status);

        $this->actingAs($penyewa)->post("/penyewa/pembayaran/{$pembayaran->id}/simulasi")
            ->assertSessionHas('success');
        $this->assertEquals('dibayar', $pesanan->fresh()->status);

        // 2. Admin verifikasi pembayaran
        $this->actingAs($admin)->post("/admin/transaksi/{$pesanan->id}/verifikasi")
            ->assertSessionHas('success');
        $this->assertEquals('terverifikasi', $pesanan->fresh()->status);

        // 3. Admin catat jaminan & serah terima alat
        $this->actingAs($admin)->post("/admin/transaksi/{$pesanan->id}/serah-terima", [
            'jenis' => 'KTP',
            'detail_identitas' => '6202011234560001',
            'deposit_ditahan' => 1000000,
            'metode_deposit' => 'tunai',
        ])->assertSessionHas('success');

        $this->assertEquals('diambil', $pesanan->fresh()->status);
        $this->assertEquals('disewa', $unit->fresh()->status);
        $this->assertDatabaseHas('jaminan', ['pesanan_id' => $pesanan->id, 'jenis' => 'KTP', 'status_pengembalian' => 'ditahan']);
    }
}
