<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Merek;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

// UCH00, KF07.b: Admin Kelola Kategori, Katalog & Inventaris
class AdminKatalogController extends Controller
{
    public function index()
    {
        $produk = Produk::with(['kategori', 'merek', 'unitAlat'])->latest()->paginate(15);
        $kategori = Kategori::orderBy('nama')->get();
        $merek = Merek::orderBy('nama')->get();

        return view('admin.katalog.index', compact('produk', 'kategori', 'merek'));
    }

    public function storeKategori(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'parent_id' => ['nullable', 'exists:kategori,id'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        Kategori::create([
            'nama' => $data['nama'],
            'slug' => Str::slug($data['nama']).'-'.Str::random(4),
            'parent_id' => $data['parent_id'] ?? null,
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function storeProduk(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'merek_id' => ['required', 'exists:merek,id'],
            'nama' => ['required', 'string', 'max:255'],
            'tipe' => ['nullable', 'string', 'max:100'],
            'harga_sewa_per_hari' => ['required', 'integer', 'min:1000'],
            'deposit' => ['required', 'integer', 'min:0'],
            'spesifikasi' => ['nullable', 'string'],
            'kelengkapan_paket' => ['nullable', 'string'],
        ]);

        $data['slug'] = Str::slug($data['nama']).'-'.Str::random(4);
        $data['aktif'] = true;
        Produk::create($data);

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function storeUnit(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'kode_unit' => ['required', 'string', 'unique:unit_alat,kode_unit'],
            'nomor_seri' => ['nullable', 'string', 'unique:unit_alat,nomor_seri'],
            'status' => ['required', 'in:tersedia,disewa,perawatan,rusak'],
        ]);

        $produk->unitAlat()->create($data);

        return back()->with('success', 'Unit alat berhasil ditambahkan.');
    }
}
