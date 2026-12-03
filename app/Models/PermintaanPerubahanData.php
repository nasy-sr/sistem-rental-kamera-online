<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// TB16: permintaan_perubahan_data (KF01.g)
class PermintaanPerubahanData extends Model
{
    protected $table = 'permintaan_perubahan_data';

    protected $fillable = [
        'pengguna_id', 'field', 'nilai_lama', 'nilai_baru',
        'alasan', 'status', 'diproses_oleh', 'diproses_pada',
    ];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }
}
