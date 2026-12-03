<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Services\KetersediaanService;
use Illuminate\Http\Request;

// UCC00, KF04: Keranjang Sewa Berbasis Session
class KeranjangController extends Controller
{
    public function index(Request $request)
    {
        $keranjang = $request->session()->get('keranjang', []);
        $totalSewa = collect($keranjang)->sum('subtotal_sewa');
        $totalDeposit = collect($keranjang)->sum('subtotal_deposit');

        return view('keranjang.index', compact('keranjang', 'totalSewa', 'totalDeposit'));
    }

    public function tambah(Request $request, Produk $produk, KetersediaanService $service)
    {
        $data = $request->validate([
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $validasi = $service->validasiRentangTanggal($data['tanggal_mulai'], $data['tanggal_selesai']);
        if (! $validasi['valid']) {
            return back()->withErrors(['tanggal' => $validasi['pesan']]);
        }

        $stok = $service->hitungStokTersedia($produk, $data['tanggal_mulai'], $data['tanggal_selesai']);
        if ($stok < (int) $data['jumlah']) {
            return back()->withErrors(['jumlah' => "Stok tidak mencukupi. Tersedia {$stok} unit pada tanggal tersebut."]);
        }

        $durasi = $validasi['durasi_hari'];
        $jumlah = (int) $data['jumlah'];
        $keranjang = $request->session()->get('keranjang', []);

        // Key unik berdasarkan produk + rentang tanggal
        $key = "{$produk->id}_{$data['tanggal_mulai']}_{$data['tanggal_selesai']}";
        $keranjang[$key] = [
            'produk_id' => $produk->id,
            'nama' => $produk->nama,
            'slug' => $produk->slug,
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'durasi_hari' => $durasi,
            'jumlah' => $jumlah,
            'harga_sewa_per_hari' => $produk->harga_sewa_per_hari,
            'deposit' => $produk->deposit,
            'subtotal_sewa' => $produk->harga_sewa_per_hari * $durasi * $jumlah,
            'subtotal_deposit' => $produk->deposit * $jumlah,
        ];

        $request->session()->put('keranjang', $keranjang);

        return redirect()->route('keranjang.index')->with('success', "{$produk->nama} ditambahkan ke keranjang.");
    }

    public function hapus(Request $request, string $key)
    {
        $keranjang = $request->session()->get('keranjang', []);
        unset($keranjang[$key]);
        $request->session()->put('keranjang', $keranjang);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
