<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KontenAuditKf08Test extends TestCase
{
    use RefreshDatabase;

    public function test_kf08_admin_buat_pengumuman_faq_log_audit_dan_halaman_bantuan(): void
    {
        $admin = User::create([
            'nama' => 'Admin', 'email' => 'adm@test.com',
            'password' => Hash::make('Admin123'), 'role' => 'admin', 'status' => 'aktif',
        ]);

        // Admin tambah pengumuman -> tercatat di log_aktivitas
        $this->actingAs($admin)->post('/admin/pengumuman', [
            'judul' => 'Promo Akhir Tahun',
            'isi' => 'Diskon sewa 10% untuk semua lensa.',
        ])->assertSessionHas('success');

        // Admin tambah FAQ -> tercatat di log_aktivitas
        $this->actingAs($admin)->post('/admin/faq', [
            'pertanyaan' => 'Apakah wajib membawa KTP asli?',
            'jawaban' => 'Ya, KTP asli atau Paspor ditahan sebagai jaminan saat pengambilan alat.',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('log_aktivitas', ['aksi' => 'tambah_pengumuman']);
        $this->assertDatabaseHas('log_aktivitas', ['aksi' => 'tambah_faq']);

        // Publik bisa melihat halaman bantuan beserta pengumuman & FAQ
        $this->get('/bantuan')
            ->assertOk()
            ->assertSee('Promo Akhir Tahun')
            ->assertSee('Apakah wajib membawa KTP asli?')
            ->assertSee('Hubungi CS WhatsApp 24 Jam');
    }
}
