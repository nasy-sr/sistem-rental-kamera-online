<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Services\KetersediaanService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// UCC00, KF04: Checkout, Hold 60 Menit, Riwayat & Pembatalan Pesanan
class PesananController extends Controller
{
    public function index(Request $request)
    {
        $pesanan = Pesanan::with('items.produk')
            ->where('pengguna_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('penyewa.pesanan.index', compact('pesanan'));
    }

    public function show(Request $request, Pesanan $pesanan)
    {
        abort_if($pesanan->pengguna_id !== $request->user()->id, 403);
        $pesanan->load('items.produk');

        return view('penyewa.pesanan.show', compact('pesanan'));
    }

    public function checkout(Request $request, KetersediaanService $service)
    {
        $keranjang = $request->session()->get('keranjang', []);
        if (empty($keranjang)) {
            return redirect()->route('keranjang.index')->withErrors(['keranjang' => 'Keranjang masih kosong.']);
        }

        $data = $request->validate([
            'jam_ambil' => ['required', 'date_format:H:i'],
            'jam_kembali' => ['required', 'date_format:H:i'],
        ]);

        // Ambil rentang tanggal dari item pertama sebagai jadwal utama pesanan
        $first = reset($keranjang);
        $tanggalMulai = $first['tanggal_mulai'];
        $tanggalSelesai = $first['tanggal_selesai'];
        $durasiHari = $first['durasi_hari'];

        $holdMenit = (int) (DB::table('pengaturan')->where('kunci', 'waktu_hold_menit')->value('nilai') ?? 60);

        try {
            $pesanan = DB::transaction(function () use ($request, $keranjang, $service, $data, $tanggalMulai, $tanggalSelesai, $durasiHari, $holdMenit) {
                $totalSewa = 0;
                $totalDeposit = 0;

                // Cek ulang & kunci stok (anti double booking)
                foreach ($keranjang as $item) {
                    $produk = Produk::findOrFail($item['produk_id']);
                    $stok = $service->hitungStokTersedia($produk, $item['tanggal_mulai'], $item['tanggal_selesai'], true);

                    if ($stok < $item['jumlah']) {
                        throw new \RuntimeException("Stok {$produk->nama} tidak mencukupi (tersisa {$stok} unit).");
                    }

                    $totalSewa += $item['subtotal_sewa'];
                    $totalDeposit += $item['subtotal_deposit'];
                }

                $pesanan = Pesanan::create([
                    'kode_booking' => 'BK-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                    'pengguna_id' => $request->user()->id,
                    'tanggal_mulai' => $tanggalMulai,
                    'tanggal_selesai' => $tanggalSelesai,
                    'durasi_hari' => $durasiHari,
                    'jadwal_ambil' => Carbon::parse("{$tanggalMulai} {$data['jam_ambil']}"),
                    'jadwal_kembali' => Carbon::parse("{$tanggalSelesai} {$data['jam_kembali']}"),
                    'total_biaya_sewa' => $totalSewa,
                    'total_deposit' => $totalDeposit,
                    'status' => 'menunggu_pembayaran',
                    'hold_berakhir_pada' => now()->addMinutes($holdMenit),
                ]);

                foreach ($keranjang as $item) {
                    PesananItem::create([
                        'pesanan_id' => $pesanan->id,
                        'produk_id' => $item['produk_id'],
                        'jumlah' => $item['jumlah'],
                        'harga_sewa_per_hari' => $item['harga_sewa_per_hari'],
                        'deposit_per_unit' => $item['deposit'],
                        'subtotal_sewa' => $item['subtotal_sewa'],
                        'subtotal_deposit' => $item['subtotal_deposit'],
                    ]);
                }

                return $pesanan;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['checkout' => $e->getMessage()]);
        }

        $request->session()->forget('keranjang');

        return redirect()->route('penyewa.pesanan.show', $pesanan)
            ->with('success', "Pesanan {$pesanan->kode_booking} berhasil dibuat! Selesaikan pembayaran sebelum hold berakhir.");
    }

    public function batal(Request $request, Pesanan $pesanan)
    {
        abort_if($pesanan->pengguna_id !== $request->user()->id, 403);

        if (! in_array($pesanan->status, ['menunggu_pembayaran', 'dibayar'])) {
            return back()->withErrors(['status' => 'Pesanan yang sudah diambil/selesai tidak dapat dibatalkan.']);
        }

        $pesanan->update([
            'status' => 'dibatalkan',
            'catatan_pembatalan' => $request->input('alasan', 'Dibatalkan oleh penyewa.'),
        ]);

        return back()->with('success', 'Pesanan berhasil dibatalkan dan stok dilepaskan kembali.');
    }
}
