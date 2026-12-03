<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB02: kategori (KF02, KF07.b)
class Kategori extends Model
{
    protected $table = 'kategori';
    protected $fillable = ['parent_id', 'nama', 'slug', 'deskripsi'];

    public function parent() { return $this->belongsTo(Kategori::class, 'parent_id'); }
    public function children() { return $this->hasMany(Kategori::class, 'parent_id'); }
    public function produk() { return $this->hasMany(Produk::class, 'kategori_id'); }
}
