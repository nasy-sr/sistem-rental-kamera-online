<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB11: pengembalian (KF06)
class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [
        'pesanan_id', 'waktu_dikembalikan', 'hari_terlambat', 'diproses_oleh', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_dikembalikan' => 'datetime',
        ];
    }

    public function pesanan() { return $this->belongsTo(Pesanan::class, 'pesanan_id'); }
    public function inspeksiItems() { return $this->hasMany(InspeksiItem::class, 'pengembalian_id'); }
    public function petugas() { return $this->belongsTo(User::class, 'diproses_oleh'); }
}
