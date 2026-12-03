<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB10: jaminan (KF05.e-f)
class Jaminan extends Model
{
    protected $table = 'jaminan';

    protected $fillable = [
        'pesanan_id', 'jenis', 'detail_identitas', 'deposit_ditahan',
        'metode_deposit', 'foto_path', 'catatan', 'dicatat_oleh',
        'waktu_serah', 'status_pengembalian', 'dikembalikan_oleh', 'waktu_kembali',
    ];

    protected function casts(): array
    {
        return [
            'waktu_serah' => 'datetime',
            'waktu_kembali' => 'datetime',
        ];
    }

    public function pesanan() { return $this->belongsTo(Pesanan::class, 'pesanan_id'); }
}
