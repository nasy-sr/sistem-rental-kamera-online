<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB05: produk_gambar (KF02)
class ProdukGambar extends Model
{
    protected $table = 'produk_gambar';
    protected $fillable = ['produk_id', 'path', 'utama', 'urutan'];

    public function produk() { return $this->belongsTo(Produk::class, 'produk_id'); }
}
