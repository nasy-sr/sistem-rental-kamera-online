<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB06: unit_alat (KF03, KF07.b)
class UnitAlat extends Model
{
    protected $table = 'unit_alat';
    protected $fillable = ['produk_id', 'kode_unit', 'nomor_seri', 'kondisi', 'status', 'catatan'];

    public function produk() { return $this->belongsTo(Produk::class, 'produk_id'); }
}
