<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Demo (KF01)
        User::updateOrCreate(
            ['email' => 'admin@rentalkamera.test'],
            [
                'nama' => 'Admin Rental Kamera',
                'password' => Hash::make('Admin123'),
                'no_hp' => '081200000001',
                'alamat' => 'Jl. Jenderal Sudirman No. 1, Sampit',
                'role' => 'admin',
                'status' => 'aktif',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'penyewa@rentalkamera.test'],
            [
                'nama' => 'Penyewa Demo',
                'password' => Hash::make('Penyewa123'),
                'no_hp' => '081200000002',
                'alamat' => 'Jl. Ahmad Yani No. 10, Sampit',
                'role' => 'penyewa',
                'status' => 'aktif',
                'email_verified_at' => now(),
            ]
        );

        // Pengaturan Default (TB14)
        $pengaturan = [
            ['kunci' => 'waktu_hold_menit', 'nilai' => '60', 'keterangan' => 'Batas waktu hold pembayaran (menit)'],
            ['kunci' => 'durasi_sewa_maks_hari', 'nilai' => '14', 'keterangan' => 'Durasi sewa maksimum (hari)'],
            ['kunci' => 'jam_buka', 'nilai' => '08:00', 'keterangan' => 'Jam buka toko'],
            ['kunci' => 'jam_tutup', 'nilai' => '20:00', 'keterangan' => 'Jam tutup toko'],
            ['kunci' => 'tarif_denda_persen', 'nilai' => '150', 'keterangan' => 'Persentase denda keterlambatan dari harga harian'],
            ['kunci' => 'grace_period_jam', 'nilai' => '2', 'keterangan' => 'Toleransi keterlambatan (jam)'],
            ['kunci' => 'idle_timeout_menit', 'nilai' => '10', 'keterangan' => 'Idle timeout sesi (menit)'],
            ['kunci' => 'wa_cs_24jam', 'nilai' => '6281200000001', 'keterangan' => 'Nomor WhatsApp CS 24 Jam'],
        ];

        $this->call(KatalogSeeder::class);
        foreach ($pengaturan as $item) {
            DB::table('pengaturan')->updateOrInsert(['kunci' => $item['kunci']], $item);
        }
    }
}
