<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB07: pesanan (KF03, KF04, KF05, KF06)
class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'kode_booking', 'pengguna_id', 'tanggal_mulai', 'tanggal_selesai',
        'durasi_hari', 'jadwal_ambil', 'jadwal_kembali',
        'total_biaya_sewa', 'total_deposit', 'status',
        'hold_berakhir_pada', 'catatan_pembatalan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'jadwal_ambil' => 'datetime',
            'jadwal_kembali' => 'datetime',
            'hold_berakhir_pada' => 'datetime',
        ];
    }

    public function pengguna() { return $this->belongsTo(User::class, 'pengguna_id'); }
    public function items() { return $this->hasMany(PesananItem::class, 'pesanan_id'); }
    public function pembayaran() { return $this->hasOne(Pembayaran::class, 'pesanan_id')->latestOfMany(); }
    public function jaminan() { return $this->hasOne(Jaminan::class, 'pesanan_id'); }
    public function pengembalian() { return $this->hasOne(Pengembalian::class, 'pesanan_id'); }
    public function denda() { return $this->hasOne(Denda::class, 'pesanan_id'); }
}
