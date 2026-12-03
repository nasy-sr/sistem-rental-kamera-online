<?php

namespace Tests\Feature;

use App\Models\PermintaanPerubahanData;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminKf07Test extends TestCase
{
    use RefreshDatabase;

    public function test_kf07_dashboard_blokir_approval_pengaturan_dan_export_csv(): void
    {
        $admin = User::create([
            'nama' => 'Admin', 'email' => 'adm@test.com',
            'password' => Hash::make('Admin123'), 'role' => 'admin', 'status' => 'aktif',
        ]);
        $penyewa = User::create([
            'nama' => 'Penyewa', 'email' => 'lama@test.com',
            'password' => Hash::make('Pass123'), 'role' => 'penyewa', 'status' => 'aktif',
        ]);

        // 1. Dashboard & Export CSV
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->assertSee('Dashboard Operasional Admin');
        $this->actingAs($admin)->get('/admin/laporan/csv')->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        // 2. Blokir & aktifkan kembali akun penyewa
        $this->actingAs($admin)->post("/admin/pengguna/{$penyewa->id}/toggle", [
            'alasan_blokir' => 'Terlambat parah',
        ])->assertSessionHas('success');
        $this->assertEquals('nonaktif', $penyewa->fresh()->status);

        $this->actingAs($admin)->post("/admin/pengguna/{$penyewa->id}/toggle")
            ->assertSessionHas('success');
        $this->assertEquals('aktif', $penyewa->fresh()->status);

        // 3. Approval perubahan email
        $req = PermintaanPerubahanData::create([
            'pengguna_id' => $penyewa->id,
            'field' => 'email',
            'nilai_lama' => 'lama@test.com',
            'nilai_baru' => 'baru@test.com',
            'alasan' => 'Ganti email aktif',
            'status' => 'menunggu',
        ]);
        $this->actingAs($admin)->post("/admin/permintaan/{$req->id}", ['aksi' => 'disetujui'])
            ->assertSessionHas('success');
        $this->assertEquals('baru@test.com', $penyewa->fresh()->email);

        // 4. Ubah pengaturan sistem
        DB::table('pengaturan')->insert([
            'kunci' => 'waktu_hold_menit', 'nilai' => '60', 'keterangan' => 'Hold',
        ]);
        $this->actingAs($admin)->put('/admin/pengaturan', [
            'nilai' => ['waktu_hold_menit' => '45'],
        ])->assertSessionHas('success');
        $this->assertEquals('45', DB::table('pengaturan')->where('kunci', 'waktu_hold_menit')->value('nilai'));
    }
}
