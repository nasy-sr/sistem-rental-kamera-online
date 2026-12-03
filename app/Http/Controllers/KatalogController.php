<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Merek;
use App\Models\Produk;
use Illuminate\Http\Request;

// UCB00, KF02: Katalog, Direktori Kategori/Subkategori, Pencarian & Filter, Detail Produk, Mode Teks
class KatalogController extends Controller
{
    public function home()
    {
        $kategoriUtama = Kategori::whereNull('parent_id')->with('children')->get();
        $produkTerbaru = Produk::with(['kategori', 'merek', 'gambar', 'unitAlat'])
            ->where('aktif', true)->latest()->take(6)->get();

        return view('katalog.home', compact('kategoriUtama', 'produkTerbaru'));
    }

    public function index(Request $request)
    {
        $query = Produk::with(['kategori', 'merek', 'gambar', 'unitAlat'])->where('aktif', true);

        if ($q = $request->input('q')) {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('tipe', 'like', "%{$q}%")
                    ->orWhere('spesifikasi', 'like', "%{$q}%");
            });
        }

        if ($katId = $request->input('kategori_id')) {
            $childIds = Kategori::where('parent_id', $katId)->pluck('id')->push((int) $katId);
            $query->whereIn('kategori_id', $childIds);
        }

        if ($merekId = $request->input('merek_id')) {
            $query->where('merek_id', $merekId);
        }

        if ($spek = $request->input('spesifikasi')) {
            $query->where('spesifikasi', 'like', "%{$spek}%");
        }

        if ($min = $request->input('harga_min')) {
            $query->where('harga_sewa_per_hari', '>=', (int) $min);
        }

        if ($max = $request->input('harga_max')) {
            $query->where('harga_sewa_per_hari', '<=', (int) $max);
        }

        match ($request->input('urut')) {
            'harga_asc' => $query->orderBy('harga_sewa_per_hari', 'asc'),
            'harga_desc' => $query->orderBy('harga_sewa_per_hari', 'desc'),
            'populer' => $query->withCount('unitAlat')->orderBy('unit_alat_count', 'desc'),
            default => $query->latest(),
        };

        $produk = $query->paginate(9)->withQueryString();
        $kategori = Kategori::orderBy('nama')->get();
        $merek = Merek::orderBy('nama')->get();

        return view('katalog.index', compact('produk', 'kategori', 'merek'));
    }

    public function direktori(string $slug)
    {
        $kategoriAktif = Kategori::where('slug', $slug)->with('children')->firstOrFail();
        $ids = $kategoriAktif->children->pluck('id')->push($kategoriAktif->id);

        $produk = Produk::with(['kategori', 'merek', 'gambar', 'unitAlat'])
            ->where('aktif', true)
            ->whereIn('kategori_id', $ids)
            ->paginate(9);

        return view('katalog.direktori', compact('kategoriAktif', 'produk'));
    }

    public function show(string $slug)
    {
        $produk = Produk::with(['kategori', 'merek', 'gambar', 'unitAlat'])
            ->where('slug', $slug)->where('aktif', true)->first();

        if (! $produk) {
            abort(404, 'Produk tidak ditemukan.');
        }

        $stokTersedia = $produk->stokTersedia();

        return view('katalog.show', compact('produk', 'stokTersedia'));
    }

    public function toggleModeTeks(Request $request)
    {
        $aktif = ! $request->session()->get('mode_teks', false);
        $request->session()->put('mode_teks', $aktif);

        return back();
    }
}
