<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB04: produk (KF02, KF07.b)
class Produk extends Model
{
    protected $table = 'produk';
    protected $fillable = [
        'kategori_id', 'merek_id', 'nama', 'slug', 'tipe',
        'harga_sewa_per_hari', 'deposit', 'spesifikasi', 'kelengkapan_paket', 'aktif',
    ];

    public function kategori() { return $this->belongsTo(Kategori::class, 'kategori_id'); }
    public function merek() { return $this->belongsTo(Merek::class, 'merek_id'); }
    public function gambar() { return $this->hasMany(ProdukGambar::class, 'produk_id')->orderBy('urutan'); }
    public function unitAlat() { return $this->hasMany(UnitAlat::class, 'produk_id'); }

    public function stokTersedia(): int
    {
        return $this->unitAlat()->where('status', 'tersedia')->count();
    }

    public function gambarUtama(): ?string
    {
        $utama = $this->gambar->firstWhere('utama', true) ?? $this->gambar->first();
        return $utama?->path;
    }
}
