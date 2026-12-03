<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthKf01Test extends TestCase
{
    use RefreshDatabase;

    public function test_kf01_a_b_registrasi_valid_dan_validasi_password_email_unik(): void
    {
        // Password tanpa angka harus ditolak (KF01.b)
        $this->post('/daftar', [
            'nama' => 'Budi',
            'email' => 'budi@test.com',
            'no_hp' => '08123456789',
            'alamat' => 'Sampit',
            'password' => 'abcdef',
            'password_confirmation' => 'abcdef',
        ])->assertSessionHasErrors('password');

        // Registrasi valid berhasil (KF01.a)
        $this->post('/daftar', [
            'nama' => 'Budi',
            'email' => 'budi@test.com',
            'no_hp' => '08123456789',
            'alamat' => 'Sampit',
            'password' => 'Budi123',
            'password_confirmation' => 'Budi123',
        ])->assertRedirect(route('penyewa.dashboard'));

        $this->assertDatabaseHas('pengguna', ['email' => 'budi@test.com', 'role' => 'penyewa']);
        $this->post('/logout');

        // Email duplikat harus ditolak (KN15: 1 email = 1 akun)
        $this->post('/daftar', [
            'nama' => 'Budi 2',
            'email' => 'budi@test.com',
            'no_hp' => '08123456780',
            'alamat' => 'Sampit',
            'password' => 'Budi123',
            'password_confirmation' => 'Budi123',
        ])->assertSessionHasErrors('email');
    }

    public function test_kf01_h_akun_nonaktif_tidak_bisa_login(): void
    {
        User::create([
            'nama' => 'Akun Diblokir',
            'email' => 'blokir@test.com',
            'password' => Hash::make('Rahasia123'),
            'role' => 'penyewa',
            'status' => 'nonaktif',
            'alasan_blokir' => 'Belum mengembalikan lensa',
        ]);

        $this->post('/login', [
            'email' => 'blokir@test.com',
            'password' => 'Rahasia123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_kf01_j_rbac_penyewa_dan_admin(): void
    {
        $penyewa = User::create([
            'nama' => 'Penyewa',
            'email' => 'p@test.com',
            'password' => Hash::make('Pass123'),
            'role' => 'penyewa',
            'status' => 'aktif',
        ]);

        $admin = User::create([
            'nama' => 'Admin',
            'email' => 'a@test.com',
            'password' => Hash::make('Pass123'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        // Guest diarahkan ke login (KN06)
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/penyewa/dashboard')->assertRedirect('/login');

        // Penyewa tidak boleh akses admin
        $this->actingAs($penyewa)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($penyewa)->get('/penyewa/dashboard')->assertOk();

        // Admin tidak boleh akses rute penyewa, tapi boleh akses admin
        $this->actingAs($admin)->get('/penyewa/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
    }

    public function test_kf01_d_idle_timeout_10_menit_auto_logout(): void
    {
        $penyewa = User::create([
            'nama' => 'Penyewa Idle',
            'email' => 'idle@test.com',
            'password' => Hash::make('Pass123'),
            'role' => 'penyewa',
            'status' => 'aktif',
        ]);

        $this->actingAs($penyewa)
            ->withSession(['last_activity_time' => now()->subMinutes(11)->timestamp])
            ->get('/penyewa/dashboard')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_kf01_g_permintaan_perubahan_data_kritis(): void
    {
        $penyewa = User::create([
            'nama' => 'Penyewa Profil',
            'email' => 'profil@test.com',
            'password' => Hash::make('Pass123'),
            'role' => 'penyewa',
            'status' => 'aktif',
        ]);

        $this->actingAs($penyewa)->post('/penyewa/profil/ubah-kritis', [
            'field' => 'email',
            'nilai_baru' => 'baru@test.com',
            'alasan' => 'Email lama tidak aktif',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('permintaan_perubahan_data', [
            'pengguna_id' => $penyewa->id,
            'field' => 'email',
            'nilai_baru' => 'baru@test.com',
            'status' => 'menunggu',
        ]);
    }
}
