<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FinalisasiHoldTest extends TestCase
{
    use RefreshDatabase;

    public function test_scheduler_melepaskan_hold_kedaluwarsa_dan_mencatat_audit(): void
    {
        $user = User::create([
            'nama' => 'Penyewa', 'email' => 'hold@test.com',
            'password' => Hash::make('Pass123'), 'role' => 'penyewa', 'status' => 'aktif',
        ]);

        $pesanan = Pesanan::create([
            'kode_booking' => 'BK-HOLD-EXP',
            'pengguna_id' => $user->id,
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDays(2)->toDateString(),
            'durasi_hari' => 2,
            'jadwal_ambil' => now()->addDay(),
            'jadwal_kembali' => now()->addDays(2),
            'total_biaya_sewa' => 500000,
            'total_deposit' => 500000,
            'status' => 'menunggu_pembayaran',
            'hold_berakhir_pada' => now()->subMinutes(10),
        ]);

        $this->artisan('pesanan:lepaskan-hold')->assertSuccessful();

        $this->assertEquals('kedaluwarsa', $pesanan->fresh()->status);
        $this->assertDatabaseHas('log_aktivitas', [
            'aksi' => 'hold_kedaluwarsa',
            'entitas' => 'pesanan',
            'entitas_id' => $pesanan->id,
        ]);
    }
}
