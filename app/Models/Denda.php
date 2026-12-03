<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB13: denda (KF06.b-h)
class Denda extends Model
{
    protected $table = 'denda';

    protected $fillable = [
        'pesanan_id', 'denda_keterlambatan', 'denda_kerusakan', 'keringanan',
        'alasan_keringanan', 'total_denda', 'potong_deposit',
        'sisa_deposit_dikembalikan', 'kekurangan_tagihan', 'status',
    ];

    public function pesanan() { return $this->belongsTo(Pesanan::class, 'pesanan_id'); }
}
