<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB09: pembayaran (KF05)
class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pesanan_id', 'driver', 'metode', 'kode_bayar', 'nominal',
        'status', 'dibayar_pada', 'diverifikasi_oleh', 'diverifikasi_pada', 'payload_gateway',
    ];

    protected function casts(): array
    {
        return [
            'dibayar_pada' => 'datetime',
            'diverifikasi_pada' => 'datetime',
            'payload_gateway' => 'array',
        ];
    }

    public function pesanan() { return $this->belongsTo(Pesanan::class, 'pesanan_id'); }
    public function verifikator() { return $this->belongsTo(User::class, 'diverifikasi_oleh'); }
}
