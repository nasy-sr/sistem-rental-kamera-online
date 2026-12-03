<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\UnitAlat;
use App\Models\User;
use Illuminate\Http\Request;

// KF07.a, KF07.e: Dashboard Ringkasan Operasional & Laporan Export CSV
class AdminDashboardController extends Controller
{
    public function index()
    {
        $metrik = [
            'total_pengguna' => User::where('role', 'penyewa')->count(),
            'total_produk' => Produk::count(),
            'unit_tersedia' => UnitAlat::where('status', 'tersedia')->count(),
            'unit_disewa' => UnitAlat::where('status', 'disewa')->count(),
            'pesanan_menunggu' => Pesanan::whereIn('status', ['menunggu_pembayaran', 'dibayar'])->count(),
            'pesanan_aktif' => Pesanan::whereIn('status', ['terverifikasi', 'diambil'])->count(),
            'pendapatan_sewa' => Pesanan::whereIn('status', ['dibayar', 'terverifikasi', 'diambil', 'dikembalikan', 'selesai'])->sum('total_biaya_sewa'),
            'total_denda' => Denda::sum('total_denda'),
        ];

        $pesananTerbaru = Pesanan::with('pengguna')->latest()->take(5)->get();

        return view('admin.dashboard', compact('metrik', 'pesananTerbaru'));
    }

    public function exportCsv(Request $request)
    {
        $pesanan = Pesanan::with(['pengguna', 'denda'])->latest()->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-transaksi-rental.csv"',
        ];

        $callback = function () use ($pesanan) {$file = fopen('php://output', 'w');
            fputcsv($file, ['Kode Booking', 'Penyewa', 'Mulai', 'Selesai', 'Status', 'Biaya Sewa', 'Total Denda']);

            foreach ($pesanan as$p) {
                fputcsv($file, [
                    $p->kode_booking,$p->pengguna?->nama ?? '-',
                    $p->tanggal_mulai->toDateString(),
                    $p->tanggal_selesai->toDateString(),$p->status,
                    $p->total_biaya_sewa,$p->denda?->total_denda ?? 0,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200,$headers);
    }
}
