<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB12: inspeksi_item (KF06.a)
class InspeksiItem extends Model
{
    protected $table = 'inspeksi_item';

    protected $fillable = [
        'pengembalian_id', 'pesanan_item_id', 'kondisi',
        'kelengkapan_terpenuhi', 'nominal_klaim', 'catatan', 'foto_path',
    ];

    protected function casts(): array
    {
        return [
            'kelengkapan_terpenuhi' => 'boolean',
        ];
    }

    public function pengembalian() { return $this->belongsTo(Pengembalian::class, 'pengembalian_id'); }
    public function pesananItem() { return $this->belongsTo(PesananItem::class, 'pesanan_item_id'); }
}
