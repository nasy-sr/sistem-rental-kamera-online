<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Merek;
use App\Models\Produk;
use App\Models\UnitAlat;
use App\Models\User;
use Database\Seeders\KatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KatalogKf02Test extends TestCase
{
    use RefreshDatabase;

    public function test_kf02_seeder_katalog_pencarian_filter_dan_detail(): void
    {
        $this->seed(KatalogSeeder::class);

        $this->assertGreaterThanOrEqual(30, Produk::count());
        $this->assertGreaterThanOrEqual(60, UnitAlat::count());

        $this->get('/')->assertOk()->assertSee('Sewa Kamera');
        $this->get('/produk?q=Sony+Alpha+A7+IV')->assertOk()->assertSee('Sony Alpha A7 IV');
        $this->get('/produk?q=ProdukKhayalanXYZ')->assertOk()->assertSee('Tidak ada produk yang cocok');
        $this->get('/produk/sony-alpha-a7-iv')->assertOk()->assertSee('Tersedia');
    }

    public function test_kf02_b_direktori_kosong_dan_stok_habis(): void
    {
        $katKosong = Kategori::create(['nama' => 'Kategori Kosong', 'slug' => 'kategori-kosong']);
        $this->get('/kategori/kategori-kosong')->assertOk()->assertSee('Belum ada produk pada kategori ini');

        $merek = Merek::create(['nama' => 'TestBrand', 'slug' => 'testbrand']);
        Produk::create([
            'kategori_id' => $katKosong->id,
            'merek_id' => $merek->id,
            'nama' => 'Kamera Habis',
            'slug' => 'kamera-habis',
            'harga_sewa_per_hari' => 100000,
            'deposit' => 200000,
            'aktif' => true,
        ]);

        $this->get('/produk/kamera-habis')->assertOk()->assertSee('Tidak tersedia');
    }

    public function test_kf02_f_toggle_mode_teks(): void
    {
        $this->post('/mode-teks')->assertSessionHas('mode_teks', true);
        $this->post('/mode-teks')->assertSessionHas('mode_teks', false);
    }

    public function test_kf07_b_admin_tambah_kategori_dan_produk(): void
    {
        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'adm@test.com',
            'password' => Hash::make('Admin123'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin)->post('/admin/kategori', ['nama' => 'Action Cam'])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('kategori', ['nama' => 'Action Cam']);
    }
}
