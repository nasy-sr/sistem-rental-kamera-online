<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

// KF05: Pembayaran Simulator (VA / QRIS / Transfer)
class PembayaranController extends Controller
{
    public function buat(Request $request, Pesanan$pesanan)
    {
        abort_if($pesanan->pengguna_id !==$request->user()->id, 403);

        if ($pesanan->status !== 'menunggu_pembayaran') {
            return back()->withErrors(['status' => 'Pesanan ini tidak sedang menunggu pembayaran.']);
        }

        if ($pesanan->hold_berakhir_pada && $pesanan->hold_berakhir_pada->isPast()) {$pesanan->update(['status' => 'kedaluwarsa']);
            return back()->withErrors(['status' => 'Waktu hold pembayaran telah berakhir.']);
        }

        $data =$request->validate([
            'metode' => ['required', 'in:VA_BCA,VA_BRI,QRIS,TRANSFER_MANUAL'],
        ]);

        $pembayaran = Pembayaran::updateOrCreate(
            ['pesanan_id' => $pesanan->id],
            [
                'driver' => 'simulator',
                'metode' => $data['metode'],
                'kode_bayar' => 'PAY-'.strtoupper(Str::random(8)),
                'nominal' => $pesanan->total_biaya_sewa,
                'status' => 'menunggu',
            ]
        );

        return back()->with('success', "Kode bayar {$pembayaran->kode_bayar} ({$pembayaran->metode}) berhasil dibuat.");
    }

    public function simulasiBayar(Request $request, Pembayaran$pembayaran)
    {
        $pesanan =$pembayaran->pesanan;
        abort_if($pesanan->pengguna_id !==$request->user()->id, 403);

        if ($pembayaran->status !== 'menunggu') {
            return back()->withErrors(['status' => 'Tagihan ini sudah diproses.']);
        }

        $pembayaran->update([
            'status' => 'berhasil',
            'dibayar_pada' => now(),
            'payload_gateway' => ['simulated' => true, 'paid_at' => now()->toIso8601String()],
        ]);

        $pesanan->update(['status' => 'dibayar']);

        return back()->with('success', 'Pembayaran berhasil disimulasikan! Menunggu verifikasi Admin.');
    }
}
