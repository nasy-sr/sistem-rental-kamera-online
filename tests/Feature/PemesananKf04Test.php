<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Merek;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\UnitAlat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PemesananKf04Test extends TestCase
{
    use RefreshDatabase;

    public function test_kf04_tambah_keranjang_checkout_hold_dan_batal_melepas_stok(): void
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
        UnitAlat::create(['produk_id' => $produk->id, 'kode_unit' => 'U-01', 'status' => 'tersedia']);

        $penyewa1 = User::create([
            'nama' => 'Penyewa 1', 'email' => 'p1@test.com',
            'password' => Hash::make('Pass123'), 'role' => 'penyewa', 'status' => 'aktif',
        ]);
        $penyewa2 = User::create([
            'nama' => 'Penyewa 2', 'email' => 'p2@test.com',
            'password' => Hash::make('Pass123'), 'role' => 'penyewa', 'status' => 'aktif',
        ]);

        $besok = now()->addDay()->toDateString();
        $lusa = now()->addDays(2)->toDateString();

        // Penyewa 1 tambah ke keranjang lalu checkout
        $this->actingAs($penyewa1)->post("/keranjang/tambah/{$produk->id}", [
            'tanggal_mulai' => $besok,
            'tanggal_selesai' => $lusa,
            'jumlah' => 1,
        ])->assertRedirect(route('keranjang.index'));

        $this->actingAs($penyewa1)->post('/penyewa/checkout', [
            'jam_ambil' => '09:00',
            'jam_kembali' => '17:00',
        ])->assertSessionHas('success');

        $pesanan = Pesanan::first();
        $this->assertNotNull($pesanan);
        $this->assertEquals('menunggu_pembayaran', $pesanan->status);
        $this->assertEquals(600000, $pesanan->total_biaya_sewa);
        $this->assertNotNull($pesanan->hold_berakhir_pada);

        // Penyewa 2 mencoba memesan unit yang sama pada tanggal bertabrakan -> harus ditolak
        $this->actingAs($penyewa2)->post("/keranjang/tambah/{$produk->id}", [
            'tanggal_mulai' => $besok,
            'tanggal_selesai' => $lusa,
            'jumlah' => 1,
        ])->assertSessionHasErrors('jumlah');

        // Penyewa 1 membatalkan pesanan -> stok kembali tersedia untuk Penyewa 2
        $this->actingAs($penyewa1)->post("/penyewa/pesanan/{$pesanan->id}/batal")
            ->assertSessionHas('success');
        $this->assertEquals('dibatalkan', $pesanan->fresh()->status);

        $this->actingAs($penyewa2)->post("/keranjang/tambah/{$produk->id}", [
            'tanggal_mulai' => $besok,
            'tanggal_selesai' => $lusa,
            'jumlah' => 1,
        ])->assertRedirect(route('keranjang.index'));
    }
}
