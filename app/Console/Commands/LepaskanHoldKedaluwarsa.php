<?php

namespace App\Console\Commands;

use App\Models\Pesanan;
use App\Services\AuditService;
use Illuminate\Console\Command;

// KF04 / KF05: Otomatis mengubah status pesanan menunggu_pembayaran yang melewati batas hold menjadi kedaluwarsa
class LepaskanHoldKedaluwarsa extends Command
{
    protected $signature = 'pesanan:lepaskan-hold';
    protected $description = 'Melepaskan stok dari pesanan menunggu pembayaran yang melewati waktu hold.';

    public function handle(): int
    {
        $kedaluwarsa = Pesanan::where('status', 'menunggu_pembayaran')
            ->whereNotNull('hold_berakhir_pada')
            ->where('hold_berakhir_pada', '<=', now())
            ->get();

        foreach ($kedaluwarsa as $pesanan) {
            $pesanan->update([
                'status' => 'kedaluwarsa',
                'catatan_pembatalan' => 'Otomatis kedaluwarsa karena melewati batas waktu hold pembayaran.',
            ]);

            AuditService::catat('hold_kedaluwarsa', 'pesanan', $pesanan->id, ['status' => 'menunggu_pembayaran'], ['status' => 'kedaluwarsa']);
        }

        $this->info("Total pesanan kedaluwarsa yang dilepaskan: {$kedaluwarsa->count()}");

        return self::SUCCESS;
    }
}
