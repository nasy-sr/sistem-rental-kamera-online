<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB08: pesanan_item (KF03, KF04)
class PesananItem extends Model
{
    protected $table = 'pesanan_item';

    protected $fillable = [
        'pesanan_id', 'produk_id', 'unit_alat_id', 'jumlah',
        'harga_sewa_per_hari', 'deposit_per_unit',
        'subtotal_sewa', 'subtotal_deposit',
    ];

    public function pesanan() { return $this->belongsTo(Pesanan::class, 'pesanan_id'); }
    public function produk() { return $this->belongsTo(Produk::class, 'produk_id'); }
    public function unitAlat() { return $this->belongsTo(UnitAlat::class, 'unit_alat_id'); }
}
