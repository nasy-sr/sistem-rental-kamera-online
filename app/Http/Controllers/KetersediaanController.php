<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Services\KetersediaanService;
use Illuminate\Http\Request;

// KF03: Endpoint JSON Cek Ketersediaan Real-Time & Kalkulasi Estimasi Biaya
class KetersediaanController extends Controller
{
    public function cek(Request $request, Produk $produk, KetersediaanService $service)
    {
        $data = $request->validate([
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date'],
            'jumlah' => ['nullable', 'integer', 'min:1'],
        ]);

        $validasi = $service->validasiRentangTanggal($data['tanggal_mulai'], $data['tanggal_selesai']);
        if (! $validasi['valid']) {
            return response()->json([
                'tersedia' => false,
                'pesan' => $validasi['pesan'],
            ], 422);
        }

        $jumlah = (int) ($data['jumlah'] ?? 1);
        $stokTersedia = $service->hitungStokTersedia($produk, $data['tanggal_mulai'], $data['tanggal_selesai']);
        $durasi = $validasi['durasi_hari'];

        $subtotalSewa = $produk->harga_sewa_per_hari * $durasi * $jumlah;
        $subtotalDeposit = $produk->deposit * $jumlah;

        return response()->json([
            'tersedia' => $stokTersedia >= $jumlah,
            'stok_tersedia' => $stokTersedia,
            'durasi_hari' => $durasi,
            'subtotal_sewa' => $subtotalSewa,
            'subtotal_deposit' => $subtotalDeposit,
            'pesan' => $stokTersedia >= $jumlah
                ? "Tersedia {$stokTersedia} unit untuk {$durasi} hari."
                : "Stok tidak mencukupi (tersedia {$stokTersedia} unit pada tanggal tersebut).",
        ]);
    }
}
